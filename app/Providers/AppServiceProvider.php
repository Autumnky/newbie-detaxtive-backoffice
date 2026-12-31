<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureLoginRateLimit();

        // ต้องใส่ ?User $user = null เพื่อให้เปิดดูได้แม้ยังไม่ได้ Login
        Gate::define('viewApiDocs', function (?User $user = null) {
            return true;

            // ตอนทำระบบ Login แอดมินเสร็จ แนะนำเปลี่ยนเป็นบรรทัดนี้เพื่อความปลอดภัย:
            // return $user !== null && $user->hasRole('admin');
        });
    }

    /**
     * จำกัดการลองรหัสผ่านต่อนาที: 5 ครั้งต่ออีเมล+IP และ 20 ครั้งต่ออีเมล (กันการสลับ IP)
     */
    private function configureLoginRateLimit(): void
    {
        RateLimiter::for('login', function (Request $request): array {
            $email = Str::lower($request->string('email')->toString());

            $tooManyAttempts = function (Request $request) {
                $message = 'ลองเข้าสู่ระบบหลายครั้งเกินไป กรุณารอ 1 นาทีแล้วลองใหม่';

                if ($request->is('api/*')) {
                    return response()->json(['message' => $message], 429);
                }

                throw ValidationException::withMessages(['email' => $message]);
            };

            return [
                Limit::perMinute(5)->by("{$email}|{$request->ip()}")->response($tooManyAttempts),
                Limit::perMinute(20)->by($email)->response($tooManyAttempts),
            ];
        });
    }
}
