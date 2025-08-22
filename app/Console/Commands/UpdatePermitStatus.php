<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Permit; // Pastikan model Permit di-import
use Carbon\Carbon;

class UpdatePermitStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permits:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update status_pekerjaan menjadi selesai (2) jika tanggal selesai sudah lewat';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today(); // ambil tanggal hari ini

        // Ambil permit yang status_pekerjaan = 1 (berlangsung) dan tanggal selesai sudah lewat atau hari ini
        $permits = Permit::where('status_pekerjaan', 1)
                        ->whereDate('tanggal_pekerjaan_selesai', '<=', $today)
                        ->get();

        foreach ($permits as $permit) {
            $permit->status_pekerjaan = 2; // set menjadi selesai
            $permit->save(); // simpan perubahan

            $this->info("Permit ID {$permit->id} telah diupdate menjadi SELESAI (2).");
        }

        $this->info('Update status_pekerjaan selesai dijalankan.');
    }
}