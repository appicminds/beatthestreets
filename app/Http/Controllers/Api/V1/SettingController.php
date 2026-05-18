<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Services\Settings\SettingService;

class SettingController extends Controller
{
    public function __construct(private SettingService $settings)
    {
    }

    /**
     * GET /api/v1/settings
     *
     * Returns all public settings grouped by group key.
     * Includes a top-level `config` object with the most
     * commonly needed frontend values for quick access.
     */
    public function index()
    {
        $grouped = $this->settings->all(publicOnly: true)
            ->groupBy('group')
            ->map(fn($items) => $items->pluck('value', 'key'));

        // Convenience flat config object for the frontend SPA bootstrap
        $g = fn(string $key, mixed $default = null) => $this->settings->get($key, $default);

        // Resolve a stored path to an absolute URL.
        // Uploaded logos are stored as "/storage/..." (relative); seed/manual values
        // may already be absolute URLs — leave those unchanged.
        $asset = function (?string $value): ?string {
            if (!$value)
                return null;
            if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                return $value;
            }
            return rtrim(config('app.url'), '/') . '/' . ltrim($value, '/');
        };

        $config = [
            'site_name' => $g('site_name'),
            'site_tagline' => $g('site_tagline'),
            'contact_email' => $g('contact_email'),
            'contact_phone' => $g('contact_phone'),
            'logo_light_url' => $asset($g('logo_light_url')),
            'logo_dark_url' => $asset($g('logo_dark_url')),
            'footer_text' => $g('footer_text'),
            'meta_title' => $g('meta_title'),
            'meta_description' => $g('meta_description'),
            'social' => [
                'facebook' => $g('social_facebook'),
                'twitter' => $g('social_twitter'),
                'instagram' => $g('social_instagram'),
                'youtube' => $g('social_youtube'),
                'linkedin' => $g('social_linkedin'),
            ],
            'integrations' => [
                'stripe_publishable_key' => $g('stripe_publishable_key'),
                'google_maps_api_key' => $g('google_maps_api_key'),
                'recaptcha_site_key' => $g('recaptcha_site_key'),
                'reverb' => [
                    'app_key' => $g('reverb_app_key'),
                    'host' => $g('reverb_host', 'localhost'),
                    'port' => (int) $g('reverb_port', 8080),
                ],
            ],
        ];

        return ApiResponse::success(
            ['config' => $config, 'groups' => $grouped],
            'Settings fetched'
        );
    }

    /**
     * GET /api/v1/addresses
     * Returns active addresses with hours grouped by day.
     */
    public function addresses()
    {
        $addresses = Address::with('hours')
            ->where('is_active', true)
            ->orderByDesc('is_primary')
            ->get()
            ->map(fn(Address $a) => [
                'id' => $a->id,
                'name' => $a->name,
                'street' => $a->street,
                'city' => $a->city,
                'state' => $a->state,
                'zip' => $a->zip,
                'country' => $a->country,
                'phone' => $a->phone,
                'email' => $a->email,
                'latitude' => $a->latitude ? (float) $a->latitude : null,
                'longitude' => $a->longitude ? (float) $a->longitude : null,
                'is_primary' => $a->is_primary,
                'hours' => $a->hoursGrouped(),
            ]);

        return ApiResponse::success($addresses, 'Addresses fetched');
    }
}
