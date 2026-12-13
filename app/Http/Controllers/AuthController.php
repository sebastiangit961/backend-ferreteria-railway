<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Registro: asigna rol 'Cliente' por defecto
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Este correo ya esta registrado.',
            'email.email' => 'Ingresa un correo valido.',
            'password.min' => 'La contrasena debe tener al menos 8 caracteres.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole('Cliente');

        return response()->json([
            'message' => 'Usuario registrado exitosamente',
            'access_token' => $user->createToken('auth_token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user,
            'role' => 'Cliente',
        ], 201);
    }

    public function actualizarDireccion(Request $request)
    {
        $data = $request->validate([
            'direccion_envio' => 'required|string|min:5|max:255',
        ]);

        $user = $request->user();
        $user->direccion_envio = $data['direccion_envio'];
        $user->save();

        return response()->json([
            'message' => 'Direccion guardada correctamente',
            'user' => $user,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Las credenciales proporcionadas son incorrectas.'], 401);
        }

        // Sesion unica: borra tokens anteriores
        $user->tokens()->delete();

        return response()->json([
            'message' => 'Bienvenido ' . $user->name,
            'access_token' => $user->createToken('auth_token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user,
            'role' => $user->getRoleNames()->first(),
        ]);
    }

    // Cerrar sesion (revoca el token actual)
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesion cerrada correctamente']);
    }
}
