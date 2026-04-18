@@ -0,0 +1,63 @@
<?php

namespaceApp\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::withCount('students')->paginate(10);
        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        return view('grades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:grades,name',
            'description' => 'nullable|string|max:500'
        ]);

        Grade::create($request->all());
        return redirect()->route('grades.index')->with('success', 'Kelas baru berhasil ditambahkan!');
    }

    public function show(Grade $grade)
    {
        $grade->loadCount('students');
        $grade->load('students');
        return view('grades.show', compact('grade'));
    }

    // 👇 METHOD EDIT
    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    // 👇 METHOD UPDATE
    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'name' => 'required|unique:grades,name,' . $grade->id,
            'description' => 'nullable|string|max:500'
        ]);

        $grade->update($request->all());
        return redirect()->route('grades.index')->with('success', 'Kelas berhasil diupdate!');
    }

    // 👇 METHOD DELETE
    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Kelas berhasil dihapus!');
    }
}