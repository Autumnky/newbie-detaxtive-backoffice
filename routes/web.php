<?php

use App\Http\Controllers\Admin\LoginController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'));

Route::middleware('guest')->prefix('admin')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::middleware('auth')->post('/admin/logout', [LoginController::class, 'destroy'])->name('logout');

// Backoffice (เฉพาะ Role admin) หน้าที่ยังไม่ได้ทำแสดง Admin/ComingSoon ไปก่อน
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard')->name('home');
    Route::inertia('/dashboard', 'Admin/ComingSoon', ['title' => 'ภาพรวมแดชบอร์ด'])->name('dashboard');
    Route::inertia('/players', 'Admin/ComingSoon', ['title' => 'ภาพรวมข้อมูลผู้ใช้'])->name('players');
    Route::inertia('/display', 'Admin/ComingSoon', ['title' => 'บอร์ดนักสืบหน้าใหม่ (Display)'])->name('display');
    Route::inertia('/cases', 'Admin/ComingSoon', ['title' => 'จัดการเนื้อหาเคส'])->name('cases');
    Route::inertia('/checklists', 'Admin/ComingSoon', ['title' => 'จัดการเนื้อหาเช็คลิสต์'])->name('checklists');
    Route::inertia('/settings', 'Admin/ComingSoon', ['title' => 'ตั้งค่าโพยนักสืบ'])->name('settings');
});

// ตารางบัญชีผู้ใช้ตาม Lab Sheet (เฉพาะ Role admin)
Route::middleware(['auth', 'role:admin'])->get('/admin/users', function (Request $request) {
    $search = $request->string('search')->toString();

    $users = User::query()
        ->when($search, fn ($q) => $q
            ->where('name', 'ilike', "%{$search}%")
            ->orWhere('email', 'ilike', "%{$search}%"))
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('Users/Index', [
        'users' => $users,
        'filters' => ['search' => $search],
    ]);
});
