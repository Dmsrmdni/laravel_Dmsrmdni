<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hospitals = Hospital::all();

        if ($hospitals->count() === 0) {
            $this->command->warn('Tidak ada data hospital, jalankan HospitalSeeder dulu.');
            return;
        }

        $data = [
            ['name' => 'Andi Setiawan', 'address' => 'Jl. Mawar No. 12, Jakarta', 'phone' => '081234567890'],
            ['name' => 'Budi Santoso', 'address' => 'Jl. Melati No. 5, Bandung', 'phone' => '081298765432'],
            ['name' => 'Citra Lestari', 'address' => 'Jl. Kenanga No. 7, Surabaya', 'phone' => '081377788899'],
            ['name' => 'Dewi Anggraini', 'address' => 'Jl. Flamboyan No. 21, Medan', 'phone' => '081355566677'],
            ['name' => 'Eko Prasetyo', 'address' => 'Jl. Dahlia No. 10, Yogya', 'phone' => '081388899900'],
            ['name' => 'Fitri Handayani', 'address' => 'Jl. Merpati No. 4, Bekasi', 'phone' => '081311122233'],
            ['name' => 'Gilang Saputra', 'address' => 'Jl. Anggrek No. 30, Semarang', 'phone' => '081399988877'],
            ['name' => 'Hani Puspita', 'address' => 'Jl. Cendana No. 15, Denpasar', 'phone' => '081377755566'],
            ['name' => 'Irwan Kurniawan', 'address' => 'Jl. Nangka No. 18, Makassar', 'phone' => '081344433322'],
            ['name' => 'Joko Susilo', 'address' => 'Jl. Rambutan No. 8, Palembang', 'phone' => '081322211144'],
        ];

        foreach ($data as $patient) {
            Patient::create([
                'name' => $patient['name'],
                'address' => $patient['address'],
                'phone' => $patient['phone'],
                'hospital_id' => $hospitals->random()->id,
            ]);
        }
    }
}
