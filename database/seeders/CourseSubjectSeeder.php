<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Subjects;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bsit = Course::where('name', 'Information Technology')->first();
        $bscs = Course::where('name', 'Computer Science')->first();
        $bsis = Course::where('name', 'Information System')->first();

        $subject1 = Subjects::where('code', 'CS101')->first();
        $subject2 = Subjects::where('code', 'CS102')->first();
        $subject3 = Subjects::where('code', 'CS103')->first();
        $subject4 = Subjects::where('code', 'CS104')->first();
        $subject5 = Subjects::where('code', 'CS105')->first();
        $subject6 = Subjects::where('code', 'CS106')->first();
        $subject7 = Subjects::where('code', 'CS107')->first();
        $subject8 = Subjects::where('code', 'CS108')->first();
        $subject9 = Subjects::where('code', 'CS109')->first();
        $subject10 = Subjects::where('code', 'CS110')->first();
        $subject11 = Subjects::where('code', 'GE101')->first();
        $subject12 = Subjects::where('code', 'GE102')->first();
        $subject13 = Subjects::where('code', 'GE103')->first();
        $subject14 = Subjects::where('code', 'GE104')->first();
        $subject15 = Subjects::where('code', 'GE105')->first();

        $bsit->subjects()->attach([
            $subject2->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject3->id => ['semester' => '2nd Semester', 'year_level' => 1],
            $subject4->id => ['semester' => '1st Semester', 'year_level' => 2],
            $subject5->id => ['semester' => '2nd Semester', 'year_level' => 2],
            $subject8->id => ['semester' => '1st Semester', 'year_level' => 3],
            $subject9->id => ['semester' => '2nd Semester', 'year_level' => 3],
            $subject10->id => ['semester' => '1st Semester', 'year_level' => 4],
            $subject11->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject12->id => ['semester' => '1st Semester', 'year_level' => 2],
            $subject13->id => ['semester' => '2nd Semester', 'year_level' => 2],
            $subject14->id => ['semester' => '1st Semester', 'year_level' => 3],
            $subject15->id => ['semester' => '2nd Semester', 'year_level' => 4],
        ]);

        $bscs->subjects()->attach([
            $subject1->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject2->id => ['semester' => '2nd Semester', 'year_level' => 2],
            $subject3->id => ['semester' => '1st Semester', 'year_level' => 3],
            $subject6->id => ['semester' => '2nd Semester', 'year_level' => 3],
            $subject7->id => ['semester' => '1st Semester', 'year_level' => 4],
            $subject10->id => ['semester' => '2nd Semester', 'year_level' => 4],
            $subject11->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject12->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject13->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject14->id => ['semester' => '2nd Semester', 'year_level' => 2],
            $subject15->id => ['semester' => '2nd Semester', 'year_level' => 2],
        ]);

        $bsis->subjects()->attach([
            $subject2->id => ['semester' => '1st Semester', 'year_level' => 1],
            $subject3->id => ['semester' => '1st Semester', 'year_level' => 2],
            $subject4->id => ['semester' => '1st Semester', 'year_level' => 3],
            $subject10->id => ['semester' => '1st Semester', 'year_level' => 4],
            $subject11->id => ['semester' => '2nd Semester', 'year_level' => 1],
            $subject12->id => ['semester' => '2nd Semester', 'year_level' => 2],
            $subject13->id => ['semester' => '2nd Semester', 'year_level' => 3],
            $subject14->id => ['semester' => '2nd Semester', 'year_level' => 4],
            $subject15->id => ['semester' => '2nd Semester', 'year_level' => 1],
        ]);
    }
}
