<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\AddressHour;
use App\Models\ApiKey;
use App\Models\Setting;
use App\Services\Settings\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function __construct(private SettingService $settings)
    {
    }

    // ─── Site Settings ───────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $keys = Setting::all()->pluck('value', 'key');
        $addresses = Address::with('hours')->orderByDesc('is_primary')->get();
        $tab = $request->query('tab', 'general');

        return view('cms.settings.index', compact('keys', 'addresses', 'tab'));
    }

    public function update(Request $request)
    {
        $group = $request->input('group');

        $allowed = ['general', 'social', 'appearance', 'seo', 'integrations'];
        if (!in_array($group, $allowed, true)) {
            return back()->withErrors(['group' => 'Invalid settings group.']);
        }

        // Handle logo file uploads for the general group
        if ($group === 'general') {
            foreach (['logo_light', 'logo_dark'] as $logoKey) {
                if ($request->hasFile($logoKey) && $request->file($logoKey)->isValid()) {
                    $request->validate([
                        $logoKey => ['image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
                    ]);

                    // Delete old file if it exists in storage
                    $oldUrl = Setting::where('key', $logoKey . '_url')->value('value');
                    if ($oldUrl && str_starts_with($oldUrl, '/storage/')) {
                        $oldPath = str_replace('/storage/', '', $oldUrl);
                        Storage::disk('public')->delete($oldPath);
                    }

                    $path = $request->file($logoKey)->store('logos', 'public');
                    $request->merge([$logoKey . '_url' => Storage::url($path)]);
                }
            }
        }

        $data = $request->except(['_token', '_method', 'group', 'logo_light', 'logo_dark']);

        // Handle boolean fields that may be absent when unchecked
        $booleanKeys = Setting::where('group', $group)
            ->where('type', 'boolean')
            ->pluck('key')
            ->all();

        $this->settings->setMany($group, $data);

        if (!empty($booleanKeys)) {
            $this->settings->setBooleans($group, $booleanKeys, $data);
        }

        return redirect()->route('cms.settings.index', ['tab' => $group])
            ->with('success', ucfirst($group) . ' settings saved.');
    }

    // ─── Addresses ───────────────────────────────────────────────────────────

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'is_primary' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $data['is_primary'] = $request->boolean('is_primary');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($data['is_primary']) {
            Address::where('is_primary', true)->update(['is_primary' => false]);
        }

        $address = Address::create($data);
        $this->saveAddressHours($address, $request);

        return redirect()->route('cms.settings.index', ['tab' => 'addresses'])
            ->with('success', 'Address added.');
    }

    public function updateAddress(Request $request, Address $address)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'is_primary' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $data['is_primary'] = $request->boolean('is_primary');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($data['is_primary']) {
            Address::where('id', '!=', $address->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $address->update($data);
        $this->saveAddressHours($address, $request);

        return redirect()->route('cms.settings.index', ['tab' => 'addresses'])
            ->with('success', 'Address updated.');
    }

    public function destroyAddress(Address $address)
    {
        $address->hours()->delete();
        $address->delete();

        return redirect()->route('cms.settings.index', ['tab' => 'addresses'])
            ->with('success', 'Address deleted.');
    }

    private function saveAddressHours(Address $address, Request $request): void
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        foreach ($days as $day) {
            $isClosed = $request->boolean("hours.{$day}.is_closed");
            $openTime = $isClosed ? null : $request->input("hours.{$day}.open_time");
            $closeTime = $isClosed ? null : $request->input("hours.{$day}.close_time");

            AddressHour::updateOrCreate(
                ['address_id' => $address->id, 'day_of_week' => $day],
                ['is_closed' => $isClosed, 'open_time' => $openTime, 'close_time' => $closeTime]
            );
        }
    }

    // ─── API Keys ────────────────────────────────────────────────────────────

    public function apiKeys()
    {
        $apiKeys = ApiKey::orderBy('service')->get();
        return view('cms.settings.api-keys', compact('apiKeys'));
    }

    public function storeApiKey(Request $request)
    {
        $data = $request->validate([
            'service' => ['required', 'string', 'max:100'],
            'label' => ['nullable', 'string', 'max:255'],
            'key' => ['required', 'string'],
            'environment' => ['required', Rule::in(['test', 'live'])],
        ]);

        ApiKey::create($data);

        return redirect()->route('cms.settings.api-keys')
            ->with('success', 'API key added.');
    }

    public function updateApiKey(Request $request, ApiKey $apiKey)
    {
        $data = $request->validate([
            'service' => ['required', 'string', 'max:100'],
            'label' => ['nullable', 'string', 'max:255'],
            'key' => ['nullable', 'string'],
            'environment' => ['required', Rule::in(['test', 'live'])],
            'is_active' => ['boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        // Only update the key if a new value was provided
        if (empty($data['key'])) {
            unset($data['key']);
        }

        $apiKey->update($data);

        return redirect()->route('cms.settings.api-keys')
            ->with('success', 'API key updated.');
    }

    public function destroyApiKey(ApiKey $apiKey)
    {
        $apiKey->delete();

        return redirect()->route('cms.settings.api-keys')
            ->with('success', 'API key deleted.');
    }

    // ─── Activity Log (Phase 13) ─────────────────────────────────────────────

    public function activity(Request $request)
    {
        $query = \Spatie\Activitylog\Models\Activity::with('causer')
            ->latest();

        if ($search = $request->input('search')) {
            $query->where('description', 'like', "%{$search}%");
        }

        if ($userId = $request->input('user_id')) {
            $query->where('causer_id', $userId)
                ->where('causer_type', \App\Models\User::class);
        }

        if ($model = $request->input('model')) {
            $query->where('subject_type', 'App\\Models\\' . $model);
        }

        if ($event = $request->input('event')) {
            $query->where('event', $event);
        }

        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->paginate(30)->withQueryString();

        // All CMS users as potential causers (not filtered by activity_log content)
        $causerUsers = \App\Models\User::whereDoesntHave('roles', fn($q) => $q->where('name', 'Frontend User'))
            ->orderBy('name')
            ->pluck('name', 'id');

        // Static list of all models that have LogsActivity
        $modelTypes = collect([
            'ApiKey',
            'AssessmentDeck',
            'Career',
            'ContactSubmission',
            'Donation',
            'DonationTier',
            'Event',
            'EventRegistration',
            'Job',
            'JobApplication',
            'NotificationTemplate',
            'Page',
            'Program',
            'Service',
            'Setting',
            'Testimonial',
            'User',
        ])->sort()->values();

        $events = ['created', 'updated', 'deleted'];

        return view('cms.settings.activity', compact('logs', 'causerUsers', 'modelTypes', 'events'));
    }
}

