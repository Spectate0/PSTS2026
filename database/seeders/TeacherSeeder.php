@@ -0,0 +1,58 @@
<?php
namespaceDatabase\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        $teachers = [
            [
                'nip' => '196001011',
                'name' => 'Dr. Budi Santoso, M.T.',
                'gender' => 'L',
                'birth_date' => '1960-01-01',
                'address' => 'Jl. Diponegoro No. 45, Jakarta',
                'photo' => null
            ],
            [
                'nip' => '196502152',
                'name' => 'Dr. Siti Aisyah, M.Pd.',
                'gender' => 'P',
                'birth_date' => '1965-02-15',
                'address' => 'Jl. Sudirman No. 78, Bandung',
                'photo' => null
            ],
            [
                'nip' => '197103203',
                'name' => 'Ir. Ahmad Yani, M.T.',
                'gender' => 'L',
                'birth_date' => '1971-03-20',
                'address' => 'Jl. Gatot Subroto No. 33, Surabaya',
                'photo' => null
            ],
            [
                'nip' => '197508104',
                'name' => 'Dra. Fatimah, M.Pd.',
                'gender' => 'P',
                'birth_date' => '1975-08-10',
                'address' => 'Jl. Thamrin No. 22, Medan',
                'photo' => null
            ],
            [
                'nip' => '198012055',
                'name' => 'Dr. H. Yusuf, M.Si.',
                'gender' => 'L',
                'birth_date' => '1980-12-05',
                'address' => 'Jl. Ahmad Yani No. 67, Makassar',
                'photo' => null
            ],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}