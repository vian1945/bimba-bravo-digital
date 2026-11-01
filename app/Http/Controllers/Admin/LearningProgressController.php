<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningProgress;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Http\Request;

class LearningProgressController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningProgress::with(['student.program', 'tutor.user']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $progressList = $query->latest()->paginate(15)->withQueryString();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();

        return view('admin.progress.index', compact('progressList', 'students'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.progress.create', compact('students', 'tutors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tutor_id' => 'required|exists:tutors,id',
            'milestone_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'percentage' => 'required|integer|min:0|max:100',
            'status' => 'required|in:belum,proses,tercapai',
            'notes' => 'nullable|string',
        ]);

        LearningProgress::create($validated);

        return redirect()->route('admin.progress.index')->with('success', 'Milestone capaian progres belajar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $progress = LearningProgress::findOrFail($id);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.progress.edit', compact('progress', 'students', 'tutors'));
    }

    public function update(Request $request, $id)
    {
        $progress = LearningProgress::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tutor_id' => 'required|exists:tutors,id',
            'milestone_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'percentage' => 'required|integer|min:0|max:100',
            'status' => 'required|in:belum,proses,tercapai',
            'notes' => 'nullable|string',
        ]);

        $progress->update($validated);

        return redirect()->route('admin.progress.index')->with('success', 'Progres belajar siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $progress = LearningProgress::findOrFail($id);
        $progress->delete();

        return redirect()->route('admin.progress.index')->with('success', 'Data capaian progres berhasil dihapus.');
    }
}
