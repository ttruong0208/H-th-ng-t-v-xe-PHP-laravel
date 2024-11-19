<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExampleMailTrain extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $jsonData = $this->details['order_info']['info'];
        $dataArray = json_decode($jsonData, true);
        return $this->subject('Thông tin đặt vé từ Sbay')
                    ->view('emails.mail_booking_train')
                    ->with([
                        'data' => $this->details['order_info'], 
                        'dataArray' => $dataArray              
                    ]);
    }

}
