<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $user = User::firstOrCreate(
                ['email' => 'demo@insureai.test'],
                ['name' => 'Анна Смирнова', 'password' => 'Demo12345!']
            );

            if ($user->wasRecentlyCreated) {
                $user->applications()->createMany([
                    ['type' => 'property', 'amount' => 800000, 'months' => 12, 'premium' => 9600],
                    ['type' => 'travel', 'amount' => 200000, 'months' => 1, 'premium' => 800],
                ]);
            }
        });
    }
}
