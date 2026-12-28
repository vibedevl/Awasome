<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use App\Http\Requests\AuthUserRegister;
use App\Http\Requests\AuthUserLogin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\ValidationException;


class AuthUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $users = User::get();

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function signup(AuthUserRegister $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $token = $user->createToken(
            name: $validated['device_name'] ?? 'api-client',
            abilities: ['*'],
            expiresAt: now()->addDays(30)
        );

        return response()->json([
            'token_type' => 'Bearer',
            'token' => $token->plainTextToken,
            'user'       => $user
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function login(AuthUserLogin $request): JsonResponse
    {
        $validated = $request->validated();
        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken(
            name: $validated['device_name'] ?? 'api-client',
            abilities: ['*'],
            expiresAt: now()->addDays(30)
        );

        return response()->json([
            'token_type' => 'Bearer',
            'token' => $token->plainTextToken,
            'user' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logoutAll(Request $request): JsonResponse
    {

        // Revoke all tokens across every device/session
        $request->user()?->tokens()->delete();

        return response()->json([
            'message' => 'Logged out from all devices.',
        ]);
    }
}
