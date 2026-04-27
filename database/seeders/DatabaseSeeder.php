<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Courses
        $webDev   = Course::create(['name' => 'Web Development',              'code' => 'CS-301', 'instructor' => 'Sir Ahmed',  'credits' => 3]);
        $database = Course::create(['name' => 'Database Systems',             'code' => 'CS-302', 'instructor' => 'Mam Sadia',  'credits' => 3]);
        $oop      = Course::create(['name' => 'Object Oriented Programming',  'code' => 'CS-201', 'instructor' => 'Sir Kamran', 'credits' => 3]);
        $ai       = Course::create(['name' => 'Artificial Intelligence',      'code' => 'CS-401', 'instructor' => 'Sir Bilal',  'credits' => 3]);

        // Students
        $ali    = Student::create(['name' => 'Ali Hassan',   'roll_number' => 'CS-101', 'email' => 'ali@uni.edu',    'grade' => 'A']);
        $sara   = Student::create(['name' => 'Sara Khan',    'roll_number' => 'CS-102', 'email' => 'sara@uni.edu',   'grade' => 'B+']);
        $usman  = Student::create(['name' => 'Usman Raza',   'roll_number' => 'CS-103', 'email' => 'usman@uni.edu',  'grade' => 'A+']);
        $fatima = Student::create(['name' => 'Fatima Malik', 'roll_number' => 'CS-104', 'email' => 'fatima@uni.edu', 'grade' => 'B']);

        // Enrollments — pivot table mein data jaega
        $ali->courses()->attach([$webDev->id, $database->id, $oop->id]);
        $sara->courses()->attach([$webDev->id, $ai->id]);
        $usman->courses()->attach([$database->id, $oop->id, $ai->id]);
        $fatima->courses()->attach([$webDev->id, $database->id, $ai->id]);
    }
}
