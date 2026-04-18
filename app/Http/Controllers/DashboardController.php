@@ -0,0 +1,39 @@
<?php

namespaceApp\Http\Controllers;

use App\Models\Grade;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $scores = Score::all();
        
        return view('dashboard', [
            'totalGrades' => Grade::count(),
            'totalStudents' => Student::count(),
            'totalSubjects' => Subject::count(),
            'totalTeachers' => Teacher::count(),
            'totalScores' => Score::count(),
            // Statistik Nilai
            'averageScore' => $scores->avg('score') ?? 0,
            'highestScore' => $scores->max('score') ?? 0,
            'lowestScore' => $scores->min('score') ?? 0,
            'gradeDistribution' => [
                'A' => $scores->where('grade', 'A')->count(),
                'B' => $scores->where('grade', 'B')->count(),
                'C' => $scores->where('grade', 'C')->count(),
                'D' => $scores->where('grade', 'D')->count(),
                'E' => $scores->where('grade', 'E')->count(),
            ],
            // Statistik Mata Pelajaran
            'totalSKS' => Subject::sum('credits') ?? 0,
            'recentSubjects' => Subject::latest()->take(3)->get(),
        ]);
    }
}