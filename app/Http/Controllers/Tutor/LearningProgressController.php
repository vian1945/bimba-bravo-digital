<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\LearningProgress;
use App\Models\Student;
use Illuminate\Http\Request;

class LearningProgressController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutorProfile;
        $progressList = LearningProgress::where('tutor_id', $tutor->id)
            ->with('student.program')
            ->latest()
            ->paginate(15);

        return view('tutor.progress.index', compact('progressList'));
    }

    public function create()
    {
        $tutor = auth()->user()->tutorProfile;

        $students = Student::where('status', 'active')
            ->where(function ($q) use ($tutor) {
                $q->whereIn('class_id', $tutor->classes->pluck('id'))
                    ->orWhereHas('program.schedules', function ($sq) use ($tutor) {
                        $sq->where('tutor_id', $tutor->id);
                    });
            })->orderBy('full_name')->get();

        return view('tutor.progress.create', compact('students'));
    }

    public function store(Request $request)
    {
        $tutor = auth()->user()->tutorProfile;

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'milestone_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'percentage' => 'required|integer|min:0|max:100',
            'status' => 'required|in:belum,proses,tercapai',
            'notes' => 'nullable|string',
        ]);

        $validated['tutor_id'] = $tutor->id;

        LearningProgress::create($validated);

        return redirect()->route('tutor.progress.index')
            ->with('success', 'Milestone progres belajar anak berhasil dicatat.');
    }

    public function edit($id)
    {
        $tutor = auth()->user()->tutorProfile;
        $progress = LearningProgress::where('id', $id)->where('tutor_id', $tutor->id)->firstOrFail();

        return view('tutor.progress.edit', compact('progress'));
    }

    public function update(Request $request, $id)
    {
        $tutor = auth()->user()->tutorProfile;
        $progress = LearningProgress::where('id', $id)->where('tutor_id', $tutor->id)->firstOrFail();

        $validated = $request->validate([
            'milestone_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'percentage' => 'required|integer|min:0|max:100',
            'status' => 'required|in:belum,proses,tercapai',
            'notes' => 'nullable|string',
        ]);

        $progress->update($validated);

        return redirect()->route('tutor.progress.index')
            ->with('success', 'Progres belajar siswa berhasil diperbarui.');
    }
}
