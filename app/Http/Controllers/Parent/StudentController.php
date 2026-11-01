<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Switch currently active child
     */
    public function switchChild($id)
    {
        $user = auth()->user();
        $student = Student::where('id', $id)->where('parent_id', $user->id)->firstOrFail();

        session(['selected_student_id' => $student->id]);

        return back()->with('success', "Profil anak berhasil dialihkan ke: {$student->full_name}.");
    }

    /**
     * List all children of this parent
     */
    public function index()
    {
        $user = auth()->user();
        $students = Student::where('parent_id', $user->id)->with(['program', 'bimbaClass.tutor.user'])->get();

        return view('parent.students.index', compact('students'));
    }

    /**
     * Detail profile of child
     */
    public function show($id)
    {
        $user = auth()->user();
        $student = Student::where('id', $id)->where('parent_id', $user->id)->with(['program', 'bimbaClass.tutor.user'])->firstOrFail();

        return view('parent.students.show', compact('student'));
    }
}
