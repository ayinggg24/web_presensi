<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate dulu
        DB::connection('mysql_induk')->statement('SET FOREIGN_KEY_CHECKS=0');
        DB::connection('mysql_induk')->table('menu_forms')->truncate();
        DB::connection('mysql_induk')->table('menu_groups')->truncate();
        DB::connection('mysql_induk')->statement('SET FOREIGN_KEY_CHECKS=1');

        // ── GROUP 1: DASHBOARD
        $dashboardId = DB::connection('mysql_induk')->table('menu_groups')->insertGetId([
            'nama'    => 'DASHBOARD',
            'urutan'  => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::connection('mysql_induk')->table('menu_forms')->insert([
            [
                'menu_group_id' => $dashboardId,
                'nama_form'     => 'Dashboard',
                'urutan'        => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);

        // ── GROUP 2: KEGIATAN
        $kegiatanId = DB::connection('mysql_induk')->table('menu_groups')->insertGetId([
            'nama'    => 'KEGIATAN',
            'urutan'  => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::connection('mysql_induk')->table('menu_forms')->insert([
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Generate Kegiatan',
                'urutan'        => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Stop Kegiatan',
                'urutan'        => 2,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Reopen Kegiatan',
                'urutan'        => 3,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'View / Detail Kegiatan',
                'urutan'        => 4,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Cetak',
                'urutan'        => 5,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Export Excel',
                'urutan'        => 6,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Delete Kegiatan',
                'urutan'        => 7,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $kegiatanId,
                'nama_form'     => 'Restore Kegiatan',
                'urutan'        => 8,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);

        // ── GROUP 3: MASTER
        $masterId = DB::connection('mysql_induk')->table('menu_groups')->insertGetId([
            'nama'    => 'MASTER',
            'urutan'  => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::connection('mysql_induk')->table('menu_forms')->insert([
            [
                'menu_group_id' => $masterId,
                'nama_form'     => 'Master User',
                'urutan'        => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'menu_group_id' => $masterId,
                'nama_form'     => 'Master Role & Permission',
                'urutan'        => 2,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
