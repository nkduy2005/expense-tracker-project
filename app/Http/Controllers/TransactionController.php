<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionFillterRequest;
use App\Http\Requests\TransactionsRequest;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class TransactionController extends Controller
{
    public function createTransaction(TransactionsRequest $request)
    {
        $category = Category::find($request->category_id);
        if (Gate::denies("view", $category)) {
            return response()->json([
                "status" => false,
                "message" => "Authorization"
            ], 403);
        }
        if ($request->date == null) {
            $date_time = Carbon::now();
        } else {
            $date_time = Carbon::parse($request->date, "Asia/Ho_Chi_Minh")->setTimezone("UTC");
        }
        $transaction = Transaction::create([
            "amount" => $request->amount,
            "user_id" => $request->user()->id,
            "category_id" => $request->category_id,
            "date" => $date_time
        ]);

        return response()->json([
            "status" => true,
            "message" => "Successfully create transaction",
            "transaction" => $transaction
        ], 201);
    }
    public function transactions(TransactionFillterRequest $request)
    {
        $transactions = Transaction::with("category")->where("user_id", $request->user()->id)
            ->when($request->start_date, function ($query, $value) {
                $query->where("date", ">=", $value);
            })
            ->when($request->end_date, function ($query, $value) {
                $query->where("date", "<=", $value);
            })
            ->when($request->min_amount, function ($query, $value) {
                $query->where("amount", ">=", $value);
            })
            ->when($request->max_amount, function ($query, $value) {
                $query->where("amount", "<=", $value);
            })
            ->when($request->category_id, function ($query, $value) {
                $query->where("category_id", $value);
            })
            ->orderBy("created_at", "desc")
            ->paginate(15);
        $total = Transaction::join("categories", "categories.id", "=", "transactions.category_id")
            ->where("transactions.user_id", $request->user()->id)
            ->groupBy("type")
            ->selectRaw("type,SUM(transactions.amount) as total")
            ->pluck("total", "type");
        $balance = $total["income"] - $total["expense"];
        return response()->json([
            "status" => true,
            "message" => "transactions",
            "transactions" => $transactions,
            "income" => $total["income"],
            "expense" => $total["expense"],
            "balance" => $balance
        ], 200);
    }
    public function transactionDetail(string $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                "status" => false,
                "message" => "Transaction not found"
            ], 404);
        }
        if (Gate::denies("view", $transaction)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to view this."
            ], 403);
        }
        return response()->json([
            "status" => true,
            "transaction" => $transaction
        ], 200);
    }
    public function updateTransaction(TransactionsRequest $request, string $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                "status" => false,
                "message" => "Transaction not found"
            ], 404);
        }
        if (Gate::denies("update", $transaction)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to update this."
            ], 403);
        }
        $category = Category::find($request->category_id);
        if (Gate::denies("view", $category)) {
            return response()->json([
                "status" => false,
                "message" => "Authorization"
            ], 403);
        }
        if ($request->date == null) {
            $date_time = Carbon::now();
        } else {
            $date_time = Carbon::parse($request->date, "Asia/Ho_Chi_Minh")->setTimezone("UTC");
        }
        $transaction->update([
            "amount" => $request->amount,
            "category_id" => $request->category_id,
            "date" =>  $date_time
        ]);
        return response()->json([
            "status" => true,
            "message" => "Successfully update transaction",

        ], 200);
    }
    public function deleteTransaction(string $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                "status" => false,
                "message" => "Transaction not found"
            ], 404);
        }
        if (Gate::denies("delete", $transaction)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to delete this."
            ], 403);
        }
        $transaction->delete();
        return response()->json([
            "status" => true,
            "message" => "Successfully delete transaction"
        ], 200);
    }
    public function deletedTransaction(TransactionFillterRequest $request)
    {
        $transactions = Transaction::with("category")->onlyTrashed()->where("user_id", $request->user()->id)
            ->when($request->start_date, function ($query, $value) {
                $query->where("date", ">=", $value);
            })
            ->when($request->end_date, function ($query, $value) {
                $query->where("date", "<=", $value);
            })
            ->when($request->min_amount, function ($query, $value) {
                $query->where("amount", ">=", $value);
            })
            ->when($request->max_amount, function ($query, $value) {
                $query->where("amount", "<=", $value);
            })
            ->when($request->category_id, function ($query, $value) {
                $query->where("category_id", $value);
            })
            ->orderBy("created_at", "desc")
            ->paginate(15);
        return response()->json([
            "status" => true,
            "transactions" => $transactions
        ], 200);
    }
    public function restoreTransaction(string $id)
    {
        $transaction = Transaction::onlyTrashed()->find($id);
        if (!$transaction) {
            return response()->json([
                "status" => false,
                "message" => "Transaction not found"
            ], 404);
        }
        if (Gate::denies("restore", $transaction)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to restore this."
            ], 403);
        }
        $transaction->restore();
        return response()->json([
            "status" => true,
            "message" => "Successfully restore transaction"
        ], 200);
    }
    public function forceDeleteTransaction(string $id)
    {
        $transaction = Transaction::onlyTrashed()->find($id);
        if (!$transaction) {
            return response()->json([
                "status" => false,
                "message" => "Transaction not found"
            ], 404);
        }
        if (Gate::denies("forceDelete", $transaction)) {
            return response()->json([
                "status" => false,
                "message" => "You are not authorized to force delete this."
            ], 403);
        }
        $transaction->forceDelete();
        return response()->json([
            "status" => true,
            "message" => "Successfully force delete transaction"
        ], 200);
    }
}
