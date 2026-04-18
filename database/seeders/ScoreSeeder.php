@@ -0,0 +1,58 @@
<?php
namespaceDatabase\Seeders;

use App\Models\Score;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    public function run()
    {
        $scores = [
            [
                'student_id' => 1,
                'subject_id' => 1,
                'teacher_id' => 1,
                'score' => 85.50,
                'grade' => 'A',
                'description' => 'Sangat Baik'
            ],
            [
                'student_id' => 1,
                'subject_id' => 2,
                'teacher_id' => 2,
                'score' => 78.00,
                'grade' => 'B',
                'description' => 'Baik'
            ],
            [
                'student_id' => 2,
                'subject_id' => 1,
                'teacher_id' => 1,
                'score' => 92.25,
                'grade' => 'A',
                'description' => 'Sangat Baik'
            ],
            [
                'student_id' => 2,
                'subject_id' => 3,
                'teacher_id' => 3,
                'score' => 88.75,
                'grade' => 'A',
                'description' => 'Sangat Baik'
            ],
            [
                'student_id' => 3,
                'subject_id' => 4,
                'teacher_id' => 4,
                'score' => 76.50,
                'grade' => 'B',
                'description' => 'Baik'
            ],
        ];

        foreach ($scores as $score) {
            Score::create($score);
        }
    }
}