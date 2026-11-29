<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Api\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function register(RegisterRequest $request) :JsonResponse
    {
        $user = User::create(
            ['name' => $request->validated('name')]
            + ['email' => $request->validated('email')]
            + ['password' => $request->validated('password')]);

        $userToken = $user->CreateToken('api_token')->plainTextToken;

        return response()->json(
            [
                'user' => new UserResource($user),
                'token' => $userToken
            ], 201
        );

    }

    public function login(Request $request) :JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if(!$user || !Hash::check($validated['password'], $user->password)){
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $userToken = $user->createToken('api_token')->plainTextToken;

        return response()->json(
            [
                'user' => new UserResource($user),
                'token' => $userToken
            ], 200
        );
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
    }

}
