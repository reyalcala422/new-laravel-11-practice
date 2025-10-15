<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Trait\FileUploadTriat;
use Str;
use Validator;

class ProductController extends Controller
{
    use FileUploadTriat;
    //
    public function createProduct(Request $request)
    {
        Validator::make($request->all(), [
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required'
        ]);
        $data['name'] = $request->name;
        $data['slug'] = Str::slug($request->name);
        $data['category_id'] = $request->category_id;
        $imagePath = $this->uploadImage($request, 'image');
        $data['image'] = isset($imagePath) ? $imagePath : '';
        $data['price'] = $request->price;
        $data['description'] = $request->description;

        Product::create($data);

        return response()->json([
            'message' => 'created',
            'data' => $data
        ], 200);
    }


    public function getAllProducts()
    {
        $products = Product::get();

        return response()->json(
            [
                'count' => count($products),
                'data' => $products
            ]
        );
    }

    public function editProduct(int $productId, Request $request)
    {
        $product = Product::find($productId);
        Validator::make($request->all(), rules: [
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required'
        ]);

        // $data['name'] = $request->name;
        // $data['category_id'] = $request->category_id;
        // $data['price'] = $request->price;
        // $imagePath = $this->uploadImage($request, 'image');
        // $data['description'] = $request->description;
        // $data['status'] = $request->status;

        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $imagePath = $this->uploadImage($request, 'image');
        $product->description = $request->description;
        $product->status = $request->status;

        $product->save();

        return response()->json(
            [
                'message' => 'success',
                'data' => $product
            ]
        );
    }

    public function deleteProduct(int $productId)
    {
        $product = Product::find($productId);
        $product->delete();

        return response()->json([
            'message' => 'product deleted',
            'data' => $product
        ]);

    }

    public function getOrderDetails(int $orderId)
    {
        $order = Order::with('orderItems')->where('id', $orderId)->first();

        if(!$order){
            return response()->json([
                'message' => 'Order not found'
            ],404);
        }

        return response()->json([
            'data' => $order
        ],200);
    }
}
