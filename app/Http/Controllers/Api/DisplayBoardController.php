<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use Illuminate\Http\JsonResponse;

class DisplayBoardController extends Controller
{
    /**
     * GET /api/display-board
     * ดึงข้อมูล 4 แผนก + ยอดรวมสำหรับจอ TV สาธารณะ
     */
    public function index(): JsonResponse
    {
        $columns = ['id', 'detective_code', 'player_name', 'avatar_key', 'department_key', 'total_time_sec', 'reported_in_at'];

        $baseQuery = fn () => GameSession::query()
            ->select($columns)
            ->whereNotNull('reported_in_at')
            ->where('is_visible_on_tv', true)
            ->where('is_deleted', false);

        $buildDept = function (string $key, bool $sortFastest = false) use ($baseQuery) {
            $total = (clone $baseQuery())->where('department_key', $key)->count();
            $query = (clone $baseQuery())->where('department_key', $key);

            if ($sortFastest) {
                $players = $query->orderBy('total_time_sec')->orderBy('reported_in_at')->get();
            } else {
                $players = $query->orderByDesc('reported_in_at')->limit(4)->get();
            }

            return [
                'total' => $total,
                'players' => $players,
            ];
        };

        return response()->json([
            'special' => $buildDept('special', sortFastest: true),
            'field' => $buildDept('field'),
            'evidence' => $buildDept('evidence'),
            'intern' => $buildDept('intern'),
        ]);
    }
}
