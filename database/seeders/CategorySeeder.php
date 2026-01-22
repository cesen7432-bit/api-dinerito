<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Salary',
            'Food',
            'Services',
            'Rent',
            'Transport',
            'Entertainment',
            'Others',
        ];

        // Assign categories to the first user (customize as needed)
        $userId = DB::table('users')->value('id');
        if ($userId) {
            foreach ($categories as $category) {
                DB::table('categories')->insert([
                    'user_id' => $userId,
                    'name' => $category,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
