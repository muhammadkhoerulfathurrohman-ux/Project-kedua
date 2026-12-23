<?php

namespace App\Mail;

use App\Models\CounselingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCounselingRequest extends Mailable
{
    use Queueable, SerializesModels;

    public CounselingRequest $requestData;

    public function __construct(CounselingRequest $requestData)
    {
        $this->requestData = $requestData;
    }

    public function build()
    {
        return $this->subject('Permintaan Konseling Baru dari ' . $this->requestData->student->name)
                    ->view('emails.new_request');
    }
}
