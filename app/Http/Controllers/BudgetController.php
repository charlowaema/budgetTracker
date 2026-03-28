<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $month = now()->month;
        $year = now()->year;

        $budgets = Budget::where('user_id', $userId)
            ->with('category')
            ->where('month', $month)
            ->where('year', $year)
            ->get()
            ->map(function ($budget) use ($userId) {
                $budget->spent = Transaction::where('user_id', $userId)
                    ->where('category_id', $budget->category_id)
                    ->where('type', 'expense')
                    ->whereMonth('date', $budget->month)
                    ->whereYear('date', $budget->year)
                    ->sum('amount');
                $budget->remaining = max(0, $budget->amount - $budget->spent);
                $budget->percentage = $budget->amount > 0 ? min(100, round(($budget->spent / $budget->amount) * 100, 1)) : 0;
                return $budget;
            });

        $categories = Category::forUser($userId)->expense()->get();
        $totalBudget = $budgets->sum('amount');
        $totalSpent = $budgets->sum('spent');

        return view('budgets.index', compact('budgets', 'categories', 'totalBudget', 'totalSpent', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['period'] = 'monthly';

        Budget::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'category_id' => $validated['category_id'],
                'month' => $validated['month'],
                'year' => $validated['year'],
            ],
            $validated
        );

        return redirect()->route('budgets.index')->with('success', 'Budget saved!');
    }

    public function destroy(Budget $budget)
    {
        $budget->where('user_id', Auth::id())->delete();
        return redirect()->route('budgets.index')->with('success', 'Budget removed!');
    }
}
