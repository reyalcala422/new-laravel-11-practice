<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\InsertShippingMethod;
use App\Http\Requests\UpdateShippingMethod;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    //
    public function createShippingMethod(InsertShippingMethod $request)
    {
        $shipping_method = ShippingMethod::create($request->validated());
        return response()->json([
            'message' => 'inserted',
            'data' => $shipping_method
        ]);
    }

    public function getAllShippingMethodById(int $shippingMethodId)
    {
        $shipping_method = ShippingMethod::find($shippingMethodId);
        $shipping_method = ShippingMethod::get();

        return response()->json([
            'count' => count($shipping_method),
            'data' => $shipping_method
        ]);
    }

    public function getAllShippingMethod()
    {

        $shipping_method = ShippingMethod::get();

        return response()->json([
            'count' => count($shipping_method),
            'data' => $shipping_method
        ]);
    }

    public function editShippingMethod(int $shippingMethod, UpdateShippingMethod $request)
    {
        $shipping_method = ShippingMethod::find($shippingMethod);
        $shipping_method->update($request->validated());

        return response()->json([
            'message' => 'shipping method updated!',
            'data' => $shipping_method
        ]);
    }

    public function deleteShippingMethod(int $shippingMethodId)
    {
        $shipping_method = ShippingMethod::find($shippingMethodId);
        $shipping_method->delete();

        return response()->json([
            'message' => 'success',
            'data' => $shipping_method
        ]);
    }
}
