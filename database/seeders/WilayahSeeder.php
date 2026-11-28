<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;


class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('wilayah/');

        $tables = [
            'provinces' => 'provinces.csv',
            'regencies' => 'regencies.csv',
            'districts' => 'districts.csv',
            'villages' => 'villages.csv',
        ];

        foreach ($tables as $table => $file) {
            $filePath = $path . $file;

            if (!file_exists($filePath)) {
                throw new RuntimeException(
                    "File {$file} tidak ditemukan."
                );
            }

            $handle = fopen($filePath, 'r');

            $header = fgetcsv($handle);

            if (!$header) {
                throw new RuntimeException(
                    "File {$file} kosong."
                );
            }

            $header = array_map(
                fn ($column) => strtolower(trim($column)),
                $header
            );

            $count = 0;
            $batch = [];

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) !== count($header)) {
                    continue;
                }

                $data = array_combine($header, $row);

                $batch[] = [
                    'id' => $data['id'],
                    'name' => $data['name'],
                    ...match ($table) {
                        'regencies' => [
                            'province_id' => $data['province_id'],
                        ],
                        'districts' => [
                            'regency_id' => $data['regency_id'],
                        ],
                        'villages' => [
                            'district_id' => $data['district_id'],
                        ],
                        default => [],
                    },
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (count($batch) >= 1000) {
                    DB::table($table)->insert($batch);

                    $count += count($batch);
                    $batch = [];
                }
            }

            if (!empty($batch)) {
                DB::table($table)->insert($batch);
                $count += count($batch);
            }

            fclose($handle);

            $this->command->info(
                "{$table}: {$count} data berhasil diproses."
            );
        }
    }
}
