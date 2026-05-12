<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// =====================================================================
// Jalankan dengan: php artisan db:seed --class=SyncFromIndukSeeder
// File ini: database/seeders/SyncFromIndukSeeder.php
// =====================================================================

class SyncFromIndukSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Memulai sync data dari db_induk...');

        // ── 1. Sync Divisi ───────────────────────────────────────────
        // Ambil semua divisi dari db_induk
        $divisis = DB::connection('db_induk')->table('divisi')->get();

        foreach ($divisis as $divisi) {
            DB::connection('mysql')->table('divisis')->updateOrInsert(
                ['id' => $divisi->id],
                [
                    'id'          => $divisi->id,
                    'nama_divisi' => $divisi->nama_divisi,
                    'updated_at'  => now(),
                    'created_at'  => now(),
                ]
            );
        }
        $this->command->info('✅ Divisi berhasil disync: ' . $divisis->count() . ' data');

        // ── 2. Sync Jabatan ──────────────────────────────────────────
        $jabatans = DB::connection('db_induk')->table('jabatan')->get();

        foreach ($jabatans as $jabatan) {
            DB::connection('mysql')->table('jabatans')->updateOrInsert(
                ['id' => $jabatan->id],
                [
                    'id'           => $jabatan->id,
                    'nama_jabatan' => $jabatan->nama_jabatan,
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]
            );
        }
        $this->command->info('✅ Jabatan berhasil disync: ' . $jabatans->count() . ' data');

        // ── 3. Sync Karyawan ─────────────────────────────────────────
        $karyawans = DB::connection('db_induk')->table('karyawans')
            ->where('status', 'aktif')
            ->get();

        foreach ($karyawans as $k) {
            DB::connection('mysql')->table('karyawans')->updateOrInsert(
                ['nik' => $k->nik],
                [
                    'nik'           => $k->nik,
                    'nama'          => $k->nama,
                    'divisi_id'     => $k->divisi_id,
                    'jabatan_id'    => $k->jabatan_id,
                    'status'        => $k->status,
                    'updated_at'    => now(),
                    'created_at'    => now(),
                ]
            );
        }
        $this->command->info('✅ Karyawan berhasil disync: ' . $karyawans->count() . ' data');

        $this->command->info('🎉 Semua data berhasil disinkronkan!');
    }
}
