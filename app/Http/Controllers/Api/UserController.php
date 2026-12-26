<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->select(['id', 'name', 'email', 'created_at'])
            ->latest('id')
            ->get(); // หากข้อมูลเยอะ ให้เปลี่ยนเป็น ->paginate(10)

        return response()->json([
            'data' => $users,
            'total' => $users->count(),
        ]);
    }
}