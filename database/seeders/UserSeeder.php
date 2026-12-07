<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //User Customer
        $UserCus = User::create([
            "name" => "Alin Juliani",
            "email" => "julianialin053@gmail.com",
            "no_tel" => "081317424841",
            "foto" => "null",
            "role_id" => "1",
            "status" => "aktif",
            "password" => Hash::make("12345678"),
        ]);

        Customer::create([
            "user_id" => $UserCus->id,
            "nama_lengkap" => "Alin Juliani",
            "nama_panggilan" => "Ajul",
            "tanggal_lahir" => "2008-07-10",
            "tempat_lahir" => "Ciamis",
            "jenis_kelamin" => "P",
            "no_tel" => "081317424841",
            "golda" => "A",
            "email" => "julianialin053@gmail.com",
            "province" => "Jawa Barat",
            "regency" => "Ciamis",
            "district" => "Panawangan",
            "village" => "Susuru",
            "kode_pos" => "46255",
            "alamat" => "RT 08 RW 06",
            "nama_kontak_darurat" => "Ibu",
            "hub_kontak_darurat" => "Ibu Kandung",
            "no_tel_kontak_darurat" => "081313605575",
            "identitas" => "KTP",
            "foto_identitas" => "null",
            "nomor_identitas" => "320710105007080001",
            "foto_diri" => "null",
        ]);


        ///user Super Admin
        User::create([
            'name' => "Super Admin",
            'email' => "superadmin@gmail.com",
            'no_tel' => "085861599547",
            'foto' => "null",
            'role_id' => "4",
            'status' => "aktif",
            'password' => Hash::make('12345678'),
        ]);

        /// User Owner
    }
}
