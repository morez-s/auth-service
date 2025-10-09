<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Info(
 *   title="Auth API",
 *   version="1.0.0",
 *   description="Authentication microservice API"
 * )
 *
 * @OA\SecurityScheme(
 *   securityScheme="bearerAuth",
 *   type="http",
 *   scheme="bearer",
 *   bearerFormat="JWT"
 * )
 */
class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * @OA\Post(
     *   path="/api/auth/login",
     *   tags={"Authentication"},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"mobile","password"},
     *       @OA\Property(property="mobile", type="string", example="09123456789"),
     *       @OA\Property(property="password", type="string", example="123456")
     *     )
     *   ),
     *   @OA\Response(response=200, description="Login successful",
     *     @OA\JsonContent(
     *       @OA\Property(property="successful", type="boolean", example=true),
     *       @OA\Property(property="status_code", type="integer", example=200),
     *       @OA\Property(property="message", type="string", example="کاربر عزیز خوش آمدید"),
     *       @OA\Property(
     *         property="data",
     *         type="object",
     *         @OA\Property(property="token", type="string", example="8|SjB3xkT6EENabEyzHzrwwxfCjImfNKM1oDfJUdjl179a7520")
     *       ),
     *       @OA\Property(property="pagination", type="string", nullable=true, example=null),
     *       @OA\Property(property="server_time", type="string", format="date-time", example="2025-10-09T03:44:41.161995Z")     *     )
     *   ),
     *   @OA\Response(response=422, description="Validation error")
     * )
     */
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

    /**
     * @OA\Post(
     *   path="/api/auth/logout",
     *   tags={"Authentication"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(response=200, description="Logout successful",
     *     @OA\JsonContent(
     *       @OA\Property(property="successful", type="boolean", example=true),
     *       @OA\Property(property="status_code", type="integer", example=200),
     *       @OA\Property(property="message", type="string", example="با موفقیت از حساب کاربری خارج شدید"),
     *       @OA\Property(property="data", type="object", nullable=true, example=null),
     *       @OA\Property(property="pagination", type="string", nullable=true, example=null),
     *       @OA\Property(property="server_time", type="string", format="date-time", example="2025-10-09T03:44:41.161995Z")
     *     )
     *   ),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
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
