<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutorProfile;
        $grades = Grade::where('tutor_id', $tutor->id)
            ->with(['student.program', 'bimbaClass'])
            ->latest('assessment_date')
            ->paginate(15);

        return view('tutor.grades.index', compact('grades'));
    }

    public function create()
    {
        $tutor = auth()->user()->tutorProfile;

        // Get students assigned to this tutor
        $students = Student::where('status', 'active')
            ->where(function ($q) use ($tutor) {
                $q->whereIn('class_id', $tutor->classes->pluck('id'))
                    ->orWhereHas('program.schedules', function ($sq) use ($tutor) {
                        $sq->where('tutor_id', $tutor->id);
                    });
            })->orderBy('full_name')->get();

        return view('tutor.grades.create', compact('students'));
    }

    public function store(Request $request)
    {
        $tutor = auth()->user()->tutorProfile;

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'assessment_type' => 'required|in:harian,tugas,kuis,evaluasi_bulanan,uts,uas',
            'subject' => 'required|string|max:100',
            'assessment_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100',
            'max_score' => 'required|numeric|min:1|max:100',
            'assessment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $validated['tutor_id'] = $tutor->id;
        $validated['class_id'] = $student->class_id;

        Grade::create($validated);

        return redirect()->route('tutor.grades.index')
            ->with('success', 'Nilai evaluasi siswa berhasil disimpan.');
    }

    public function edit($id)
    {
        $tutor = auth()->user()->tutorProfile;
        $grade = Grade::where('id', $id)->where('tutor_id', $tutor->id)->firstOrFail();

        $students = Student::where('status', 'active')
            ->where(function ($q) use ($tutor) {
                $q->whereIn('class_id', $tutor->classes->pluck('id'))
                    ->orWhereHas('program.schedules', function ($sq) use ($tutor) {
                        $sq->where('tutor_id', $tutor->id);
                    });
            })->orderBy('full_name')->get();

        return view('tutor.grades.edit', compact('grade', 'students'));
    }

    public function update(Request $request, $id)
    {
        $tutor = auth()->user()->tutorProfile;
        $grade = Grade::where('id', $id)->where('tutor_id', $tutor->id)->firstOrFail();

        $validated = $request->validate([
            'assessment_type' => 'required|in:harian,tugas,kuis,evaluasi_bulanan,uts,uas',
            'subject' => 'required|string|max:100',
            'assessment_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100',
            'max_score' => 'required|numeric|min:1|max:100',
            'assessment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $grade->update($validated);

        return redirect()->route('tutor.grades.index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }
}
