<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SpvRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }



    public function build()
    {
        return $this->view('emails.spv_rejected')
        ->subject('Permit Telah Ditolak')
            ->with([
                'title' => 'Permit Rejected by Supervisor',
                'data' => $this->data
            ]);
    }
}
