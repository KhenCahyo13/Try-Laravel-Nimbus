<?php

namespace Modules\Auth\Services;

use Illuminate\Support\Facades\Hash;
use Modules\Auth\Repositories\AuthRepository;
use Modules\Core\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function __construct(private readonly AuthRepository $authRepository) {}

    public function login(string $email, string $password): ?User
    {
        $user = $this->authRepository->findByEmail($email);

        if (! $user) {
            return null;
        }

        if (! Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function logout(int $id): User
    {
        return $this->authRepository->findById($id);
    }

    public function createToken(User $user): string
    {
        return JWTAuth::fromUser($user);
    }
}
