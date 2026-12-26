<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (Request $request) {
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