<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\Budget;
use App\Models\SavingsGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        // Monthly stats
        $monthlyIncome = Transaction::forUser($userId)->income()->thisMonth()->sum('amount');
        $monthlyExpenses = Transaction::forUser($userId)->expense()->thisMonth()->sum('amount');
        $totalBalance = Transaction::forUser($userId)->income()->sum('amount')
                      - Transaction::forUser($userId)->expense()->sum('amount');
        $savingsRate = $monthlyIncome > 0 ? round((($monthlyIncome - $monthlyExpenses) / $monthlyIncome) * 100, 1) : 0;

        // Recent transactions
        $recentTransactions = Transaction::forUser($userId)
            ->with('category')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Spending by category (this month)
        $spendingByCategory = Transaction::forUser($userId)
            ->expense()
            ->thisMonth()
            ->with('category')
            ->get()
            ->groupBy('category.name')
            ->map(fn($group) => $group->sum('amount'));

        // Monthly overview - last 6 months
        $monthlyOverview = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyOverview[] = [
                'month' => $date->format('M'),
                'income' => Transaction::forUser($userId)->income()
                    ->whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('amount'),
                'expenses' => Transaction::forUser($userId)->expense()
                    ->whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('amount'),
            ];
        }

        // Top spending category
        $topCategory = Transaction::forUser($userId)
            ->expense()
            ->thisMonth()
            ->with('category')
            ->get()
            ->groupBy('category.name')
            ->map(fn($g) => $g->sum('amount'))
            ->sortDesc()
            ->first();

        // Budgets overview
        $budgets = Budget::where('user_id', $userId)
            ->with('category')
            ->where('month', now()->month)
            ->where('year', now()->year)
            ->get();

        // Savings goals
        $savingsGoals = SavingsGoal::where('user_id', $userId)
            ->where('completed', false)
            ->orderBy('deadline')
            ->limit(3)
            ->get();

        return view('dashboard.index', compact(
            'monthlyIncome', 'monthlyExpenses', 'totalBalance', 'savingsRate',
            'recentTransactions', 'spendingByCategory', 'monthlyOverview',
            'topCategory', 'budgets', 'savingsGoals'
        ));
    }
}
