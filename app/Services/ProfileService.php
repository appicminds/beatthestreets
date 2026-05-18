<?php

namespace App\Services;

use App\Models\AssessmentAttempt;
use App\Models\Donation;
use App\Models\EventRegistration;
use App\Models\JobApplication;
use App\Models\User;
use App\Notifications\AccountDeactivatedNotification;
use App\Notifications\ProfileExportReadyNotification;
use App\Notifications\ProfileUpdatedNotification;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);
        $user->notify(new ProfileUpdatedNotification());
        return $user->fresh();
    }

    public function updateAvatar(User $user, $avatar): User
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $avatar->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return $user->fresh();
    }

    public function deleteAccount(User $user): void
    {
        $user->notify(new AccountDeactivatedNotification());
        $user->delete();
    }

    public function exportProfile(User $user): void
    {
        $export = $this->buildExportData($user);
        $user->notify(new ProfileExportReadyNotification($export));
    }

    private function buildExportData(User $user): array
    {
        $profile = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'signup_source' => $user->signup_source,
            'is_active' => $user->is_active,
            'created_at' => $user->created_at?->toIso8601String(),
        ];

        $attempts = AssessmentAttempt::with([
            'deck:id,name,type',
            'scores',
            'result:id,attempt_id,personality_blend_title,summary',
        ])
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->get()
            ->map(fn($a) => [
                'deck' => $a->deck?->name,
                'type' => $a->deck?->type,
                'completed_at' => $a->completed_at?->toIso8601String(),
                'scores' => $a->scores->map(fn($s) => [
                    'dimension' => $s->dimension,
                    'normalized_score' => $s->normalized_score,
                    'level' => $s->level,
                    'rank' => $s->rank,
                ])->values(),
                'result_title' => $a->result?->personality_blend_title,
                'result_summary' => $a->result?->summary,
            ])->values()->toArray();

        $donations = Donation::where('user_id', $user->id)
            ->select('amount', 'currency', 'frequency', 'status', 'created_at')
            ->get()
            ->map(fn($d) => [
                'amount' => $d->amount,
                'currency' => $d->currency,
                'frequency' => $d->frequency,
                'status' => $d->status,
                'date' => $d->created_at?->toIso8601String(),
            ])->values()->toArray();

        $jobApplications = JobApplication::with('job:id,title')
            ->where('user_id', $user->id)
            ->select('id', 'job_id', 'status', 'created_at')
            ->get()
            ->map(fn($a) => [
                'job' => $a->job?->title,
                'status' => $a->status,
                'applied_at' => $a->created_at?->toIso8601String(),
            ])->values()->toArray();

        $eventRegistrations = EventRegistration::with('event:id,title')
            ->where('user_id', $user->id)
            ->select('id', 'event_id', 'status', 'is_waitlisted', 'created_at')
            ->get()
            ->map(fn($r) => [
                'event' => $r->event?->title,
                'status' => $r->status,
                'is_waitlisted' => $r->is_waitlisted,
                'registered_at' => $r->created_at?->toIso8601String(),
            ])->values()->toArray();

        return [
            'exported_at' => now()->toIso8601String(),
            'profile' => $profile,
            'assessments' => $attempts,
            'donations' => $donations,
            'job_applications' => $jobApplications,
            'event_registrations' => $eventRegistrations,
        ];
    }
}
