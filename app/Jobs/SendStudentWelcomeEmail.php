<?php

namespace App\Jobs;

use App\Mail\StudentWelcomeMail;
use App\Models\Student;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendStudentWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $studentId
    ) {
    }

    public function handle(): void
    {
        $student = Student::find($this->studentId);

        if (! $student || ! $student->email) {
            return;
        }

        Mail::to($student->email)->send(new StudentWelcomeMail($student));
    }
}
