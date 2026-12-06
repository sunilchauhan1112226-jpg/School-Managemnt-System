<?php

namespace App\Mail;

use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Student $student,
        public string $token,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Your EWPES Student Portal Password',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student-password-reset',
            with: [
                'student'  => $this->student,
                'resetUrl' => route('student.password.reset', [
                    'token' => $this->token,
                    'email' => $this->student->email,
                ]),
            ],
        );
    }
}