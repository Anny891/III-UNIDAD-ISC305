<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = User::where('email', 'admin@clase.test')->first();

        if (!$user) {
            $user = new User();
        }

        $user->name = 'Administrado';
        $user->email = 'admin@clase.test';
        $user->username = 'admin';
        $user->password = Hash::make('12345678');
        $user->save();
    }
}
