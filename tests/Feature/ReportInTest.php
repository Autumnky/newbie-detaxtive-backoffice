<?php

namespace Tests\Feature;

use Database\Seeders\NewbieDetaxtiveSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(NewbieDetaxtiveSeeder::class);
    }

    public function test_player_who_has_not_answered_cannot_report_in(): void
    {
        $game = $this->startGame();

        $this->postJson("/api/game/sessions/{$game['session_id']}/report-in")
            ->assertUnprocessable()
            ->assertJsonMissingPath('reviews');

        $this->assertDatabaseHas('game_sessions', [
            'id' => $game['session_id'],
            'reported_in_at' => null,
            'department_key' => null,
        ]);
        $this->getJson('/api/display-board')->assertJsonPath('special.total', 0);
    }

    public function test_player_with_one_case_left_cannot_report_in(): void
    {
        $game = $this->startGame();
        $this->timeOutCases($game, 4);

        $this->postJson("/api/game/sessions/{$game['session_id']}/report-in")
            ->assertUnprocessable();
    }

    public function test_player_can_report_in_when_every_case_is_answered_or_timed_out(): void
    {
        $game = $this->startGame();
        $this->timeOutCases($game, 5);

        $this->postJson("/api/game/sessions/{$game['session_id']}/report-in")
            ->assertOk()
            ->assertJsonPath('department.key', 'intern')
            ->assertJsonCount(5, 'reviews');

        $this->getJson('/api/display-board')->assertJsonPath('intern.total', 1);
    }

    /**
     * @return array{session_id: string, cases: list<array{id: string}>}
     */
    private function startGame(): array
    {
        return $this->postJson('/api/game/sessions', [
            'player_name' => 'นักสืบทดสอบ',
            'avatar_key' => 'cat-1',
        ])->assertCreated()->json();
    }

    /**
     * @param  array{session_id: string, cases: list<array{id: string}>}  $game
     */
    private function timeOutCases(array $game, int $count): void
    {
        foreach (array_slice($game['cases'], 0, $count) as $case) {
            $this->postJson("/api/game/sessions/{$game['session_id']}/answers", [
                'case_id' => $case['id'],
                'submitted_taxable' => null,
                'time_spent_sec' => 40,
            ])->assertOk();
        }
    }
}
