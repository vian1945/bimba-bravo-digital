<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\LearningProgress;
use App\Models\Student;

class LearningProgressController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $progressList = collect();
        $grouped = [];

        if ($student) {
            $progressList = LearningProgress::where('student_id', $student->id)->get();
            $grouped = $progressList->groupBy('category');
        }

        return view('parent.progress.index', compact('progressList', 'student', 'grouped'));
    }
}
