<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {

        $data = $request->validated();

        $user = User::where(
            'email',
            $data['email']
        )->first();

        if (
            ! $user ||
            ! Hash::check(
                $data['password'],
                $user->password
            )
        ) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $token = $user
            ->createToken('crm-token')
            ->plainTextToken;

        return response()->json([

            'token' => $token,

            'user' => new UserResource($user),

        ], 200);

    }

    public function logout()
    {

        auth()->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out',
        ], 200);

    }
}
