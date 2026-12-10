<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $actor = User::firstOrCreate([
            'email' => 'isc305@example.com',
        ], [
            'name' => 'Usuario ISC305',
            'password' => 'password',
        ]);

        Auth::setUser($actor);

        try {
            Product::factory()->count(10)->create();
        } finally {
            Auth::forgetGuards();
        }
    }
}
