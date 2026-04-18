@@ -0,0 +1,23 @@
<?php
namespaceDatabase\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run()
    {
        $subjects = [
            ['name' => 'Matematika', 'code' => 'MTK', 'credits' => 4, 'description' => 'Pelajaran Matematika Wajib'],
            ['name' => 'Fisika', 'code' => 'FIS', 'credits' => 4, 'description' => 'Pelajaran Fisika'],
            ['name' => 'Kimia', 'code' => 'KIM', 'credits' => 4, 'description' => 'Pelajaran Kimia'],
            ['name' => 'Biologi', 'code' => 'BIO', 'credits' => 4, 'description' => 'Pelajaran Biologi'],
            ['name' => 'Ekonomi', 'code' => 'EKO', 'credits' => 3, 'description' => 'Pelajaran Ekonomi'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}