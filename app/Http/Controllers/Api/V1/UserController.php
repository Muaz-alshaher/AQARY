<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::select('id', 'name', 'email')->paginate(10);

        return response()->json($users)->header('X-API-Version', 'v1');
    }

    public function show(User $user)
    {
        return response()->json($user->only(['id', 'name', 'email']))->header('X-API-Version', 'v1');
    }
}
