<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        // Gumawa ng 50 students
        $students = [];
        $names = ['Juan', 'Maria', 'Jose', 'Ana', 'Pedro', 'Rosa', 'Carlos', 'Luz', 'Ramon', 'Elena'];
        $lastnames = ['Santos', 'Reyes', 'Cruz', 'Garcia', 'Torres', 'Flores', 'Lopez', 'Ramos', 'Gomez', 'Diaz'];

        for ($i = 1; $i <= 50; $i++) {
            $name = $names[array_rand($names)] . ' ' . $lastnames[array_rand($lastnames)];
            $student = Student::create([
                'name' => $name . ' ' . $i,
                'email' => 'student' . $i . '@school.com',
            ]);
            $students[] = $student->id;
        }

        // Gumawa ng 10 subjects
        $subjectNames = ['Math', 'Science', 'English', 'Filipino', 'History', 'PE', 'Arts', 'Music', 'Computer', 'Values'];
        $subjects = [];
        foreach ($subjectNames as $name) {
            $subject = Subject::create(['subject_name' => $name]);
            $subjects[] = $subject->id;
        }

        // Fixed valid dates lang
        $dates = [
            '2026-01-05', '2026-01-12', '2026-01-19', '2026-01-26',
            '2026-02-02', '2026-02-09', '2026-02-16', '2026-02-23',
            '2026-03-02', '2026-03-09', '2026-03-16', '2026-03-23',
            '2026-04-06', '2026-04-13', '2026-04-20', '2026-04-27',
        ];

        $statuses = ['Present', 'Absent'];

        for ($i = 0; $i < 1200; $i++) {
            Attendance::create([
                'student_id' => $students[array_rand($students)],
                'subject_id' => $subjects[array_rand($subjects)],
                'attendance_date' => $dates[array_rand($dates)],
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}