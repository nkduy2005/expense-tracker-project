<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryFillterRequest;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function createCategory(CategoryRequest $request)
    {
        $category = Category::create([
            "name" => $request->name,
            "type" => $request->type,
            "user_id" => $request->user()->id
        ]);
        return response()->json([
            "status" => true,
            "message" => "Created successful",
            "category" => $category
        ], 201);
    }
    public function findCategories(CategoryFillterRequest $request)
    {
        $categories = Category::where("user_id", $request->user()->id)
            ->when($request->type, function ($query, $value) {
                $query->where("type", $value);
            })
            ->get();
        return response()->json([
            "status" => true,
            "message" => " load categories",
            "categories" => $categories
        ], 200);
    }
    public function deleteCategory(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                "status" => false,
                "message" => "Category not found",
            ], 404);
        }
        if (Gate::denies("delete", $category)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to delete."
            ], 403);
        }
        $transaction = $category->transactions();
        if ($transaction->exists()) {
            return response()->json([
                "status" => false,
                "message" => "This category already has transactions, so you cannot delete it"
            ], 400);
        }
        $category->delete();
        return response()->json([
            "status" => true,
            "message" => "Susscessfully delete category"
        ], 200);
    }
    public function findCategoryById(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                "status" => false,
                "message" => "Category not found"
            ], 404);
        }
        if (Gate::denies("view", $category)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to show."
            ], 403);
        }
        return response()->json([
            "status" => true,
            "message" => "category detail",
            "category" => $category
        ], 200);
    }
    public function updateCategory(CategoryRequest $request, string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                "status" => false,
                "message" => "Category not found"
            ], 404);
        }
        if (Gate::denies("update", $category)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to update."
            ], 403);
        }
        $category->update([
            "name" => $request->name,
            "type" => $request->type
        ]);
        return response()->json([
            "status" => true,
            "message" => "Update category successfully"
        ], 200);
    }
    public function totalByCategory(Request $request)
    {
        $totalByCategory = Category::join("transactions", "transactions.category_id", "=", "categories.id")
            ->where("categories.user_id", $request->user()->id)
            ->whereNull("transactions.deleted_at")
            ->groupBy("categories.id", "categories.name")
            ->selectRaw("categories.id,categories.name,SUM(transactions.amount) as total")
            ->get();
        return response()->json([
            "status" => true,
            "total_by_categories" => $totalByCategory
        ], 200);
    }
}
