<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSessionController extends Controller
{
    /**
     * GET /api/admin/sessions
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->toString();
        $department = $request->string('department')->toString();

        $sessions = GameSession::query()
            ->withCount(['answers', 'summaryAnswers'])
            ->where('is_deleted', false)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('player_name', 'ilike', "%{$search}%");
                    if (ctype_digit($search)) {
                        $inner->orWhere('detective_code', (int) $search);
                    }
                });
            })
            ->when($department, fn ($q) => $q->where('department_key', $department))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return response()->json($sessions);
    }

    /**
     * PATCH /api/admin/sessions/{session}/visibility
     */
    public function updateVisibility(Request $request, GameSession $session): JsonResponse
    {
        $data = $request->validate([
            'is_visible_on_tv' => ['required', 'boolean'],
        ]);

        $session->update(['is_visible_on_tv' => (bool) $data['is_visible_on_tv']]);

        return response()->json([
            'id' => $session->id,
            'is_visible_on_tv' => $session->is_visible_on_tv,
        ]);
    }

    /**
     * DELETE /api/admin/sessions/{session}
     */
    public function destroy(GameSession $session): JsonResponse
    {
        $session->update(['is_deleted' => true]);

        return response()->json(['status' => 'deleted']);
    }
}
