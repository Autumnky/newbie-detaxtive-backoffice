<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * สร้างแอดมินคนแรกจาก ADMIN_EMAIL / ADMIN_PASSWORD
     * ถ้ามีบัญชีนี้อยู่แล้ว จะเพิ่ม Role admin ให้โดยไม่เปลี่ยนรหัสผ่านเดิม
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException('ต้องตั้งค่า ADMIN_EMAIL และ ADMIN_PASSWORD ก่อนสร้างแอดมิน');
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => config('admin.name'), 'password' => $password],
        );

        $user->assignRole(Role::findOrCreate('admin', 'web'));
    }
}
