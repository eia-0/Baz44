<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:6', 'regex:/^[а-яА-ЯёЁ\s]+$/u', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Поле имя обязательно для заполнения',
            'name.min' => 'Имя должно быть не менее 6 символов',
            'name.regex' => 'Имя должно содержать только кириллические символы',
            'name.unique' => 'Пользователь с таким именем уже существует',
            'email.required' => 'Поле email обязательно для заполнения',
            'email.email' => 'Введите корректный email адрес',
            'email.unique' => 'Пользователь с таким email уже существует',
            'password.required' => 'Поле пароль обязательно для заполнения',
            'password.min' => 'Пароль должен быть не менее 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([  // ← Исправь { на [
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        ]);  // ← Исправь } на ]

        // Автоматически логиним пользователя после регистрации
        Auth::login($user);

        return redirect('/')->with('success', 'Регистрация успешна!');
    }
}