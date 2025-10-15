<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\EditUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    // get all users
    public function getAllUsers()
    {
        $user = User::get();
        return response()->json([
            'count' => count($user),
            'user' => $user
        ], 200);
    }

    // edit user
    public function editUser(int $userId, EditUserRequest $request)
    {
        $user = User::find($userId);
        $user->update($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => $user
        ]);

    }
    // delete user
    public function deleteUser(int $userId)
    {
        $user = User::find($userId);
        $user->delete();
        return response()->json([
            'message' => 'deleted',
            'data' => $user
        ]);
    }
}
