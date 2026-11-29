<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Student;

class ScheduleController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $schedules = collect();
        if ($student) {
            $schedules = Schedule::where('program_id', $student->program_id)
                ->where('is_published', true)
                ->where(function ($query) use ($student) {
                    $query->whereNull('class_id');
                    if ($student->class_id) {
                        $query->orWhere('class_id', $student->class_id);
                    }
                })
                ->with(['tutor.user', 'bimbaClass'])
                ->chronological()
                ->get();
        }

        return view('parent.schedules.index', compact('schedules', 'student'));
    }
}
