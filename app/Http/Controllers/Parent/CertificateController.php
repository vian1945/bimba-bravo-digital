<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Student;

class CertificateController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $certificates = collect();
        if ($student) {
            $certificates = Certificate::where('student_id', $student->id)
                ->where('is_published', true)
                ->latest('issue_date')
                ->get();
        }

        return view('parent.certificates.index', compact('certificates', 'student'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $certificate = Certificate::with(['student.program', 'student.bimbaClass.tutor.user'])
            ->whereHas('student', function ($q) use ($user) {
                $q->where('parent_id', $user->id);
            })
            ->where('is_published', true)
            ->findOrFail($id);

        return view('parent.certificates.show', compact('certificate'));
    }
}
