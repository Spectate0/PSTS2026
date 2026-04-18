@@ -0,0 +1,57 @@
<?php

namespaceApp\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::paginate(10);
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:subjects,code',
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);

        Subject::create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran baru berhasil ditambahkan!');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'code' => 'required|unique:subjects,code,' . $subject->id,
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);

        $subject->update($request->all());
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil diupdate!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}