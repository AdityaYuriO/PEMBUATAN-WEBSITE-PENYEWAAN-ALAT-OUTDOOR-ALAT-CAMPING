<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_kategori' => 'Tenda & Shelter',
                'slug'          => 'tenda-shelter',
                'deskripsi'     => 'Tenda dome kapasitas 2P–6P, tenda ultralight, glamping, flysheet, footprint, tiang flysheet, dan hammock.',
                'ikon'          => 'tent',
                'warna'         => 'emerald',
                'gambar'        => null,
                'urutan'        => 1,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Alat Tidur',
                'slug'          => 'alat-tidur',
                'deskripsi'     => 'Sleeping bag polar, dacron, dan bulu angsa (mummy/tikar), matras spons, foil, serta sleeping pad angin.',
                'ikon'          => 'moon',
                'warna'         => 'violet',
                'gambar'        => null,
                'urutan'        => 2,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Tas & Carrier',
                'slug'          => 'tas-carrier',
                'deskripsi'     => 'Carrier gunung 45L–80L, daypack 20L–30L, waist bag outdoor, dry bag anti air, dan rain cover.',
                'ikon'          => 'backpack',
                'warna'         => 'amber',
                'gambar'        => null,
                'urutan'        => 3,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Alat Masak & Makan',
                'slug'          => 'alat-masak-makan',
                'deskripsi'     => 'Kompor portable, kompor windproof & ultralight, cooking set/nesting, ketel gunung, grill pan, dan gelas lipat.',
                'ikon'          => 'flame',
                'warna'         => 'coral',
                'gambar'        => null,
                'urutan'        => 4,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Penerangan & Elektronik',
                'slug'          => 'penerangan-elektronik',
                'deskripsi'     => 'Headlamp rechargeable & baterai, lampu tenda/lentera, senter tangan, handy talky (HT), dan powerbank outdoor.',
                'ikon'          => 'flashlight',
                'warna'         => 'sky',
                'gambar'        => null,
                'urutan'        => 5,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Pakaian & Alas Kaki',
                'slug'          => 'pakaian-alas-kaki',
                'deskripsi'     => 'Sepatu tracking/gunung, jaket waterproof, jaket bulu angsa, ponco/jas hujan, gaiter, dan sarung tangan.',
                'ikon'          => 'shirt',
                'warna'         => 'teal',
                'gambar'        => null,
                'urutan'        => 6,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Pendakian & Safety',
                'slug'          => 'pendakian-safety',
                'deskripsi'     => 'Trekking pole lipat dan teleskopik, kompas bidik, peluit survival, emergency blanket, dan kotak P3K.',
                'ikon'          => 'compass',
                'warna'         => 'rose',
                'gambar'        => null,
                'urutan'        => 7,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Camping Santai',
                'slug'          => 'camping-santai',
                'deskripsi'     => 'Kursi lipat outdoor, meja lipat portable, cooler box, lampu tumblr, dan tenda toilet/ganti untuk family camp.',
                'ikon'          => 'chair',
                'warna'         => 'slate',
                'gambar'        => null,
                'urutan'        => 8,
                'is_active'     => true,
            ],
            [
                'nama_kategori' => 'Paket Bundling Hemat',
                'slug'          => 'paket-bundling-hemat',
                'deskripsi'     => 'Paket lengkap siap berangkat untuk solo hiking, camping berdua, hingga family camp dengan harga lebih hemat.',
                'ikon'          => 'package',
                'warna'         => 'emerald',
                'gambar'        => null,
                'urutan'        => 9,
                'is_active'     => false,
            ],
            [
                'nama_kategori' => 'Ekspedisi & Panjat',
                'slug'          => 'ekspedisi-panjat',
                'deskripsi'     => 'Perlengkapan teknis khusus ekspedisi panjang seperti harness, carabiner, tali karmantel, dan helm panjat.',
                'ikon'          => 'mountain',
                'warna'         => 'amber',
                'gambar'        => null,
                'urutan'        => 10,
                'is_active'     => false,
            ],
        ];

        foreach ($items as $data) {
            $kategori = Kategori::withTrashed()->updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Jika sebelumnya pernah ter-soft-delete, kembalikan otomatis
            if ($kategori->trashed()) {
                $kategori->restore();
            }
        }
    }
}
