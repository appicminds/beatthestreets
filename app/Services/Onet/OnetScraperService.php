<?php

namespace App\Services\Onet;

use App\Models\Career;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class OnetScraperService
{
    private Client $client;
    private string $baseUrl = 'https://services.onetcenter.org/ws/';

    /** Map O*NET interest element IDs to our RIASEC dimension keys */
    private const INTEREST_MAP = [
        '1.B.1.a' => 'realistic',
        '1.B.1.b' => 'investigative',
        '1.B.1.c' => 'artistic',
        '1.B.1.d' => 'social',
        '1.B.1.e' => 'enterprising',
        '1.B.1.f' => 'conventional',
    ];

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'auth' => [
                config('services.onet.username'),
                config('services.onet.password'),
            ],
            'headers' => ['Accept' => 'application/json'],
            'timeout' => 30,
        ]);
    }

    /**
     * Sync O*NET careers into the local careers table.
     *
     * @return array{created: int, updated: int, failed: int, total: int}
     */
    public function sync(int $limit = 50): array
    {
        if (empty(config('services.onet.username')) || empty(config('services.onet.password'))) {
            throw new \RuntimeException('O*NET API credentials are not configured. Set ONET_API_USERNAME and ONET_API_PASSWORD in .env');
        }

        $stats = ['created' => 0, 'updated' => 0, 'failed' => 0, 'total' => 0];

        $codes = $this->fetchCareerCodes($limit);
        $stats['total'] = count($codes);

        foreach ($codes as $code) {
            try {
                $detail = $this->fetchCareerDetail($code);
                if (!$detail) {
                    $stats['failed']++;
                    continue;
                }

                $riasec = $this->fetchRiasecProfile($code);
                $existed = Career::where('onet_code', $code)->exists();

                Career::updateOrCreate(
                    ['onet_code' => $code],
                    [
                        'name' => $detail['title'],
                        'slug' => $this->uniqueSlug($detail['title']),
                        'description' => $detail['what_they_do'] ?? null,
                        'education_level' => $this->mapEducation($detail['education'] ?? []),
                        'salary_range' => $this->extractSalary($detail['salary'] ?? []),
                        'tasks' => $this->extractTasks($detail['on_the_job'] ?? []),
                        'skills' => $this->extractSkills($detail['skills'] ?? []),
                        'riasec_profile' => $riasec,
                        'location' => null,
                        'is_active' => true,
                    ]
                );

                $existed ? $stats['updated']++ : $stats['created']++;
            } catch (\Throwable $e) {
                Log::error("OnetScraper: failed to sync career {$code}", ['error' => $e->getMessage()]);
                $stats['failed']++;
            }
        }

        return $stats;
    }

    // -------------------------------------------------------------------------

    /** Fetch list of O*NET occupation codes (up to $limit). */
    private function fetchCareerCodes(int $limit): array
    {
        try {
            $response = $this->client->get('mnm/careers', [
                'query' => ['start' => 1, 'end' => $limit],
            ]);
            $data = json_decode($response->getBody()->getContents(), true);
            return array_column($data['career'] ?? [], 'code');
        } catch (GuzzleException $e) {
            Log::error('OnetScraper: failed to fetch career list', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /** Fetch full detail for a single occupation code. */
    private function fetchCareerDetail(string $code): ?array
    {
        try {
            $response = $this->client->get("mnm/careers/{$code}");
            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::warning("OnetScraper: failed to fetch detail for {$code}", ['error' => $e->getMessage()]);
            return null;
        }
    }

    /** Fetch RIASEC interest profile and normalise to weights summing to 1.0. */
    private function fetchRiasecProfile(string $code): ?array
    {
        try {
            $response = $this->client->get("online/occupations/{$code}/details/interests");
            $data = json_decode($response->getBody()->getContents(), true);
            $elements = $data['interests']['element'] ?? $data['element'] ?? [];

            $profile = [];
            $total = 0.0;

            foreach ($elements as $el) {
                $id = $el['id'] ?? '';
                $score = (float) ($el['score']['value'] ?? 0);
                if (isset(self::INTEREST_MAP[$id]) && $score > 0) {
                    $profile[self::INTEREST_MAP[$id]] = $score;
                    $total += $score;
                }
            }

            if (empty($profile) || $total === 0.0) {
                return null;
            }

            // Normalise to weights summing to 1.0
            foreach ($profile as $dim => $val) {
                $profile[$dim] = round($val / $total, 4);
            }

            arsort($profile);

            return $profile;
        } catch (GuzzleException $e) {
            return null;
        }
    }

    private function mapEducation(array $education): ?string
    {
        $levels = $education['education_usually_needed'] ?? [];
        $label = is_array($levels) ? strtolower($levels[0] ?? '') : strtolower($levels);

        return match (true) {
            str_contains($label, 'doctoral') || str_contains($label, 'doctorate') => 'doctorate',
            str_contains($label, "master") => 'master',
            str_contains($label, "bachelor") => 'bachelor',
            str_contains($label, "associate") => 'associate',
            str_contains($label, "certificate") || str_contains($label, "some college") => 'certificate',
            str_contains($label, "high school") || str_contains($label, "ged") => 'high_school',
            default => null,
        };
    }

    private function extractSalary(array $salary): ?array
    {
        if (empty($salary)) {
            return null;
        }

        return array_filter([
            'annual_median' => $salary['annual_median'] ?? null,
            'annual_median_10' => $salary['annual_median_10'] ?? null,
            'annual_median_90' => $salary['annual_median_90'] ?? null,
        ]);
    }

    private function extractTasks(array $onTheJob): array
    {
        $tasks = $onTheJob['task'] ?? [];
        return array_values(array_slice(array_column($tasks, 'title'), 0, 10));
    }

    private function extractSkills(array $skills): array
    {
        $elements = $skills['element'] ?? [];
        return array_values(array_slice(array_column($elements, 'name'), 0, 10));
    }

    private function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (
            Career::where('slug', $slug)
                ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}

