<?php

namespace App\Http\Controllers;

use App\Http\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->merge(['email' => strtolower($request->string('email')->toString())]);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:72',
            'role' => 'prohibited',
            'weight_kg' => 'sometimes|numeric|decimal:0,2|between:0.01,999',
            'height_cm' => 'sometimes|numeric|decimal:0,2|between:1,300',
        ]);

        $user = User::create($data + ['allergies' => []]);

        return ApiResponse::send('Paciente registrado.', $user->refresh(), 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', strtolower($data['email']))->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 401);

        $raw = bin2hex(random_bytes(32));
        $expires = now()->addHours(8);
        $user->tokens()->where('expires_at', '<=', now())->delete();
        $user->tokens()->create(['digest' => hash('sha256', $raw), 'expires_at' => $expires]);

        return ApiResponse::send('Acceso concedido.', [
            'token' => $raw, 'expires_at' => $expires, 'user' => $user,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->attributes->get('access_token')->delete();

        return ApiResponse::send('Token revocado.');
    }
}
