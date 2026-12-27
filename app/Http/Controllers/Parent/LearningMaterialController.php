<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Models\Student;

class LearningMaterialController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $materials = collect();
        if ($student) {
            $materials = LearningMaterial::where('program_id', $student->program_id)
                ->where('is_published', true)
                ->where(function ($query) use ($student) {
                    $query->whereNull('class_id')->orWhere('class_id', $student->class_id);
                })
                ->with(['tutor.user', 'program'])
                ->latest()
                ->paginate(12);
        }

        return view('parent.materials.index', compact('materials', 'student'));
    }
}
