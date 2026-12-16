<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OnboardingLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $url;

    public function __construct(JobApplication $application, string $url)
    {
        $this->application = $application;
        $this->url = $url;
    }

    public function build()
    {
        return $this->subject('Welcome to HAUS NUO-Pay - Onboarding')
            ->view('emails.onboarding-link');
    }
}