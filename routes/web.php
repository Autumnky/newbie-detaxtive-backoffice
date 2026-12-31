<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'));

// ตารางผู้ใช้ (เฉพาะ Role admin — เปิดได้เมื่อมีหน้า Login ของ Backoffice)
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
