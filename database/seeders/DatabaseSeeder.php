<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MasterLokasi;
use App\Models\Kendaraan;
use App\Models\LogTransaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'nama_lengkap' => 'Admin Gudang',
            'email' => 'admin@pegadaian.co.id',
            'password' => Hash::make('password'),
            'role' => 'Admin Gudang',
            'remember_token' => Str::random(10),
        ]);

        $kepala = User::create([
            'nama_lengkap' => 'Kepala Gudang',
            'email' => 'kepala@pegadaian.co.id',
            'password' => Hash::make('password'),
            'role' => 'Kepala Gudang',
            'remember_token' => Str::random(10),
        ]);

        // 2. Seed Master Lokasi
        $lokasiA1 = MasterLokasi::create([
            'kode_lokasi' => 'A1',
            'nama_blok' => 'Blok A - Roda 4',
            'kapasitas' => 50,
            'terisi' => 2,
        ]);

        $lokasiB1 = MasterLokasi::create([
            'kode_lokasi' => 'B1',
            'nama_blok' => 'Blok B - Roda 2',
            'kapasitas' => 200,
            'terisi' => 1,
        ]);

        // 3. Seed Kendaraan
        $kendaraan1 = Kendaraan::create([
            'nomor_sbg' => 'SBG-998271',
            'nik_nasabah' => '7371021234560001',
            'nama_nasabah' => 'Budi Santoso',
            'nomor_polisi' => 'B 1234 XYZ',
            'merk_tipe' => 'Honda CRV',
            'status' => 'Gudang',
            'lokasi_id' => $lokasiA1->id_lokasi,
        ]);

        $kendaraan2 = Kendaraan::create([
            'nomor_sbg' => 'SBG-112233',
            'nik_nasabah' => '7371021234560002',
            'nama_nasabah' => 'Andi Wijaya',
            'nomor_polisi' => 'D 5678 AB',
            'merk_tipe' => 'Toyota Avanza',
            'status' => 'Gudang',
            'lokasi_id' => $lokasiA1->id_lokasi,
        ]);

        $kendaraan3 = Kendaraan::create([
            'nomor_sbg' => 'SBG-554433',
            'nik_nasabah' => '7371021234560003',
            'nama_nasabah' => 'Siti Aminah',
            'nomor_polisi' => 'F 9012 CD',
            'merk_tipe' => 'Honda Vario',
            'status' => 'Gudang',
            'lokasi_id' => $lokasiB1->id_lokasi,
        ]);

        // 4. Seed Log Transaksi
        LogTransaksi::create([
            'kendaraan_id' => $kendaraan1->id_kendaraan,
            'user_id' => $admin->id_user,
            'aktivitas' => 'Inbound',
            'keterangan' => 'Masuk ke Blok A1',
            'waktu_aksi' => now()->subDays(2),
        ]);

        LogTransaksi::create([
            'kendaraan_id' => $kendaraan2->id_kendaraan,
            'user_id' => $admin->id_user,
            'aktivitas' => 'Inbound',
            'keterangan' => 'Masuk ke Blok A1',
            'waktu_aksi' => now()->subDay(),
        ]);

        LogTransaksi::create([
            'kendaraan_id' => $kendaraan3->id_kendaraan,
            'user_id' => $admin->id_user,
            'aktivitas' => 'Inbound',
            'keterangan' => 'Masuk ke Blok B1',
            'waktu_aksi' => now()->subHours(5),
        ]);
    }
}
