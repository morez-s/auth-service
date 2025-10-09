<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    public function login(string $mobile, string $password): string
    {
        // find user by mobile
        $user = $this->userRepository->findByMobile($mobile);

        // check user mobile and password
        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'mobile' => ['شماره همراه یا رمز عبور اشتباه است.'],
            ]);
        }

        // return token
        return $user->createToken('auth_token')->plainTextToken;
    }

    public function logout($user): void
    {
        // revoke user tokens
        $user->tokens()->delete();
    }
}
