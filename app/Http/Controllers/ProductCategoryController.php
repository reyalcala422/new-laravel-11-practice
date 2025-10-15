<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCategory\InsertProductCategory;
use App\Http\Requests\ProductCategory\UpdateProductCategoryRequest;
use App\Models\ProductCategory\ProductCategory;
use App\Trait\FileUploadTriat;
use Illuminate\Http\Request;
use Str;
use Validator;


class ProductCategoryController extends Controller
{
    use FileUploadTriat;
    //
    public function createCategory(InsertProductCategory $request)
    {
        $validator = Validator::make($request->all(), rules: [
            'name' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                "mali!"
            ], 400);
        }
        $data['name'] = $request->name;
        $data['slug'] = Str::slug($request->name);
        $imagePath = $this->uploadImage($request, 'image');
        $data['image'] = isset($imagePath) ? $imagePath : '';

        ProductCategory::create($data);
        return response()->json([
            'status' => 'success',
            'message' => 'category save!'
        ], 200);
    }

    public function getCategories()
    {
        $catogories = ProductCategory::get();
        return response()->json([
            'status' => 'success',
            'data' => $catogories
        ], 200);
    }

    public function editCategory(int $categoryId, UpdateProductCategoryRequest $request)
    {
        $category = ProductCategory::find($categoryId);
        $category->update($request->validated());

        // return response()->json([
        //     'message' => 'updated',
        //     'data' => $category
        // ]);
        $category->name = $request->name;
        $imagePath = $this->uploadImage($request, 'image');

        $category->image = isset($imagePath) ? $imagePath : $category->image;
        $category->save();

        return response()->json([
            'message' => 'updated',
            'data' => $category
        ]);
    }

    public function deleteCategory(int $categoryId)
    {
        $category = ProductCategory::find($categoryId);
        $category->delete();

        return response()->json([
            'message' => 'user deleted',
            'data' => $category
        ]);
    }
}
