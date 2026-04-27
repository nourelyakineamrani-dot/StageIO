<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@stagio.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        Admin::create([
            'user_id' => $user->id,
            'full_name' => 'Administrator',
            'phone' => '0555123456',
            'department' => 'NTIC',
            'position' => 'System Administrator'
        ]);
    }
}
