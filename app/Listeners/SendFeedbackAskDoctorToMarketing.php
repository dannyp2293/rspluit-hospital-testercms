<?php

namespace App\Listeners;

use App\Events\AskDoctorSubmit;
use App\Mail\AskDoctorSendToMarketing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendFeedbackAskDoctorToMarketing
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AskDoctorSubmit $event): void
    {
        Mail::to($event->marketingMail)
            ->send(new AskDoctorSendToMarketing($event->patientQuestion));
    }
}
