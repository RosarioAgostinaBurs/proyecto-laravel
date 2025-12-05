<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }


    public function process(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:4'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes ingresar un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
        ]);

        $credentials = $request->only(['email', 'password']);

        if(Auth::attempt($credentials)) 
        {
            return to_route('blogs.index')->with('feedback.message', '¡Hola de nuevo!');
        }

        return back(fallback: to_route('auth.login.show'))->withInput()->with('feedback.message', 'Las credenciales ingresadas no coinciden con nuestros registros')->with('feedback.type', 'danger');
    }


    public function logout(Request $request) 
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('auth.login.show')->with('feedback.message', 'Sesión cerrada con éxito');
    }
}
