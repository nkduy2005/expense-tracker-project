<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::post("/signup", [UserController::class, "signup"]);
Route::post("/login", [UserController::class, "login"]);

Route::middleware("auth:sanctum")->group(function () {
    Route::get("/logout", [UserController::class, "logout"]);
    Route::post("/category", [CategoryController::class, "createCategory"]);
    Route::get("/categories", [CategoryController::class, "findCategories"]);
    Route::get("/category/{id}", [CategoryController::class, "findCategoryById"]);
    Route::put("/category/{id}", [CategoryController::class, "updateCategory"]);
    Route::delete("/category/{id}", [CategoryController::class, "deleteCategory"]);
    Route::get("/total-by-categories", [CategoryController::class, "totalByCategory"]);
    Route::post("/transaction", [TransactionController::class, "createTransaction"]);
    Route::get('/transactions', [TransactionController::class, "transactions"]);
    Route::get('/transaction/{id}', [TransactionController::class, "transactionDetail"]);
    Route::put("/transaction/{id}", [TransactionController::class, "updateTransaction"]);
    Route::delete("/transaction/{id}", [TransactionController::class, "deleteTransaction"]);
    Route::get("/transaction-deleted", [TransactionController::class, "deletedTransaction"]);
    Route::put("/restore-transaction/{id}", [TransactionController::class, "restoreTransaction"]);
    Route::delete("/force-transaction/{id}", [TransactionController::class, "forceDeleteTransaction"]);
});
