<?php

namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            "nama_role" => "customer",
            "deskripsi" => "customer adalah pembeli",
        ]);

        Role::create([
            "nama_role" => "operator",
            "deskripsi" => "Operator adalah yang mengatur dalam pembelian",
        ]);

        Role::create([
            "nama_role" => "owner",
            "deskripsi" => "owner adalah admin rental",
        ]);

        Role::create([
            "nama_role" => "superAdmin",
            "deskripsi" => "Super admin adalah admin dari segala admin",
        ]);
    }
}
