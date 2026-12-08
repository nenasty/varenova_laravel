<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\User;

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
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create($data);

        $user->role()->associate(
            \App\Models\Role::where('name', 'reader')->firstOrFail()
        );

        $user->save();

        return redirect()->route('login');
    }


    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($data)) { //проверяет учётные данные пользователя(сравн с бд)
            throw ValidationException::withMessages([
                'email' => 'Неверный email или пароль.',
            ]);
        }

        $request->session()->regenerate();//cоздаёт новый идентификатор сессии после успешного входа

        $request->user()->createToken('auth_token');//создаёт токен Sanctum для пользователя

        return redirect()->route('home');
    }



    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();//удаляем все токены этого пользователя

        Auth::guard('web')->logout();//выходим

        $request->session()->invalidate();//аннулирует старую сессию и очищает её данные

        $request->session()->regenerateToken();//меняем новый csrf токен

        return redirect()->route('home');
    }



}
