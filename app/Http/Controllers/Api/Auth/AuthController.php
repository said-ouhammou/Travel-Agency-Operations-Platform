<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        if(! Auth::attempt($credentials)){
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials was provided',
            ],401);
        }

        /** @var App\Models\User $user */

        return DB::transaction(function () use($data) {
            $user = Auth::user();
            $user->tokens()->where('name',$data['device_name'])->delete();
            $token = $user->createToken($data['device_name'])->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Logged in successfully!',
                'data' => [
                    'user' => UserResource::make($user),
                    'token' => $token,
                ],
            ],200);
        });
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => 'true',
            'message' => 'Logged out successfully!',
        ],200);
    }
}
