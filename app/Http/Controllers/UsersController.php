<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function index() 
    {
        $usuarios = User::with(['destinos'])->get(); 

        return view('users.index', [
            'usuarios' => $usuarios,
        ]);
    }

    public function show(int $id) 
    {
        $user = User::findOrFail($id);

        return view('users.show', [
            'user' => $user
        ]);
    }
}
