<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\GameSetting;
use App\Models\SessionAnswer;
use App\Models\TaxCase;
use App\Services\TaxCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameSessionController extends Controller
{
    public function __construct(
        private readonly TaxCalculationService $tax,
    ) {}

    /**
     * POST /api/game/sessions
     * เริ่มเกม: บันทึกชื่อ+ตัวละคร สุ่ม 5 เคส (1 หลายรายได้ + 4 รายได้เดียว + คละเสีย/ไม่เสีย)
     * ไม่ส่ง is_taxable / tax_form_answer / คำอธิบายเฉลย ล่วงหน้า
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'player_name' => ['required', 'string', 'max:100'],
            'avatar_key' => ['required', 'string', 'max:50'],
        ]);

        $drawn = $this->drawBalancedCases();
        if ($drawn === null) {
            return response()->json([
                'message' => 'คลังเคสยังไม่เพียงพอ (ต้องมีเคสรายได้หลายประเภทอย่างน้อย 1 ข้อ, รายได้เดียวอย่างน้อย 4 ข้อ และมีทั้งเคสเสีย/ไม่เสียภาษี)',
            ], 422);
        }

        $nextCode = (int) (GameSession::max('detective_code') ?? 1000) + 1;

        $session = GameSession::create([
            'detective_code' => $nextCode,
            'player_name' => trim($data['player_name']),
            'avatar_key' => $data['avatar_key'],
            'drawn_case_ids' => $drawn->pluck('case_code')->values()->all(),
            'credibility' => 100,
            'correct_count' => 0,
            'total_time_sec' => 0,
        ]);

        $settings = GameSetting::find(1);
        $threshold = (int) config('tax.threshold', 150000);

        $casesPayload = $drawn->map(function (TaxCase $c) use ($threshold) {
            $c->loadMissing('evidences');

            return [
                'id' => $c->id,
                'case_code' => $c->case_code,
                'client_name' => $c->client_name,
                'client_age' => $c->client_age,
                'client_occupation' => $c->client_occupation,
                'client_avatar_url' => $c->client_avatar_url,
                'question' => $c->question,
                'total_gross_income' => $c->total_gross_income,
                'tax_threshold' => $threshold,
                'evidences' => $c->evidences->map(fn ($e) => [
                    'slot_order' => $e->slot_order,
                    'category' => $e->category,
                    'title' => $e->title,
                    'description' => $e->description,
                    'image_url' => $e->image_url,
                    'deduction_amount' => $e->deduction_amount,
                ])->values()->all(),
            ];
        })->values()->all();

        return response()->json([
            'session_id' => $session->id,
            'detective_code' => $session->detective_code,
            'cheat_sheet_image_url' => $settings?->cheat_sheet_image_url,
            'cases' => $casesPayload,
        ], 201);
    }

    /**
     * POST /api/game/sessions/{session}/answers
     * ส่งคำตอบรายข้อ พร้อมบันทึก case_snapshot (JSON) ณ ตอนตอบ
     */
    public function storeAnswer(Request $request, GameSession $session): JsonResponse
    {
        $data = $request->validate([
            'case_id' => ['required', 'uuid', 'exists:cases,id'],
            'submitted_taxable' => ['nullable', 'boolean'],
            'time_spent_sec' => ['required', 'integer', 'min:0', 'max:40'],
        ]);

        $taxCase = TaxCase::with('incomeSources')->findOrFail($data['case_id']);
        $drawnCodes = $session->drawn_case_ids ?? [];
        if (! in_array($taxCase->case_code, $drawnCodes, true)) {
            return response()->json(['message' => 'เคสนี้ไม่อยู่ในชุดที่สุ่มได้ของรอบการเล่นนี้'], 422);
        }

        $submitted = array_key_exists('submitted_taxable', $data) && $data['submitted_taxable'] !== null
            ? (bool) $data['submitted_taxable']
            : null;

        $isCorrect = $submitted !== null && $submitted === $taxCase->is_taxable;
        $reviewPayload = $this->tax->buildReviewPayload($taxCase);

        SessionAnswer::firstOrCreate(
            [
                'session_id' => $session->id,
                'case_id' => $taxCase->id,
            ],
            [
                'submitted_taxable' => $submitted,
                'is_correct' => $isCorrect,
                'time_spent_sec' => (int) $data['time_spent_sec'],
                'case_snapshot' => $reviewPayload,
                'answered_at' => now(),
            ],
        );

        $answers = SessionAnswer::where('session_id', $session->id)->get();
        $wrongCount = $answers->where('is_correct', false)->count();
        $credibility = max(0, 100 - ($wrongCount * 20));
        $correctCount = $answers->where('is_correct', true)->count();
        $totalTime = (int) $answers->sum('time_spent_sec');

        $session->update([
            'credibility' => $credibility,
            'correct_count' => $correctCount,
            'total_time_sec' => $totalTime,
        ]);

        return response()->json([
            'is_correct' => $isCorrect,
            'credibility_after' => $credibility,
            'review' => $reviewPayload,
        ]);
    }

    /**
     * POST /api/game/sessions/{session}/report-in
     * รายงานตัวเข้าแผนก (Idempotent กันกดซ้ำ) ต้องส่งคำตอบครบทุกเคสก่อน (หมดเวลาให้ส่ง submitted_taxable = null)
     */
    public function reportIn(GameSession $session): JsonResponse
    {
        if ($session->answers()->count() < count($session->drawn_case_ids ?? [])) {
            return response()->json(['message' => 'ต้องตอบให้ครบทุกเคสก่อนรายงานตัวเข้าแผนก'], 422);
        }

        $department = $this->tax->resolveDepartment((int) $session->credibility);

        if ($session->reported_in_at === null) {
            $session->update([
                'department_key' => $department['key'],
                'reported_in_at' => now(),
            ]);
        }

        $drawnCodes = $session->drawn_case_ids ?? [];
        $cases = TaxCase::with(['incomeSources', 'checklistGroup.items'])
            ->whereIn('case_code', $drawnCodes)
            ->get()
            ->sortBy(fn (TaxCase $c) => array_search($c->case_code, $drawnCodes, true))
            ->values();

        $reviews = $cases->map(fn (TaxCase $c) => $this->tax->buildReviewPayload($c))->all();

        $checklists = $cases->map(fn (TaxCase $c) => [
            'case_code' => $c->case_code,
            'group' => [
                'id' => $c->checklistGroup->id,
                'name' => $c->checklistGroup->name,
                'title' => $c->checklistGroup->title,
                'items' => $c->checklistGroup->items->map(fn ($item) => [
                    'id' => $item->id,
                    'step_number' => $item->step_number,
                    'content' => $item->content,
                    'sort_order' => $item->sort_order,
                ])->values()->all(),
            ],
        ])->all();

        return response()->json([
            'department' => $department,
            'credibility' => $session->credibility,
            'correct_count' => $session->correct_count,
            'total_time_sec' => $session->total_time_sec,
            'reviews' => $reviews,
            'checklists' => $checklists,
        ]);
    }

    private function drawBalancedCases()
    {
        $multiPool = TaxCase::active()->where('is_multi_income', true)->get();
        $singlePool = TaxCase::active()->where('is_multi_income', false)->get();

        if ($multiPool->count() < 1 || $singlePool->count() < 4) {
            return null;
        }

        for ($attempt = 0; $attempt < 30; $attempt++) {
            $pick = collect([$multiPool->random()])
                ->concat($singlePool->random(4))
                ->shuffle()
                ->values();

            $hasTaxable = $pick->contains(fn (TaxCase $c) => $c->is_taxable === true);
            $hasNonTaxable = $pick->contains(fn (TaxCase $c) => $c->is_taxable === false);

            if ($hasTaxable && $hasNonTaxable) {
                return $pick;
            }
        }

        return null;
    }
}
