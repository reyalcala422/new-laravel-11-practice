<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductReviews\InsertProductReview;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    //

    public function createProductReview(InsertProductReview $request)
    {
        //
        $product_review = ProductReview::create($request->validated());

        return response()->json([
            "message" => "inserted",
            "data" => $product_review
        ]);
    }

    public function getAllReviews()
    {
        $reviews = ProductReview::get();
        return response()->json([
            "count" => count($reviews),
            "data" => $reviews
        ], 200);
    }

    public function updateReviewStatus(int $reviewId)
    {
        $review = ProductReview::find($reviewId);
        if (!$review) {
            return response()->json([
                "message" => "Review not found"
            ], 404);
        }
        // $review->status = $review->status==='pending' ? 'approved' : 'pending';
        $review->status = $review->status == 1 ? 0 : 1;
        $review->save();
        return response()->json([
            "message" => "Review status updated",
            "data" => $review
        ], 200);
    }

    public function deleteReview(int $reviewId)
    {
        $review = ProductReview::find($reviewId);
        if (!$review) {
            return response()->json([
                "message" => "Review not found"
            ], 404);
        }
        $review->delete();
        return response()->json([
            "message" => "Review deleted",
            "details" => $review
        ], 200);
    }

    public function getReviewsByProduct($productId)
    {
        $product = Product::get();
        if (!$product) {
            return response()->json([
                "message" => "Product not found"
            ], 404);
        }

        $reviews = ProductReview::where('product_id', $productId)->get();
        return response()->json([
            "count" => count($reviews),
            "data" => $reviews
        ], 200);
    }


    public function getReviewsByUser(int $userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                "message" => "User not found"
            ], 404);
        }

        $reviews = ProductReview::where('user_id', $userId)->get();
        return response()->json([
            "count" => count($reviews),
            "data" => $reviews
        ], 200);
    }
}
