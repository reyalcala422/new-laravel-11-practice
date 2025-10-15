<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\InsertOrderRequest;
use App\Http\Requests\Order\UpdateOrder;
use App\Http\Requests\Order\UpdatePaymentStatus;
use App\Http\Requests\PaymentMethod\UpdatePaymentMethodRequest;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Validator;

class OrderController extends Controller
{
    //
    public function createOrder(Request $request)
    {
        $validator = Validator::make($request->all(), rules: [
            'user_id' => 'required',
            'email' => 'required|email',
            'user_address_id' => 'required',
            'shipping_price' => 'required',
            'tax' => 'required',
            'grand_total' => 'required',
            'qty' => 'required',
            'shipping_method_id' => ' required',
            'payment_method_id' => 'required',
            'cart_items' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'fail',
                'message' => $validator->errors()
            ], 400);
        }
        $data['user_id'] = $request->user_id;
        $data['email'] = $request->email;
        $data['user_address_id'] = $request->user_address_id;
        $data['shipping_price'] = $request->shipping_price;
        $data['tax'] = $request->tax;
        $data['grand_total'] = $request->grand_total;
        $data['qty'] = $request->qty;
        $data['shipping_method_id'] = $request->shipping_method_id;
        $data['payment_method_id'] = $request->payment_method_id;

        $order = Order::create($data);

        $orderId = $order->id;
        $cartItems = $request->cart_items;
        foreach ($cartItems as $cartItem) {
            $orderData['order_id'] = $orderId;
            $orderData['product_id'] = $cartItem['product_id'];
            $orderData['price'] = $cartItem['price'];
            $orderData['qty'] = $cartItem['qty'];
            OrderItem::create($orderData);
        }
        return response()->json([
            'status' => 'success',
            'data' => $order,
            $cartItem
        ], 200);
    }

    public function getOrders()
    {
        $order = Order::get();
        return response()->json([
            "message" => "success",
            "count" => count($order),
            "data" => $order
        ]);
    }

    public function changeOrderStatus(int $orderId, UpdateOrder $request)
    {
        $order = Order::find($orderId);
        $order->update($request->validated());
        return response()->json([
            "message" => "success",
            "data" => $order
        ]);
    }

    public function changePaymentStatus(int $orderId, UpdatePaymentStatus $request)
    {
        $order = Order::find($orderId);
        $order->update($request->validated());
        return response()->json([
            "message" => "success",
            "data" => $order
        ]);
    }

    public function getPendingOrders()
    {
        $orders = Order::where('order_status', 'pending')->get();
        return response()->json([
            "message" => "success",
            "count" => count($orders),
            "data" => $orders
        ]);
    }

    public function getProcessingOrders()
    {
        $orders = Order::where('order_status', 'proccessing')->get();
        return response()->json([
            "message" => "success",
            "count" => count($orders),
            "data" => $orders
        ]);
    }
}