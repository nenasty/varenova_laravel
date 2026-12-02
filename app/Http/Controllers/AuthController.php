<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.signin');
    }

    public function registration(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        return response()->json([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => 'Данные регистрации успешно проверены',
        ]);
    }
}
