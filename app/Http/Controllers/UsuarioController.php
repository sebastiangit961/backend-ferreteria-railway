<?php

namespace App\Http\Controllers;

use App\Models\User;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('roles')->orderByDesc('id')->get()->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'rol' => $u->roles->pluck('name')->first(),
            'created_at' => $u->created_at,
        ]);

        return response()->json($usuarios);
    }
}