<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ต้องใส่ ?User $user = null เพื่อให้เปิดดูได้แม้ยังไม่ได้ Login
        Gate::define('viewApiDocs', function (?User $user = null) {
            return true;

            // ตอนทำระบบ Login แอดมินเสร็จ แนะนำเปลี่ยนเป็นบรรทัดนี้เพื่อความปลอดภัย:
            // return $user !== null && $user->hasRole('admin');
        });
    }
}