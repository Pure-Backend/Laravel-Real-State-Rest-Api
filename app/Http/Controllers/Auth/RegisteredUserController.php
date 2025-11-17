<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use OpenApi\Attributes as OA;

#[OA\Info(title: 'Real State REST API', version: '1', description: 'A simple RESTful API to manage real estate properties, users, and inquiries')]

class RegisteredUserController extends Controller
{

    #[OA\Post(
        path: "/api/register",
        operationId: "registerUser",
        tags: ["Authentication"],
        summary: "Register a new user",
        description: "Registers a new user in the system and returns an authentication token."
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["name", "email", "password", "password_confirmation"],
            properties: [
                new OA\Property(property: "name", type: "string", example: "John Doe"),
                new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                new OA\Property(property: "password", type: "string", format: "password", example: "secret123"),
                new OA\Property(property: "password_confirmation", type: "string", format: "password", example: "secret123")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "User successfully registered",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "message", type: "string", example: "Registered User & Created Token"),
                new OA\Property(property: "token", type: "string", example: "1|Tgdfgdfhdfhdfh...")
            ]
        )
    )]
    #[OA\Response(
        response: 422,
        description: "Validation error",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: "errors",
                    type: "object",
                    example: ['email' => ['The email field has already been taken.']]
                )
            ]
        )
    )]

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->string('password')),
        ]);

        event(new Registered($user));

        //Sending Email for Verification
        // $user->sendEmailVerificationNotification();

        //Creating Auth Bearer Token
        $token = $user->createToken('auth');

        //Return Token To Frontend
        return response()->json([
            'message' => 'Registered User & Created Token',
            'token' => $token->plainTextToken
        ]);

        // Auth::login($user);

        // return response()->noContent();
    }
}
