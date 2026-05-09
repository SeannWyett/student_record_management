<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'name' => 'Student One',
                'student_id' => '20230001',
                'courses_id' => 1, // Assuming course with ID 1 exists
                'year_level' => 1, // Assuming year level 1 for the first student   
            ],
            [
                'name' => 'Student Two',
                'student_id' => '20230002',
                'courses_id' => 1, // Assuming course with ID 1 exists
                'year_level' => 2, // Assuming year level 1 for the second student
            ],
            [
                'name' => 'Student Three',
                'student_id' => '20230003',
                'courses_id' => 1, // Assuming course with ID 1 exists
                'year_level' => 3, // Assuming year level 2 for the third student
            ],
             [
                'name' => 'Student Four',
                'student_id' => '20230004',
                'courses_id' => 1, // Assuming course with ID 2 exists
                'year_level' => 4, // Assuming year level 2 for the fourth student
            ],
             [
                'name' => 'Student Five',
                'student_id' => '20230005',
                'courses_id' => 2, // Assuming course with ID 2 exists
                'year_level' => 1, // Assuming year level 1 for the fifth student
            ],
            [
                'name' => 'Student Six',
                'student_id' => '20230006',
                'courses_id' => 2, // Assuming course with ID 2 exists
                'year_level' => 2, // Assuming year level 2 for the sixth student
            ],
            [
                'name' => 'Student Seven',
                'student_id' => '20230007',
                'courses_id' => 2, // Assuming course with ID 2 exists
                'year_level' => 3, // Assuming year level 3 for the seventh student
            ],
            [
                'name' => 'Student Eight',
                'student_id' => '20230008',
                'courses_id' => 2, // Assuming course with ID 2 exists
                'year_level' => 4, // Assuming year level 4 for the eighth student
            ],
            [
                'name' => 'Student Nine',
                'student_id' => '20230009',
                'courses_id' => 3, // Assuming course with ID 3 exists
                'year_level' => 1, // Assuming year level 1 for the ninth student
            ],
             [
                'name' => 'Student Ten',
                'student_id' => '20230010',
                'courses_id' => 3, // Assuming course with ID 3 exists
                'year_level' => 2, // Assuming year level 2 for the tenth student
            ],
            [
                'name' => 'Student Eleven',
                'student_id' => '20230011',
                'courses_id' => 3, // Assuming course with ID 3 exists
                'year_level' => 3, // Assuming year level 3 for the eleventh student
            ],
            [
                'name' => 'Student Twelve',
                'student_id' => '20230012',
                'courses_id' => 3, // Assuming course with ID 3 exists
                'year_level' => 4, // Assuming year level 4 for the twelfth student
            ]
        ];

        foreach ($students as $student) {
            Student::create([
                'name' => $student['name'],
                'student_id' => $student['student_id'],
                'courses_id' => $student['courses_id'],
                'year_level' => $student['year_level'] ?? null,
            ]);
        }
    }
}
