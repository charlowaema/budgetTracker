<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;

        // Monthly income vs expense for the year
        $yearlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $yearlyData[] = [
                'month' => date('M', mktime(0, 0, 0, $m, 1)),
                'income' => Transaction::forUser($userId)->income()->whereMonth('date', $m)->whereYear('date', $year)->sum('amount'),
                'expenses' => Transaction::forUser($userId)->expense()->whereMonth('date', $m)->whereYear('date', $year)->sum('amount'),
            ];
        }

        // Category breakdown for selected month
        $categoryBreakdown = Transaction::forUser($userId)
            ->expense()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->with('category')
            ->get()
            ->groupBy('category.name')
            ->map(fn($g) => [
                'total' => $g->sum('amount'),
                'count' => $g->count(),
                'color' => $g->first()->category->color ?? '#6366f1',
            ])
            ->sortByDesc('total');

        // Income breakdown for selected month
        $incomeBreakdown = Transaction::forUser($userId)
            ->income()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->with('category')
            ->get()
            ->groupBy('category.name')
            ->map(fn($g) => [
                'total' => $g->sum('amount'),
                'count' => $g->count(),
                'color' => $g->first()->category->color ?? '#10b981',
            ])
            ->sortByDesc('total');

        // Daily spending for selected month
        $dailySpending = Transaction::forUser($userId)
            ->expense()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->selectRaw('DATE(date) as day, SUM(amount) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $totalIncome = Transaction::forUser($userId)->income()->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $totalExpenses = Transaction::forUser($userId)->expense()->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $netSavings = $totalIncome - $totalExpenses;
        $savingsRate = $totalIncome > 0 ? round(($netSavings / $totalIncome) * 100, 1) : 0;

        // Highest transactions
        $topExpenses = Transaction::forUser($userId)->expense()
            ->whereMonth('date', $month)->whereYear('date', $year)
            ->with('category')->orderBy('amount', 'desc')->limit(5)->get();

        return view('reports.index', compact(
            'yearlyData', 'categoryBreakdown', 'incomeBreakdown', 'dailySpending',
            'totalIncome', 'totalExpenses', 'netSavings', 'savingsRate',
            'topExpenses', 'year', 'month'
        ));
    }

    public function export(Request $request)
    {
        $userId = Auth::id();
        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;

        $transactions = Transaction::forUser($userId)
            ->with('category')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        $filename = "transactions_{$year}_{$month}.csv";
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Category', 'Type', 'Amount', 'Description']);
            foreach ($transactions as $t) {
                fputcsv($file, [$t->date->format('Y-m-d'), $t->category->name ?? '', $t->type, $t->amount, $t->description]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
