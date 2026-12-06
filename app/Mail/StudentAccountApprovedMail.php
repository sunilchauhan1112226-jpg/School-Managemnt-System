<?php

namespace App\Mail;

use App\Models\Student;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Intentionally NOT ShouldQueue: queueing would store the plain-text
// password in your jobs table.
class StudentAccountApprovedMail extends Mailable
{
    public function __construct(
        public Student $student,
        public string $plainPassword,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your student account has been approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student-approved',
        );
    }
}
