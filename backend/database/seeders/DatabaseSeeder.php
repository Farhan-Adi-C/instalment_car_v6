<?php

namespace Database\Seeders;

use App\Models\Month;
use App\Models\Regional;
use App\Models\User;
use App\Models\Validator;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Validator::create([
            "name" => "Farhan V",
            "user_id" => 1
        ]);

        Month::create([
            "month" => 12,
            "description" => "12 Month"
        ]);
        Month::create([
            "month" => 24,
            "description" => "24 Month"
        ]);

        Regional::create([
            "province" => "Jateng",
            "district" => "Semarang"
        ]);
    }
}
