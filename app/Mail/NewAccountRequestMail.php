<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAccountRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $requestData;

    /**
     * Create a new message instance.
     */
    public function __construct($requestData)
    {
        $this->requestData = $requestData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Permintaan Pembuatan Akun Baru')
                    ->view('emails.new_account_request')
                    ->with('requestData', $this->requestData);
    }
}
