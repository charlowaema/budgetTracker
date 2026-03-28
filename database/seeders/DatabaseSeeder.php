<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::firstOrCreate(
            ['email' => 'demo@budgettracker.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );

        // Default categories
        $incomeCategories = [
            ['name' => 'Salary', 'icon' => 'briefcase', 'color' => '#10b981'],
            ['name' => 'Freelance', 'icon' => 'laptop', 'color' => '#06b6d4'],
            ['name' => 'Business', 'icon' => 'building', 'color' => '#8b5cf6'],
            ['name' => 'Investments', 'icon' => 'trending-up', 'color' => '#f59e0b'],
            ['name' => 'Other Income', 'icon' => 'plus-circle', 'color' => '#84cc16'],
        ];

        $expenseCategories = [
            ['name' => 'Food & Dining', 'icon' => 'utensils', 'color' => '#ef4444'],
            ['name' => 'Housing', 'icon' => 'home', 'color' => '#f97316'],
            ['name' => 'Transport', 'icon' => 'car', 'color' => '#3b82f6'],
            ['name' => 'Entertainment', 'icon' => 'film', 'color' => '#a855f7'],
            ['name' => 'Healthcare', 'icon' => 'heart', 'color' => '#ec4899'],
            ['name' => 'Shopping', 'icon' => 'shopping-bag', 'color' => '#14b8a6'],
            ['name' => 'Education', 'icon' => 'book-open', 'color' => '#6366f1'],
            ['name' => 'Utilities', 'icon' => 'zap', 'color' => '#eab308'],
        ];

        foreach ($incomeCategories as $cat) {
            Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => $cat['name'], 'type' => 'income'],
                array_merge($cat, ['user_id' => $user->id, 'type' => 'income'])
            );
        }

        foreach ($expenseCategories as $cat) {
            Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => $cat['name'], 'type' => 'expense'],
                array_merge($cat, ['user_id' => $user->id, 'type' => 'expense'])
            );
        }
    }
}
