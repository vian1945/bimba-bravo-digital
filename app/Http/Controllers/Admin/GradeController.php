<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with(['student.program', 'tutor.user', 'bimbaClass']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('assessment_type')) {
            $query->where('assessment_type', $request->assessment_type);
        }

        if ($request->filled('subject')) {
            $query->where('subject', 'like', "%{$request->subject}%");
        }

        $grades = $query->latest('assessment_date')->paginate(15)->withQueryString();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.grades.index', compact('grades', 'students', 'tutors'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.grades.create', compact('students', 'tutors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tutor_id' => 'required|exists:tutors,id',
            'assessment_type' => 'required|in:harian,tugas,kuis,evaluasi_bulanan,uts,uas',
            'subject' => 'required|string|max:100',
            'assessment_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100',
            'max_score' => 'required|numeric|min:1|max:100',
            'assessment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $validated['class_id'] = $student->class_id;

        Grade::create($validated);

        return redirect()->route('admin.grades.index')->with('success', 'Nilai evaluasi siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $grade = Grade::findOrFail($id);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.grades.edit', compact('grade', 'students', 'tutors'));
    }

    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tutor_id' => 'required|exists:tutors,id',
            'assessment_type' => 'required|in:harian,tugas,kuis,evaluasi_bulanan,uts,uas',
            'subject' => 'required|string|max:100',
            'assessment_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100',
            'max_score' => 'required|numeric|min:1|max:100',
            'assessment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $grade->update($validated);

        return redirect()->route('admin.grades.index')->with('success', 'Nilai evaluasi siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $grade = Grade::findOrFail($id);
        $grade->delete();

        return redirect()->route('admin.grades.index')->with('success', 'Data nilai berhasil dihapus.');
    }
}
