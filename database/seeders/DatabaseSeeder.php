<?php

namespace Database\Seeders;

use App\Models\Meja;
use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SupplierSeeder::class,
        ]);

        if (Meja::count() === 0) {
            Meja::insert([
                ['nomor_meja' => 'M01', 'kapasitas' => 2, 'zona' => 'Indoor', 'status' => 'Tersedia'],
                ['nomor_meja' => 'M02', 'kapasitas' => 4, 'zona' => 'Indoor', 'status' => 'Terisi'],
                ['nomor_meja' => 'V01', 'kapasitas' => 6, 'zona' => 'VIP', 'status' => 'Tersedia'],
            ]);
        }

        if (Pegawai::count() === 0) {
            Pegawai::insert([
                ['nama' => 'Budi Santoso', 'jabatan' => 'chef', 'nomor' => '081311223344'],
                ['nama' => 'Siti Aminah', 'jabatan' => 'Waiter', 'nomor' => '081355667788'],
                ['nama' => 'Andi Wijaya', 'jabatan' => 'Kasir', 'nomor' => '081399001122'],
            ]);
        }

        if (DB::table('menu')->count() === 0) {
            DB::table('menu')->insert([
                [
                    'nama_menu' => 'Nasi Goreng Spesial',
                    'kategori' => 'Makanan',
                    'deskripsi' => 'Nasi goreng bumbu rempah dengan ayam suwir, telur mata sapi, dan kerupuk.',
                    'harga' => 28000,
                ],
                [
                    'nama_menu' => 'Es Kopi Susu Gula Aren',
                    'kategori' => 'Minuman',
                    'deskripsi' => 'Perpaduan espresso house blend, susu segar, dan gula aren organik.',
                    'harga' => 22000,
                ],
                [
                    'nama_menu' => 'Pudding Cokelat Vla',
                    'kategori' => 'Dessert',
                    'deskripsi' => 'Pudding cokelat lembut disajikan dengan saus vla vanila dingin.',
                    'harga' => 18000,
                ],
            ]);
        }
    }
}