<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'email' => ['required'],
            'password' => ['required', 'min:5'],
            'rol' => ['required']
        ],[
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe contener al menos :min caracteres.',
            'rol.required' => 'El rol es obligatorio.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
        ];

        $usuarios = User::create($data);

        return to_route('auth.login.show')->with('feedback.message', 'El usuario se registró con éxito, ya podes iniciar sesión.')->with('feedback.type', 'success');
    }
}
