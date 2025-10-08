<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function login(AuthRequest $request): JsonResponse
    {
        // login user by creating token
        $token = $this->authService->login(
            $request->mobile,
            $request->password
        );

        // return response
        return prepareSuccessfulResponse(
            trans('messages.login.successful'),
            [
                'token' => $token,
            ]
        );
    }
}
