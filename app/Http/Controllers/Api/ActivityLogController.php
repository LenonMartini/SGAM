<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

use App\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthRequest;

class ActivityLogController extends Controller
{
    public function __construct(
        private $authService = AuthService
    ){}

    public function login(AuthRequest $request){
         $response = $this->authService->login($request->email, $request->password);
         return response()->json($response);
    }
}
