<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAddress\InserUserAddress;
use App\Http\Requests\UserAddress\UpdateUserAddress;
use App\Models\User;

use App\Models\UserAddress;
use Illuminate\Http\Request;

class UserAddressController extends Controller
{
    //

    public function createUserAddress(InserUserAddress $inserUserAddress)
    {
        // $user = User::find($request->user_id);

        $user_address = UserAddress::create($inserUserAddress->validated());

        return response()->json([
            // "user id"=>$user,
            "message" => "inserted",
            "data" => $user_address
        ]);
    }

    public function getUserAddress(int $userId)
    {
        $user = User::find($userId);

        $addresses = UserAddress::where('user_id', $userId)->get();
        return response()->json([
            "message" => "success",
            "count" => count($addresses),
            "data" => $addresses
        ]);
    }

    public function editUserAddress(int $addressId, UpdateUserAddress $request)
    {
        $user_address = UserAddress::findOrFail($addressId);
        $user_address->update($request->validated());

        return response()->json([
            'message' => 'user address updated!',
            'data' => $user_address
        ]);
    }

    public function deleteUserAddress(int $addressId)
    {
        $user_address = UserAddress::find($addressId);
        $user_address->delete();

        return response()->json([
            'message' => 'success',
            'data' => $user_address
        ]);
    }
}
