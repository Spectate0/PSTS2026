@@ -0,0 +1,23 @@
<?php
namespaceDatabase\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run()
    {
        $grades = [
            ['name' => 'X IPA 1', 'slug' => 'x-ipa-1', 'description' => 'Kelas 10 IPA 1'],
            ['name' => 'X IPS 1', 'slug' => 'x-ips-1', 'description' => 'Kelas 10 IPS 1'],
            ['name' => 'XI IPA 1', 'slug' => 'xi-ipa-1', 'description' => 'Kelas 11 IPA 1'],
            ['name' => 'XI IPS 1', 'slug' => 'xi-ips-1', 'description' => 'Kelas 11 IPS 1'],
            ['name' => 'XII IPA 1', 'slug' => 'xii-ipa-1', 'description' => 'Kelas 12 IPA 1'],
        ];

        foreach ($grades as $grade) {
            Grade::create($grade);
        }
    }
}