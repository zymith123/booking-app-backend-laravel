<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Show all users (only for admin)
    public function index(Request $request)
    {
        $users = User::all();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}
