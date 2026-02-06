<?php

namespace App\Providers;

use App\Events\AppointmentCreated;
use App\Events\AskDoctorSubmit;
use App\Listeners\SendFeedbackAskDoctorToMarketing;
use App\Listeners\SendFeedbackAskDoctorToPatient;
use App\Listeners\SendTelegramAfterAppointment;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{

    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        AskDoctorSubmit::class => [
            SendFeedbackAskDoctorToPatient::class,
            SendFeedbackAskDoctorToMarketing::class
        ],
        AppointmentCreated::class => [
            SendTelegramAfterAppointment::class,
        ],
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

    }
}
