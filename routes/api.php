<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ShippingMethodController;
use App\Http\Controllers\UserAddressController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', [AuthController::class, 'test']);


// Registration user
Route::post('/register', [AuthController::class, 'register'])->name('register');
// Login user
Route::post('/login', [AuthController::class, 'login'])->name('login');


// group route versioning
Route::group(['prefix' => 'v1', 'as' => 'api.'], function () {
    // All user
    Route::get('/all-users', [UserController::class, 'getAllUsers'])->name('getAllUsers');
    // Edit user
    Route::put('/user/{userId}', [UserController::class, 'editUser'])->name('editUser');
    // Delete user
    Route::delete('/user/{userId}', [UserController::class, 'deleteUser'])->name('deleteUser');


});
// Product Category Route
Route::post('/create-category', [ProductCategoryController::class, 'createCategory'])->name('createCategory');
// Get all
Route::get('/categories', [ProductCategoryController::class, 'getCategories'])->name('getCategories');
// Update product category
Route::post('/category/{id}', [ProductCategoryController::class, 'editCategory'])->name('editCategory');
// Delete Category
Route::delete('/category/{id}', [ProductCategoryController::class, 'deleteCategory'])->name('deleteCategory');

// Product
Route::post('/create-product', [ProductController::class, 'createProduct'])->name('createProduct');
// Get all product
Route::get('/products', [ProductController::class, 'getAllProducts'])->name('getAllProducts');
// Edit Product
Route::post('/product/{id}', [ProductController::class, 'editProduct'])->name('editProduct');
// Delete Product
Route::delete('/product/{id}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');

// Insert Shipping methods
Route::post('/create-shipping-method', [ShippingMethodController::class, 'createShippingMethod'])->name('createShippingMethod');
// Get all shipping method by id
Route::get('/shipping-methods/{id}', [ShippingMethodController::class, 'getAllShippingMethodById'])->name('getAllShippingMethodById');
// Get all shipping method 
Route::get('/shipping-methods', [ShippingMethodController::class, 'getAllShippingMethod'])->name('getAllShippingMethod');
// Update shipping method
Route::put('/shipping-method/{id}', [ShippingMethodController::class, 'editShippingMethod'])->name('editShippingMethod');
// Delete shipping method
Route::delete('/delete-shipping-method/{id}', [ShippingMethodController::class, 'deleteShippingMethod'])->name('deleteShippingMethod');

// Insert Payment method
Route::post('/create-payment-method', [PaymentMethodController::class, 'createPaymentMethod'])->name('createPaymentMethod');
// Get all payment method
Route::get('/payment-methods', [PaymentMethodController::class, 'getPaymentMethods'])->name('getPaymentMethods');
// Get payment method by id
Route::get('/payment-methods/by-id/{id}', [PaymentMethodController::class, 'getPaymentMethodsById'])->name('getPaymentMethodsById');
// Update payment method
Route::put('/payment-method/{id}', [PaymentMethodController::class, 'editPaymentMethod'])->name('editPaymentMethod');
// Delete payment method
Route::delete('/payment-method/{id}', [PaymentMethodController::class, 'deletePaymentMethod'])->name('deletePaymentMethod');
// Changes method status
Route::put('/payment-method/{id}', [PaymentMethodController::class, 'changePaymentMethod'])->name('changePaymentMethod');


// Insert order
Route::post('/create-order', [OrderController::class, 'createOrder'])->name('createOrder');
// Get orders
Route::get('/orders', [OrderController::class, 'getOrders'])->name('getOrders');
// Update order
Route::put('/orders/{id}', [OrderController::class, 'changeOrderStatus'])->name('changeOrderStatus');
// Update payment status
Route::put('/orders/payment/{id}', [OrderController::class, 'changePaymentStatus'])->name('changePaymentStatus');
// Get pending orders
Route::get('/pending-orders', [OrderController::class, 'getPendingOrders'])->name('getPendingOrders');
// Processing orders
Route::get('/proccessing-orders', [OrderController::class, 'getProcessingOrders'])->name('getProcessingOrders');
// with relation to order details
Route::get('/order/{order_id}',[ProductController::class,'getOrderDetails'])->name('getOrderDetails');


// User addres
Route::post('/user/address', [UserAddressController::class, 'createUserAddress'])->name('createUserAddress');
Route::get('/user/address/{user_id}', [UserAddressController::class, 'getUserAddress'])->name('getUserAddress');
Route::put('/user/address/{address_id}', [UserAddressController::class, 'editUserAddress'])->name('editUserAddress');
Route::delete('/user/address/{address_id}', [UserAddressController::class, 'deleteUserAddress'])->name('deleteUserAddress');

// To create cors file
// php artisan config:publish cors


// Reviews
Route::post('/product-review',[ProductReviewController::class,'createProductReview'])->name('createProductReview');
Route::get('/product-reviews',[ProductReviewController::class,'getAllReviews'])->name('getAllReviews');
Route::put('/product-review/{review_id}',[ProductReviewController::class,'updateReviewStatus'])->name('updateReviewStatus');
Route::delete('/product-review/{review_id}',[ProductReviewController::class,'deleteReview'])->name('deleteReview');
Route::get('/reviews/{product_id}',[ProductReviewController::class,'getReviewsByProduct'])->name('getReviewsByProduct');
Route::get('/reviews/{user_id}',[ProductReviewController::class,'getReviewsByUser'])->name('getReviewsByUser');
