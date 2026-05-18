<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\NotificationFilter;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\NotificationPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * GET /api/v1/notifications
     * Paginated, filterable list of the authenticated user's notifications.
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()
            ->notifications()
            ->getQuery();

        $notifications = (new NotificationFilter($request))
            ->apply($query)
            ->paginate($request->query('per_page', 15));

        $items = $notifications->getCollection()->map(fn($n) => [
            'id' => $n->id,
            'type' => class_basename($n->type),
            'data' => json_decode($n->data, true),
            'category' => $n->category,
            'read_at' => $n->read_at,
            'created_at' => $n->created_at,
        ]);

        return ApiResponse::success($notifications->setCollection($items), 'Notifications fetched');
    }

    /**
     * GET /api/v1/notifications/unread-count
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $count = $request->user()->unreadNotifications()->count();
        return ApiResponse::success(['count' => $count], 'Unread count fetched');
    }

    /**
     * POST /api/v1/notifications/{id}/read
     */
    public function markRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return ApiResponse::success(null, 'Notification marked as read');
    }

    /**
     * POST /api/v1/notifications/read-all
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();
        return ApiResponse::success(null, 'All notifications marked as read');
    }

    /**
     * DELETE /api/v1/notifications/{id}
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail()
            ->delete();

        return ApiResponse::success(null, 'Notification deleted');
    }

    /**
     * GET /api/v1/notifications/preferences
     */
    public function getPreferences(Request $request): JsonResponse
    {
        $prefs = NotificationPreference::where('user_id', $request->user()->id)
            ->get(['category', 'via_mail', 'via_database', 'via_broadcast']);

        return ApiResponse::success($prefs, 'Preferences fetched');
    }

    /**
     * PUT /api/v1/notifications/preferences
     * Body: [{ "category": "jobs", "via_mail": true, "via_database": true, "via_broadcast": false }, ...]
     */
    public function updatePreferences(Request $request): JsonResponse
    {
        $validated = $request->validate([
            '*.category' => 'required|string|in:assessments,jobs,events,donations,system',
            '*.via_mail' => 'required|boolean',
            '*.via_database' => 'required|boolean',
            '*.via_broadcast' => 'required|boolean',
        ]);

        foreach ($validated as $pref) {
            NotificationPreference::updateOrCreate(
                ['user_id' => $request->user()->id, 'category' => $pref['category']],
                [
                    'via_mail' => $pref['via_mail'],
                    'via_database' => $pref['via_database'],
                    'via_broadcast' => $pref['via_broadcast'],
                ]
            );
        }

        return ApiResponse::success(null, 'Preferences updated');
    }
}

