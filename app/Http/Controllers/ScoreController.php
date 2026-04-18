@@ -0,0 +1,61 @@
<?php

namespaceApp\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index()
    {
        $scores = Score::with(['student', 'subject', 'teacher'])->paginate(10);
        return view('scores.index', compact('scores'));
    }

    public function create()
    {
        return view('scores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'score' => 'required|integer|min:0|max:100',
            'grade' => 'required|in:A,B,C,D,E',
            'description' => 'nullable|string'
        ]);

        Score::create($request->all());
        return redirect()->route('scores.index')->with('success', 'Nilai baru berhasil ditambahkan!');
    }

    public function edit(Score $score)
    {
        return view('scores.edit', compact('score'));
    }

    public function update(Request $request, Score $score)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'score' => 'required|integer|min:0|max:100',
            'grade' => 'required|in:A,B,C,D,E',
            'description' => 'nullable|string'
        ]);

        $score->update($request->all());
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil diupdate!');
    }

    public function destroy(Score $score)
    {
        $score->delete();
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil dihapus!');
    }
}