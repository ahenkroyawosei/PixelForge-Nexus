<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Admin = User::create([
            'name' => 'Yaw Osei Ahenkro',
            'email' => 'ahenkroyawosei@gmail.com',
            'password' => hash::make('12345678')
        ]);

        $Admin->assignRole('Admin');

         $Developer = User::create([
            'name' => 'developer',
            'email' => 'developer@gmail.com',
            'password' => hash::make('12345678')
        ]);

        $Developer->assignRole('Developer');

         $ProjectLead = User::create([
            'name' => 'Project Lead',
            'email' => 'projectlead@gmail.com',
            'password' => hash::make('12345678')
        ]);

        $ProjectLead->assignRole('Project Lead');

    }
}
