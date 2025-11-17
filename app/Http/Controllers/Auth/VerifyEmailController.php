<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class VerifyEmailController extends Controller
{
    #[OA\Get(
        path: "/verify-email/{id}/{hash}",
        summary: "Verify user email address",
        description: "Marks the authenticated user's email as verified using the verification link. Requires a signed URL and a valid Sanctum bearer token.",
        security: [["sanctum" => []]],
        tags: ["Authentication"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "The ID of the user to verify",
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "hash",
                in: "path",
                required: true,
                description: "The email verification hash",
                schema: new OA\Schema(type: "string", example: "b6d3b5cfc2b0d5ff9eab6f...")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Email verified successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "email successfully verified")
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Email already verified",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "the email is already verified")
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Unauthorized - missing or invalid token"
            ),
            new OA\Response(
                response: 403,
                description: "Invalid or expired verification link"
            )
        ]
    )]

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {

            return response()->json([
                'message' => 'the email is already verified'
            ]);
            // return redirect()->intended(
            //     config('app.frontend_url').'/dashboard?verified=1'
            // );
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return response()->json([
            'message' => 'email successfully verified'
        ]);

        // return redirect()->intended(
        //     config('app.frontend_url').'/dashboard?verified=1'
        // );
    }
}
