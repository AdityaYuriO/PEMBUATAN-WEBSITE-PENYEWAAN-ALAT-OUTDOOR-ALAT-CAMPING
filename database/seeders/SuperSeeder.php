<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => "Super Admin",
            'email' => 'super@gmail.com',
            'password' => Hash::make('12345678'),
            'no_tel' => '085861599547',
            'foto' => 'hihu',
            'role_id' => '4',
        ]);
    }
}
