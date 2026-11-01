<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutorProfile;
        $schedules = Schedule::where('tutor_id', $tutor->id)
            ->where('is_published', true)
            ->with(['program', 'bimbaClass.students'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('tutor.schedules.index', compact('schedules'));
    }
}
