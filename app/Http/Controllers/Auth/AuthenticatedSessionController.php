<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class AuthenticatedSessionController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "User login and token creation",
        description: "Authenticates a user with email and password, returning a bearer token for future requests.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                    new OA\Property(property: "password", type: "string", format: "password", example: "secret123"),
                ]
            )
        ),
        tags: ["Authentication"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Token successfully created",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "auth token created"),
                        new OA\Property(property: "token", type: "string", example: "1|abcd1234efgh5678ijkl9012")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Invalid credentials"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $user = User::where('email', $request->email)->first();

        $token = $user->createToken('auth');

        return response()->json([
            'message' => 'auth token created',
            'token' => $token->plainTextToken
        ]);
        // $request->session()->regenerate();

        // return response()->noContent();
    }

    #[OA\Post(
        path: "/api/logout",
        summary: "User logout and token revocation",
        description: "Revokes the current bearer token, logging out the authenticated user.",
        security: [["sanctum" => []]],
        tags: ["Authentication"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Token successfully revoked",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "removed token, user logout")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthorized - missing or invalid token")
        ]
    )]

    /**
     * Revoke Token.
     */
    public function destroy(Request $request): JsonResponse
    {
        //Removing token from authenticated user
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'removed token, user logout'
        ]);
        // Auth::guard('web')->logout();

        // $request->session()->invalidate();

        // $request->session()->regenerateToken();

        // return response()->noContent();
    }
}
