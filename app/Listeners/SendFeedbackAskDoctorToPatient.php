<?php

namespace App\Listeners;

use App\Events\AskDoctorSubmit;
use App\Mail\AskDoctorSendToMarketing;
use App\Mail\AskDoctorSendToPatient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendFeedbackAskDoctorToPatient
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
        Mail::to($event->patientQuestion->patient_email)
            ->send(new AskDoctorSendToPatient($event->patientQuestion->patient_email));
    }
}
