<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        // log user in by creating token
        $token = $this->authService->login(
            $request->mobile,
            $request->password
        );

        // return response
        return prepareSuccessfulResponse(
            trans('messages.auth.login_successful'),
            [
                'token' => $token,
            ]
        );
    }

    public function logout(Request $request): JsonResponse
    {
        // log user out
        $this->authService->logout($request->user());

        // return response
        return prepareSuccessfulResponse(
            trans('messages.auth.logout_successful')
        );
    }
}
