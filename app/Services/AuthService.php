<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\Auth\AuthResource;
use App\Exceptions\UnauthenticatedException;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(array $payload): array
    {
        $user = User::where('email', $payload['email'])->first();

        if (! $user || ! Hash::check($payload['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        $user->tokens()->delete();

        $tokenResult = $user->createToken('api');
        $tokenResult->accessToken->expires_at = now()->addHours(2);
        $tokenResult->accessToken->save();

        return [
            'user' => $user,
            'token' => $tokenResult->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $tokenResult->accessToken->expires_at,
        ];
    }

    public function me(): array
    {

        $user = auth()->user();
        return [
            'user' => $user,
        ];



    }
    public function logout(): void
    {
        $user = auth()->user();

        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }
    }

}
