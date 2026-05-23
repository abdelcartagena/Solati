<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
//MODELS
use App\Models\User;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        try {

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Usuario registrado correctamente',
                'token' => $token,
                'user' => $user
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al registrar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {

            $user = User::where('email', $request->email)->first();
            $check = Hash::check($request->password, $user->password);

            if (!$user || !$check) {
                return response()->json([
                    'message' => 'Credenciales inválidas'
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login exitoso',
                'token' => $token,
                'user' => $user
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error en login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout(): JsonResponse
    {
        try {

            auth()->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Sesión cerrada'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}