<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'RS Sehat Selalu',
                'address' => 'Jl. Merdeka No. 10, Jakarta',
                'email' => 'info@rssehatselalu.com',
                'phone' => '021-5551234',
            ],
            [
                'name' => 'RS Harapan Bunda',
                'address' => 'Jl. Mawar No. 25, Bandung',
                'email' => 'kontak@rsharapanbunda.com',
                'phone' => '022-7345678',
            ],
            [
                'name' => 'RS Kasih Ibu',
                'address' => 'Jl. Melati No. 5, Surabaya',
                'email' => 'admin@rskasihibu.com',
                'phone' => '031-4567890',
            ],
            [
                'name' => 'RS Mitra Keluarga',
                'address' => 'Jl. Sudirman No. 15, Bekasi',
                'email' => 'halo@rsmitrakeluarga.com',
                'phone' => '021-8765432',
            ],
            [
                'name' => 'RS Citra Medika',
                'address' => 'Jl. Diponegoro No. 88, Semarang',
                'email' => 'info@rscitramedika.com',
                'phone' => '024-3456789',
            ],
            [
                'name' => 'RS Bhakti Husada',
                'address' => 'Jl. Ahmad Yani No. 123, Yogyakarta',
                'email' => 'cs@rsbhaktihusada.com',
                'phone' => '0274-987654',
            ],
            [
                'name' => 'RS Medika Sejahtera',
                'address' => 'Jl. Gatot Subroto No. 77, Medan',
                'email' => 'admin@rsmedikasejahtera.com',
                'phone' => '061-4561234',
            ],
            [
                'name' => 'RS Pelita Harapan',
                'address' => 'Jl. Gajah Mada No. 12, Denpasar',
                'email' => 'info@rspelitaharapan.com',
                'phone' => '0361-765432',
            ],
            [
                'name' => 'RS Bunda Mulia',
                'address' => 'Jl. Veteran No. 20, Makassar',
                'email' => 'kontak@rsbundamulia.com',
                'phone' => '0411-123456',
            ],
            [
                'name' => 'RS Amanah',
                'address' => 'Jl. Pahlawan No. 45, Palembang',
                'email' => 'halo@rsamanah.com',
                'phone' => '0711-987321',
            ],
        ];

        foreach ($data as $hospital) {
            Hospital::firstOrCreate(
                ['email' => $hospital['email']],
                $hospital
            );
        }
    }
}
