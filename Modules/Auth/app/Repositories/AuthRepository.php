<?php

namespace Modules\Auth\Repositories;

use Modules\Core\Models\User;
use Modules\Core\Repositories\Repository as BaseRepository;

class AuthRepository extends BaseRepository
{
    public function __construct(private readonly User $userModel) {}

    public function findByEmail(string $email): ?User
    {
        return $this->userModel->newQuery()->where('email', $email)->first();
    }

    public function findById(int $id): User
    {
        return $this->userModel->newQuery()->findOrFail($id);
    }
}
