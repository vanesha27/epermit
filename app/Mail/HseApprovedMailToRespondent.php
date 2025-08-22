<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HseApprovedMailToRespondent extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    protected $pdfContent;
    protected $pdfFileName;

    public function __construct($data, $pdfContent = null, $pdfFileName = null)
    {
        $this->data = $data;
        $this->pdfContent = $pdfContent;
        $this->pdfFileName = $pdfFileName;
    }

    public function build()
    {
        $mail = $this->view('emails.hse_approved_to_respondent')
            ->subject('E-PTW ' . ($this->data['nama_kontraktor'] ?? 'Unknown') . ' ' .
                ($this->data['aktivitas'] ?? 'No Activity') . ' ' .
                now()->format('d-m-Y'))
            ->with([
                'title' => 'Permit Approved',
                'data' => $this->data
            ]);
        
        // Attach PDF if available
        if ($this->pdfContent && $this->pdfFileName) {
            $mail->attachData($this->pdfContent, $this->pdfFileName, [
                'mime' => 'application/pdf',
            ]);
        }
        
        return $mail;
    }
}