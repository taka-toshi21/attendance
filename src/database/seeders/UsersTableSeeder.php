<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::insert([
            [
                'name' => 'testAdmin1',
                'email' => '1111@example.com',
                'password' => Hash::make('password'),
                'role' => '1',
            ],
            [
                'name' => 'test2',
                'email' => '2222@example.com',
                'password' => Hash::make('password'),
                'role' => null,
            ],
            [
                'name' => 'test3',
                'email' => '3333@example.com',
                'password' => Hash::make('password'),
                'role' => null,
            ],
        ]);
    }
}
