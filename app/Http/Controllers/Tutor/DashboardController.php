<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\LearningMaterial;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tutor = $user->tutorProfile;

        if (! $tutor) {
            abort(403, 'Profil tutor tidak ditemukan.');
        }

        $todayIndoDay = match (Carbon::now()->dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
            default => 'Senin',
        };

        // Today's teaching schedule
        $todaySchedules = Schedule::where('tutor_id', $tutor->id)
            ->where('day_of_week', $todayIndoDay)
            ->where('is_published', true)
            ->with(['program', 'bimbaClass.students'])
            ->orderBy('start_time')
            ->get();

        // All assigned classes
        $assignedClasses = $tutor->classes()->withCount('students')->get();

        // Students assigned to tutor
        $assignedStudentsCount = Student::where('status', 'active')
            ->where(function ($q) use ($tutor) {
                $q->whereIn('class_id', $tutor->classes->pluck('id'))
                    ->orWhereHas('program.schedules', function ($sq) use ($tutor) {
                        $sq->where('tutor_id', $tutor->id);
                    });
            })->count();

        // Check if today's schedules have recorded attendances
        $todayDate = Carbon::today()->toDateString();
        $scheduleAttendanceStatus = [];
        foreach ($todaySchedules as $sched) {
            $isRecorded = Attendance::where('schedule_id', $sched->id)->whereDate('date', $todayDate)->exists();
            $scheduleAttendanceStatus[$sched->id] = $isRecorded;
        }

        // Recent grades entered
        $recentGrades = Grade::where('tutor_id', $tutor->id)->with('student')->latest()->take(5)->get();

        // Total materials uploaded
        $totalMaterials = LearningMaterial::where('tutor_id', $tutor->id)->count();

        return view('tutor.dashboard', compact(
            'tutor',
            'todayIndoDay',
            'todaySchedules',
            'assignedClasses',
            'assignedStudentsCount',
            'scheduleAttendanceStatus',
            'recentGrades',
            'totalMaterials'
        ));
    }
}
