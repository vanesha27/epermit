<?php

namespace App\Services;

use App\Models\Permit;
use Carbon\Carbon;

class PermitService
{
    public static function updateStatusPekerjaan(Permit $permit)
    {
        if ($permit->status_permit == 1) {
            $today = Carbon::today()->format('Y-m-d');

            $tanggal_mulai = Carbon::parse($permit->tanggal_pekerjaan_mulai)->format('Y-m-d');
            $tanggal_selesai = Carbon::parse($permit->tanggal_pekerjaan_selesai)->format('Y-m-d');

            if ($tanggal_mulai > $today) {
                $permit->status_pekerjaan = 0; // Belum Mulai
            } elseif ($tanggal_mulai <= $today && $tanggal_selesai >= $today) {
                $permit->status_pekerjaan = 1; // Sedang Berlangsung
            } elseif ($tanggal_selesai < $today) {
                $permit->status_pekerjaan = 2; // Selesai otomatis karena tanggal
            }

            $permit->save(); // Simpan hasil update
        }
    }
}
