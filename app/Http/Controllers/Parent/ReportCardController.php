<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\ReportCard;
use App\Models\Student;

class ReportCardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $reportCards = collect();
        if ($student) {
            $reportCards = ReportCard::where('student_id', $student->id)
                ->where('status', 'published')
                ->latest('published_at')
                ->get();
        }

        return view('parent.report_cards.index', compact('reportCards', 'student'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $reportCard = ReportCard::with(['student.program', 'student.bimbaClass.tutor.user', 'student.parent'])
            ->whereHas('student', function ($q) use ($user) {
                $q->where('parent_id', $user->id);
            })
            ->where('status', 'published')
            ->findOrFail($id);

        $student = $reportCard->student;
        $grades = Grade::where('student_id', $student->id)->latest('assessment_date')->get();

        return view('parent.report_cards.show', compact('reportCard', 'student', 'grades'));
    }
}
