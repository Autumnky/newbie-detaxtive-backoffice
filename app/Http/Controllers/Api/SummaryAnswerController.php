<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\SummaryAnswer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SummaryAnswerController extends Controller
{
    /**
     * GET /api/game/sessions/{session}/summary-answers
     */
    public function index(GameSession $session): JsonResponse
    {
        $items = $session->summaryAnswers()
            ->select(['id', 'game_session_id', 'checklist_group_id', 'snapshot', 'created_at'])
            ->latest('created_at')
            ->get();

        return response()->json(['data' => $items]);
    }

    /**
     * POST /api/game/sessions/{session}/summary-answer
     * อัปโหลดภาพเช็คลิสต์ (.png/.jpg/.webp ≤ 4MB) ขึ้น Supabase Storage S3 แล้วบันทึก URL
     */
    public function store(Request $request, GameSession $session): JsonResponse
    {
        $data = $request->validate([
            'snapshot' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'checklist_group_id' => ['nullable', 'uuid', 'exists:checklist_groups,id'],
        ]);

        $disk = config('filesystems.default');
        $path = $request->file('snapshot')->store("snapshots/checklists/{$session->id}", $disk);
        $url = Storage::disk($disk)->url($path);

        $summary = SummaryAnswer::create([
            'game_session_id' => $session->id,
            'checklist_group_id' => $data['checklist_group_id'] ?? null,
            'snapshot' => $url,
        ]);

        return response()->json([
            'id' => $summary->id,
            'game_session_id' => $summary->game_session_id,
            'checklist_group_id' => $summary->checklist_group_id,
            'snapshot' => $summary->snapshot,
            'created_at' => $summary->created_at,
        ], 201);
    }
}
