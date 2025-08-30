<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(!User::where('email', 'patrick@hotmail.com')->first()){
            User::create([
                'name' => 'Patrick',
                'email' => 'patrick@hotmail.com',
                'password' => Hash::make('senha123', ['rounds' => 12]),
            ]);
        }
        if(!User::where('email', 'teste@hotmail.com')->first()){
            User::create([
                'name' => 'Teste',
                'email' => 'teste@hotmail.com',
                'password' => Hash::make('senha123', ['rounds' => 12]),
            ]);
        }
    }
}
