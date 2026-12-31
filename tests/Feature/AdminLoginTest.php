<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_sees_the_login_page(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Login'));
    }

    public function test_admin_can_log_in_and_reach_the_backoffice(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.user.email', $admin->email)
                ->missing('auth.user.password'));
    }

    public function test_remember_me_sets_a_remember_cookie(): void
    {
        $this->post('/admin/login', ['email' => $this->admin()->email, 'password' => 'password', 'remember' => true])
            ->assertCookie(auth()->guard()->getRecallerName());
    }

    public function test_wrong_password_is_rejected_with_a_message(): void
    {
        $this->from('/admin/login')
            ->post('/admin/login', ['email' => $this->admin()->email, 'password' => 'wrong'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง']);

        $this->assertGuest();
    }

    public function test_user_without_admin_role_gets_the_same_message_as_a_wrong_password(): void
    {
        $this->post('/admin/login', ['email' => User::factory()->create()->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง']);

        $this->assertGuest();
    }

    public function test_empty_form_shows_thai_messages(): void
    {
        $this->post('/admin/login')->assertSessionHasErrors([
            'email' => 'กรุณากรอกอีเมล',
            'password' => 'กรุณากรอกรหัสผ่าน',
        ]);
    }

    public function test_login_is_blocked_after_five_attempts_even_with_the_right_password(): void
    {
        $admin = $this->admin();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/admin/login', ['email' => $admin->email, 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'ลองเข้าสู่ระบบหลายครั้งเกินไป กรุณารอ 1 นาทีแล้วลองใหม่']);

        $this->assertGuest();
    }

    public function test_api_login_returns_429_after_five_attempts(): void
    {
        $admin = $this->admin();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'wrong'])->assertUnprocessable();
        }

        $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'password'])->assertTooManyRequests();
    }

    public function test_changing_ip_address_does_not_give_unlimited_attempts(): void
    {
        $admin = $this->admin();

        for ($attempt = 1; $attempt <= 20; $attempt++) {
            $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'wrong'], ['X-Forwarded-For' => "203.0.113.{$attempt}"])
                ->assertUnprocessable();
        }

        $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'wrong'], ['X-Forwarded-For' => '203.0.113.99'])
            ->assertTooManyRequests();
    }

    public function test_admin_can_log_out(): void
    {
        $this->actingAs($this->admin())->post('/admin/logout')->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    #[TestWith(['/admin/dashboard'])]
    #[TestWith(['/admin/players'])]
    #[TestWith(['/admin/display'])]
    #[TestWith(['/admin/cases'])]
    #[TestWith(['/admin/checklists'])]
    #[TestWith(['/admin/settings'])]
    public function test_menu_page_opens_only_for_admins(string $uri): void
    {
        $this->get($uri)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get($uri)->assertForbidden();
        $this->actingAs($this->admin())->get($uri)->assertOk();
    }

    private function admin(): User
    {
        Role::findOrCreate('admin');

        return User::factory()->create()->assignRole('admin');
    }
}
