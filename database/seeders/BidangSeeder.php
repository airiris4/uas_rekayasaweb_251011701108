<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bidang;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        $dataBidang = [
            [
                'nama_bidang' => 'Teknologi Informasi',
                'deskripsi' => 'Pekerjaan di bidang teknologi dan komputer.',
            ],
            [
                'nama_bidang' => 'Marketing',
                'deskripsi' => 'Pekerjaan pemasaran produk dan jasa.',
            ],
            [
                'nama_bidang' => 'Administrasi',
                'deskripsi' => 'Pekerjaan pengelolaan administrasi perusahaan.',
            ],
            [
                'nama_bidang' => 'Keuangan',
                'deskripsi' => 'Pekerjaan pengelolaan keuangan dan akuntansi.',
            ],
            [
                'nama_bidang' => 'Desain Grafis',
                'deskripsi' => 'Pekerjaan desain visual dan kreativitas.',
            ],
            [
                'nama_bidang' => 'Sumber Daya Manusia',
                'deskripsi' => 'Pekerjaan pengelolaan sumber daya manusia.',
            ],
        ];

        foreach ($dataBidang as $bidang) {
            Bidang::firstOrCreate(
                ['nama_bidang' => $bidang['nama_bidang']],
                $bidang
            );
        }
    }
}
