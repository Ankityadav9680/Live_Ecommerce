<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'admin@example.com')->first();

        if (!$user) {
            $user = new User();
        }

        $user->name = 'admin';
        $user->email = 'admin@example.com';
        $user->role = 1;
        $user->password = Hash::make('admin@123');
        $user->save();
    }
    
}
