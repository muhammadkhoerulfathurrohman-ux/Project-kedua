<?php

namespace App\Mail;

use App\Models\CounselingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CounselingReply extends Mailable
{
    use Queueable, SerializesModels;

    public CounselingRequest $requestData;

    public function __construct(CounselingRequest $requestData)
    {
        $this->requestData = $requestData;
    }

    public function build()
    {
        return $this->subject('Balasan Konseling untuk Topik: ' . $this->requestData->topic)
                    ->view('emails.reply');
    }
}
