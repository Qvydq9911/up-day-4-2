<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['login' => $credentials['login'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.index'))->with('success', 'Добро пожаловать, Администратор!');
            }

            return redirect()->intended(route('dashboard'))->with('success', 'Вы успешно вошли в систему!');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль.'])->withInput($request->only('login'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'login' => [
                'required',
                'string',
                'max:255',
                'unique:users,login',
                'regex:/^[a-zA-Z0-9]{6,}$/'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],
        ], [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры (минимум 6 символов).',
            'login.unique' => 'Такой логин уже зарегистрирован.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'email.unique' => 'Такой e-mail уже зарегистрирован.',
        ]);

        $user = User::create([
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Регистрация прошла успешно! Добро пожаловать.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Вы вышли из системы.');
    }
}
