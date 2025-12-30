<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthRequest;
use App\Http\Resources\Auth\AuthResource;
use App\Http\Resources\Me\MeResource;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService){}
    public function login(AuthRequest $request)
    {
        $response = $this->authService->login($request->validated());

        return new AuthResource($response);
    }

    public function me(){
        $response = $this->authService->me();
        return new MeResource($response);
    }

    public function logout(Request $request)
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Logout realizado com sucesso'
        ]);
    }
}
