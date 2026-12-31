<?php

namespace Tests\Feature;

use App\Models\ChecklistGroup;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\NewbieDetaxtiveSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_game_seeder_creates_three_complete_checklist_groups_when_run_repeatedly(): void
    {
        $this->seed(NewbieDetaxtiveSeeder::class);
        $this->seed(NewbieDetaxtiveSeeder::class);

        $groups = ChecklistGroup::with('items')->get();

        $this->assertEqualsCanonicalizing([
            'สายฟรีแลนซ์และพาร์ทไทม์',
            'สายมนุษย์เงินเดือน',
            'สายวัยเรียนและทุนการศึกษา',
        ], $groups->pluck('name')->all());

        foreach ($groups as $group) {
            $this->assertLessThanOrEqual(config('tax.max_checklist_items'), $group->items->count(), $group->name);
            $this->assertSame([1, 2, 3], $group->items->pluck('step_number')->unique()->values()->all(), $group->name);
        }
    }

    public function test_admin_seeder_creates_an_admin_who_can_log_in_and_use_the_admin_api(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'a-long-test-password']);

        $this->seed(AdminUserSeeder::class);

        $token = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'a-long-test-password',
        ])->assertOk()->json('token');

        $this->withToken($token)->getJson('/api/admin/sessions')->assertOk();
    }

    public function test_admin_seeder_keeps_the_existing_password_when_run_again(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'a-long-test-password']);
        $this->seed(AdminUserSeeder::class);
        $originalHash = User::sole()->password;

        config(['admin.password' => 'another-long-password']);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame($originalHash, User::sole()->password);
    }

    public function test_admin_seeder_refuses_to_run_without_credentials(): void
    {
        config(['admin.email' => null, 'admin.password' => null]);

        $this->expectException(RuntimeException::class);

        $this->seed(AdminUserSeeder::class);
    }
}
