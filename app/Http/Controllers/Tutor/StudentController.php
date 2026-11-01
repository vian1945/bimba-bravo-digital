<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutorProfile;

        $students = Student::where('status', 'active')
            ->where(function ($q) use ($tutor) {
                $q->whereIn('class_id', $tutor->classes->pluck('id'))
                    ->orWhereHas('program.schedules', function ($sq) use ($tutor) {
                        $sq->where('tutor_id', $tutor->id);
                    });
            })
            ->with(['program', 'bimbaClass', 'parent'])
            ->orderBy('full_name')
            ->paginate(15);

        return view('tutor.students.index', compact('students'));
    }

    public function show($id)
    {
        $tutor = auth()->user()->tutorProfile;

        $student = Student::where('id', $id)
            ->where('status', 'active')
            ->where(function ($q) use ($tutor) {
                $q->whereIn('class_id', $tutor->classes->pluck('id'))
                    ->orWhereHas('program.schedules', function ($sq) use ($tutor) {
                        $sq->where('tutor_id', $tutor->id);
                    });
            })
            ->with([
                'program',
                'bimbaClass',
                'attendances' => function ($q) use ($tutor) {
                    $q->where('tutor_id', $tutor->id)->latest('date');
                },
                'grades' => function ($q) use ($tutor) {
                    $q->where('tutor_id', $tutor->id)->latest('assessment_date');
                },
                'progressRecords' => function ($q) use ($tutor) {
                    $q->where('tutor_id', $tutor->id);
                },
            ])
            ->firstOrFail();

        return view('tutor.students.show', compact('student'));
    }
}
