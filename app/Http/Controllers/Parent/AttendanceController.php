<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');
        $student = $selectedId ? Student::where('id', $selectedId)->where('parent_id', $user->id)->first() : Student::where('parent_id', $user->id)->first();

        $attendances = collect();
        $stats = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'percentage' => 0];

        if ($student) {
            $attendances = Attendance::where('student_id', $student->id)
                ->with(['schedule', 'tutor.user'])
                ->latest('date')
                ->paginate(15);

            $hadir = Attendance::where('student_id', $student->id)->where('status', 'hadir')->count();
            $izin = Attendance::where('student_id', $student->id)->where('status', 'izin')->count();
            $sakit = Attendance::where('student_id', $student->id)->where('status', 'sakit')->count();
            $alpa = Attendance::where('student_id', $student->id)->where('status', 'alpa')->count();
            $total = $hadir + $izin + $sakit + $alpa;

            $stats = [
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'percentage' => $total > 0 ? round(($hadir / $total) * 100, 1) : 100,
            ];
        }

        return view('parent.attendances.index', compact('attendances', 'student', 'stats'));
    }
}
