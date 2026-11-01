<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Invoice;
use App\Models\LearningProgress;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get the active child for this parent session
     */
    protected function getActiveStudent()
    {
        $user = auth()->user();
        $selectedId = session('selected_student_id');

        if ($selectedId) {
            $student = Student::where('id', $selectedId)->where('parent_id', $user->id)->first();
            if ($student) {
                return $student;
            }
        }

        $firstStudent = Student::where('parent_id', $user->id)->first();
        if ($firstStudent) {
            session(['selected_student_id' => $firstStudent->id]);
        }

        return $firstStudent;
    }

    public function index()
    {
        $user = auth()->user();
        $allChildren = Student::where('parent_id', $user->id)->with('program')->get();
        $activeStudent = $this->getActiveStudent();

        $stats = [
            'attendance_rate' => 0,
            'avg_score' => 0,
            'completed_milestones' => 0,
            'total_milestones' => 0,
        ];

        $todaySchedules = collect();
        $recentGrades = collect();
        $recentAttendances = collect();
        $unpaidInvoices = collect();

        if ($activeStudent) {
            // Attendance stats
            $totalAtt = Attendance::where('student_id', $activeStudent->id)->count();
            $presentAtt = Attendance::where('student_id', $activeStudent->id)->where('status', 'hadir')->count();
            $stats['attendance_rate'] = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) : 100;

            // Grade stats
            $avg = Grade::where('student_id', $activeStudent->id)->avg('score');
            $stats['avg_score'] = $avg ? round($avg, 1) : 0;

            // Milestones
            $stats['completed_milestones'] = LearningProgress::where('student_id', $activeStudent->id)->where('status', 'tercapai')->count();
            $stats['total_milestones'] = LearningProgress::where('student_id', $activeStudent->id)->count();

            // Schedules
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

            $todaySchedules = Schedule::where('program_id', $activeStudent->program_id)
                ->where('day_of_week', $todayIndoDay)
                ->where('is_published', true)
                ->with(['tutor.user', 'bimbaClass'])
                ->get();

            $recentGrades = Grade::where('student_id', $activeStudent->id)->latest('assessment_date')->take(5)->get();
            $recentAttendances = Attendance::where('student_id', $activeStudent->id)->latest('date')->take(5)->get();
        }

        // Unpaid invoices for this parent
        $unpaidInvoices = Invoice::where('user_id', $user->id)->whereIn('status', ['unpaid', 'pending'])->get();

        return view('parent.dashboard', compact(
            'allChildren',
            'activeStudent',
            'stats',
            'todaySchedules',
            'recentGrades',
            'recentAttendances',
            'unpaidInvoices'
        ));
    }
}
