<?php

namespace App\Observers;

use App\Models\Permit;
use Illuminate\Support\Carbon;

class PermitObserver
{
    public function updating(Permit $permit)
    {
        // Cegah update jika pekerjaan sudah selesai
        if ($permit->getOriginal('status_pekerjaan') == 2) {
            throw new \Exception('Pekerjaan sudah selesai dan tidak dapat diubah.');
        }

        // Jika status_pekerjaan akan diubah menjadi 2 (terminate manual), biarkan
        if ($permit->status_pekerjaan == 2) {
            return;
        }

        // Hanya proses jika status_permit = 1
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
        }
    }
}
