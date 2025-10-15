<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentMethod\InsertPaymentMethodRequest;
use App\Http\Requests\PaymentMethod\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    //

    public function createPaymentMethod(InsertPaymentMethodRequest $request)
    {
        $payment_method = PaymentMethod::create($request->validated());
        return response()->json([
            "message" => "inserted",
            "data" => $payment_method
        ]);
    }

    public function getPaymentMethods()
    {
        $payment_method = PaymentMethod::get();

        return response()->json([
            'message' => 'success',
            'data' => $payment_method,
            'count' => count($payment_method)
        ]);
    }

    public function getPaymentMethodsById(int $paymentMethodId)
    {
        $payment_method = PaymentMethod::find($paymentMethodId);
        $payment_method = PaymentMethod::get();
        if (!$payment_method) {
            return response()->json([
                'message' => 'wala',

            ]);
        }
        return response()->json([
            'message' => "success",
            "data" => $payment_method
        ]);
    }

    public function editPaymentMethod(int $paymentMethodId, UpdatePaymentMethodRequest $request)
    {
        $payment_method = PaymentMethod::find($paymentMethodId);
        $payment_method->update($request->validated());

        return response()->json([
            "message" => "success",
            "data" => $payment_method
        ]);
    }

    public function deletePaymentMethod(int $paymentMethodId)
    {
        $payment_method = PaymentMethod::find($paymentMethodId);
        $payment_method->delete();

        return response()->json([
            'message' => "deleted",
            "data" => $payment_method
        ]);
    }

    public function changePaymentMethod(int $paymentMethodId)
    {
        $payment_method = PaymentMethod::find($paymentMethodId);

        $payment_method->status = $payment_method->status == 1 ? 0 : 1;
        $payment_method->save();

        return response()->json([
            'message' => "success",
            "data" => $payment_method
        ]);
    }
}
