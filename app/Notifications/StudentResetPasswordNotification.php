<?php

namespace App\Notifications;

use App\Mail\StudentPasswordResetMail;
use Illuminate\Auth\Notifications\ResetPassword;

class StudentResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable)
    {
        return (new StudentPasswordResetMail($notifiable, $this->token))
            ->to($notifiable->email);
    }
}