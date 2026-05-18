<?php

namespace App\Services\Settings;

use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    private const CACHE_KEY = 'beatstreet:settings:all';
    private const CACHE_TTL = 3600; // 1 hour

    public function get(string $key, mixed $default = null): mixed
    {
        $item = $this->load()->get($key);
        return $item !== null ? $item['value'] : $default;
    }

    public function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): void
    {
        $strValue = $this->stringify($value, $type);

        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $strValue, 'group' => $group, 'type' => $type]
        );

        $this->flush();
    }

    /**
     * Save multiple key=>value pairs for a given group.
     * Types are read from the existing DB rows (so they must be pre-seeded).
     */
    public function setMany(string $group, array $data): void
    {
        $existing = Setting::where('group', $group)->get()->keyBy('key');

        foreach ($data as $key => $rawValue) {
            $type = $existing->get($key)?->type ?? 'string';
            $value = $this->stringify($rawValue, $type);
            Setting::where('key', $key)->update(['value' => $value]);
        }

        $this->flush();
    }

    /** Save boolean fields that may be absent from form data (unchecked checkboxes). */
    public function setBooleans(string $group, array $keys, array $submitted): void
    {
        foreach ($keys as $key) {
            $value = isset($submitted[$key]) ? '1' : '0';
            Setting::where('key', $key)->update(['value' => $value]);
        }

        $this->flush();
    }

    public function getGroup(string $group, bool $publicOnly = false): Collection
    {
        return $this->all($publicOnly)->filter(fn($item) => $item['group'] === $group);
    }

    public function all(bool $publicOnly = false): Collection
    {
        $settings = $this->load();

        return $publicOnly
            ? $settings->filter(fn($item) => $item['is_public'])
            : $settings;
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    // ─── Private ──────────────────────────────────────────────────────────────

    private function load(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Setting::all()->keyBy('key')->map(fn(Setting $s) => [
                'key' => $s->key,
                'value' => $this->castValue($s->value, $s->type),
                'raw' => $s->value,
                'type' => $s->type,
                'group' => $s->group,
                'is_public' => $s->is_public,
            ]);
        });
    }

    private function castValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }

    private function stringify(mixed $value, string $type): string
    {
        return match ($type) {
            'json' => (is_array($value) ? json_encode($value) : (string) ($value ?? '')),
            'boolean' => ($value ? '1' : '0'),
            default => (string) ($value ?? ''),
        };
    }
}

