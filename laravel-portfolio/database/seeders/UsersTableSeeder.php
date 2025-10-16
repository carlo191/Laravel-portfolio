<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newUser = new User();
        $newUser->name = 'Test User';
        $newUser->email = 'test@example.com';
        $newUser->password = bcrypt('password'); // fondamentale criptare la password
        $newUser->save();
    }
}
