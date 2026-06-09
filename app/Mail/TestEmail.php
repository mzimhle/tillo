<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestEmail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Test Email - #'.rand(1000,9999))
            ->view('emails.test-email');
    }
}
