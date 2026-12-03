<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'fullname' => 'Milanda Nurul',
            'username' => 'admin',
            'password' => Hash::make('adminmila'),
            'gender' => 'Perempuan',
            'born' => '2002-06-21',
        ]);
    }
}
