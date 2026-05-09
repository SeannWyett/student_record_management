<?php

namespace Database\Seeders;

use App\Models\Subjects;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            'CS101' => ['name' => 'Introduction to Computer Science', 'units' => 3],
            'CS102' => ['name' => 'Data Structures and Algorithms', 'units' => 3],
            'CS103' => ['name' => 'Database Systems', 'units' => 3],
            'CS104' => ['name' => 'Operating Systems', 'units' => 3],
            'CS105' => ['name' => 'Computer Networks', 'units' => 3],
            'CS106' => ['name' => 'Software Engineering', 'units' => 3],
            'CS107' => ['name' => 'Artificial Intelligence', 'units' => 3],
            'CS108' => ['name' => 'Web Development', 'units' => 3],
            'CS109' => ['name' => 'Mobile App Development', 'units' => 3],
            'CS110' => ['name' => 'Cybersecurity', 'units' => 3],   
            'GE101' => ['name' => 'Physical Education', 'units' => 2],
            'GE102' => ['name' => 'Ethics', 'units' => 2],
            'GE103' => ['name' => 'Communication Skills', 'units' => 2],
            'GE104' => ['name' => 'Critical Thinking', 'units' => 2],
            'GE105' => ['name' => 'Environmental Science', 'units' => 2],
        ];

        foreach ($subjects as $code => $details) {
            Subjects::create([
                'code' => $code,
                'name' => $details['name'],
                'units' => $details['units'],
            ]);
        }   
    }
}
