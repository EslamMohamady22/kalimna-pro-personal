<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\Api\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'user' => new UserResource($request->user()),
            ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $user->update($request->validated());

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    public function updateAvatar(Request $request){
        $validatedAvatar = $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = $request->user();
        if($user->avatar_path) {
            // Delete the old avatar if it exists
            Storage::disk('public')->delete($user->avatar_path);
        }

        $avatarPath = $validatedAvatar['avatar']->store('avatars', 'public');
        $user->update(['avatar_path' => $avatarPath]);

        return response()->json([
            'user' => new UserResource($user)
        ], );

    }
}
