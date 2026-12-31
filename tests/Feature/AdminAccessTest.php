<?php

namespace Tests\Feature;

use App\Models\GameSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function adminEndpoints(): array
    {
        return [
            'list users' => ['GET', '/api/users'],
            'list sessions' => ['GET', '/api/admin/sessions'],
            'change visibility' => ['PATCH', '/api/admin/sessions/{session}/visibility'],
            'delete session' => ['DELETE', '/api/admin/sessions/{session}'],
        ];
    }

    #[DataProvider('adminEndpoints')]
    public function test_guest_cannot_use_admin_api(string $method, string $uri): void
    {
        $this->json($method, $this->uriFor($uri), ['is_visible_on_tv' => false])->assertUnauthorized();
    }

    #[DataProvider('adminEndpoints')]
    public function test_logged_in_user_without_admin_role_cannot_use_admin_api(string $method, string $uri): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json($method, $this->uriFor($uri), ['is_visible_on_tv' => false])->assertForbidden();
    }

    #[DataProvider('adminEndpoints')]
    public function test_admin_can_use_admin_api(string $method, string $uri): void
    {
        $token = $this->admin()->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->json($method, $this->uriFor($uri), ['is_visible_on_tv' => false])
            ->assertOk();
    }

    public function test_home_page_does_not_expose_users(): void
    {
        $user = User::factory()->create();

        $this->get('/')->assertOk()->assertDontSee($user->email);
    }

    public function test_guest_is_redirected_away_from_the_users_page(): void
    {
        $this->get('/admin/users')->assertRedirect('/admin/login');
    }

    public function test_user_without_admin_role_cannot_open_the_users_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_open_the_users_page(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/users')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Users/Index')->has('users.data', 1));
    }

    private function admin(): User
    {
        Role::findOrCreate('admin');

        return User::factory()->create()->assignRole('admin');
    }

    private function uriFor(string $uri): string
    {
        if (! str_contains($uri, '{session}')) {
            return $uri;
        }

        $session = GameSession::create([
            'detective_code' => 1001,
            'player_name' => 'นักสืบทดสอบ',
            'avatar_key' => 'cat-1',
            'drawn_case_ids' => [],
        ]);

        return str_replace('{session}', $session->id, $uri);
    }
}
