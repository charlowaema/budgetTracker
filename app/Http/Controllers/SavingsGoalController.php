<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingsGoalController extends Controller
{
    public function index()
    {
        $goals = SavingsGoal::where('user_id', Auth::id())
            ->orderBy('completed')
            ->orderBy('deadline')
            ->get()
            ->map(function ($goal) {
                $goal->percentage = $goal->target_amount > 0
                    ? min(100, round(($goal->current_amount / $goal->target_amount) * 100, 1))
                    : 0;
                $goal->remaining = max(0, $goal->target_amount - $goal->current_amount);
                return $goal;
            });

        return view('goals.index', compact('goals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'target_amount' => 'required|numeric|min:1',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['current_amount'] = $validated['current_amount'] ?? 0;

        SavingsGoal::create($validated);

        return redirect()->route('goals.index')->with('success', 'Goal created!');
    }

    public function update(Request $request, SavingsGoal $goal)
    {
        $request->validate(['add_amount' => 'required|numeric|min:0.01']);
        $goal->increment('current_amount', $request->add_amount);

        if ($goal->current_amount >= $goal->target_amount) {
            $goal->update(['completed' => true]);
        }

        return redirect()->route('goals.index')->with('success', 'Goal updated!');
    }

    public function destroy(SavingsGoal $goal)
    {
        $goal->where('user_id', Auth::id())->delete();
        return redirect()->route('goals.index')->with('success', 'Goal deleted!');
    }
}
