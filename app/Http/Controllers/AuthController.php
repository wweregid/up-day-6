<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'regex:/^[A-Za-z0-9]+$/', 'min:6', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
        ], [
            'login.required' => 'Введите логин.',
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'login.min' => 'Логин должен содержать минимум 6 символов.',
            'login.unique' => 'Пользователь с таким логином уже существует.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'full_name.required' => 'Введите ФИО.',
            'phone.required' => 'Введите контактный номер телефона.',
            'email.required' => 'Введите e-mail.',
            'email.email' => 'Введите корректный e-mail.',
        ]);

        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('cabinet');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Введите логин.',
            'password.required' => 'Введите пароль.',
        ]);

        $user = User::where('login', $data['login'])->first();

        if (! $user) {
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'Пользователь с таким логином не найден.']);
        }

        if (! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('login'))
                ->withErrors(['password' => 'Неверный пароль.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->is_admin ? 'admin.index' : 'cabinet');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
