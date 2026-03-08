<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Http\Requests\Auth\LoginRequest;
use Modules\Auth\Services\AuthService;
use Modules\Core\Http\Controllers\Controller as BaseController;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends BaseController
{
    public function __construct(private readonly AuthService $authService) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $this->authService->login($validated['email'], $validated['password']);

        if (! $user) {
            return $this->respondError('Invalid credentials', 401);
        }

        $token = $this->authService->createToken($user);

        return $this->respondSuccess([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ], [
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login success');
    }

    public function logout(Request $request): JsonResponse
    {
        $authUser = Auth::guard('jwt')->user();

        if (! $authUser) {
            return $this->respondError('Unauthenticated', 401);
        }

        $this->authService->logout((int) $authUser->id);

        $token = JWTAuth::getToken();
        if ($token) {
            JWTAuth::invalidate($token);
        }

        return $this->respondSuccess(null, null, 'Logout success');
    }
}
