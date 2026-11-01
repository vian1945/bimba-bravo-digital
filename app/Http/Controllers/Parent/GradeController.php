<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;

class GradeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $grades = collect();
        $averageScore = 0;

        if ($student) {
            $grades = Grade::where('student_id', $student->id)
                ->with('tutor.user')
                ->latest('assessment_date')
                ->paginate(15);

            $averageScore = Grade::where('student_id', $student->id)->avg('score');
        }

        return view('parent.grades.index', compact('grades', 'student', 'averageScore'));
    }
}
