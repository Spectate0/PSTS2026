@@ -0,0 +1,63 @@
<?php
namespaceDatabase\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $students = [
            [
                'nis' => '12345678', 
                'name' => 'Ahmad Rizki',
                'gender' => 'L',
                'birth_date' => '2006-05-15',
                'address' => 'Jl. Merdeka No. 10, Jakarta',
                'grade_id' => 1,
                'photo' => null
            ],
            [
                'nis' => '12345679', 
                'name' => 'Siti Nurhaliza',
                'gender' => 'P',
                'birth_date' => '2006-07-22',
                'address' => 'Jl. Sudirman No. 25, Bandung',
                'grade_id' => 1,
                'photo' => null
            ],
            [
                'nis' => '12345680', 
                'name' => 'Budi Santoso',
                'gender' => 'L',
                'birth_date' => '2006-03-10',
                'address' => 'Jl. Gatot Subroto No. 15, Surabaya',
                'grade_id' => 2,
                'photo' => null
            ],
            [
                'nis' => '12345681', 
                'name' => 'Dewi Sartika',
                'gender' => 'P',
                'birth_date' => '2006-11-30',
                'address' => 'Jl. Thamrin No. 8, Medan',
                'grade_id' => 2,
                'photo' => null
            ],
            [
                'nis' => '12345682', 
                'name' => 'Rizky Pratama',
                'gender' => 'L',
                'birth_date' => '2006-01-25',
                'address' => 'Jl. Ahmad Yani No. 12, Makassar',
                'grade_id' => 3,
                'photo' => null
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}