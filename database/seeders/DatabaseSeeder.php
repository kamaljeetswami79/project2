<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::factory()->create([
            'name' => 'Abbey Travels',
            'email' => 'abbey@gmail.com',
            'password' => Hash::make('admin@123'),
            'about' => "Admin for Abbey Travels",
        ]);
    }

    public function dashboard(){
        dd(123);
    }
}
