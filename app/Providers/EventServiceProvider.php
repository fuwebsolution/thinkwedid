<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use App\Listeners\SendWelcomeEmail;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Login::class => [
            SendWelcomeEmail::class,
        ],
    ];

    public function boot(): void
    {
        Event::listen(Login::class, function ($event) {
            Mail::to($event->user->email)->send(new WelcomeMail($event->user));
        });
    }
}
