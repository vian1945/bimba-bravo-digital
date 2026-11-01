<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutorProfile;
        $attendances = Attendance::where('tutor_id', $tutor->id)
            ->with(['student.program', 'schedule'])
            ->latest('date')
            ->paginate(20);

        return view('tutor.attendances.index', compact('attendances'));
    }

    public function create(Request $request)
    {
        $tutor = auth()->user()->tutorProfile;
        $scheduleId = $request->query('schedule_id');
        $date = $request->query('date', Carbon::today()->toDateString());

        $schedule = null;
        $students = collect();

        if ($scheduleId) {
            $schedule = Schedule::where('id', $scheduleId)->where('tutor_id', $tutor->id)->with('bimbaClass.students')->firstOrFail();

            // Check if already submitted today
            $alreadyRecorded = Attendance::where('schedule_id', $schedule->id)->whereDate('date', $date)->exists();
            if ($alreadyRecorded) {
                return redirect()->route('tutor.attendances.index')
                    ->with('warning', 'Absensi untuk jadwal ini pada tanggal '.Carbon::parse($date)->format('d/m/Y').' sudah pernah diisi sebelumnya. Gunakan menu riwayat atau hubungi admin untuk koreksi.');
            }

            if ($schedule->bimbaClass) {
                $students = $schedule->bimbaClass->students()->where('status', 'active')->get();
            } else {
                $students = Student::where('program_id', $schedule->program_id)->where('status', 'active')->get();
            }
        }

        $mySchedules = Schedule::where('tutor_id', $tutor->id)->where('is_published', true)->get();

        return view('tutor.attendances.create', compact('mySchedules', 'schedule', 'students', 'date'));
    }

    public function store(Request $request)
    {
        $tutor = auth()->user()->tutorProfile;

        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'attendances.*.notes' => 'nullable|string|max:255',
        ]);

        $schedule = Schedule::where('id', $validated['schedule_id'])->where('tutor_id', $tutor->id)->firstOrFail();

        // Prevent duplicate attendance
        $existing = Attendance::where('schedule_id', $schedule->id)->whereDate('date', $validated['date'])->exists();
        if ($existing) {
            return back()->with('error', 'Pencegahan duplikasi: Absensi untuk jadwal ini pada tanggal tersebut sudah pernah dicatat.');
        }

        DB::transaction(function () use ($validated, $schedule, $tutor) {
            foreach ($validated['attendances'] as $item) {
                Attendance::create([
                    'schedule_id' => $schedule->id,
                    'student_id' => $item['student_id'],
                    'tutor_id' => $tutor->id,
                    'date' => $validated['date'],
                    'status' => $item['status'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }
        });

        return redirect()->route('tutor.attendances.index')
            ->with('success', 'Catatan absensi siswa berhasil disimpan.');
    }
}
