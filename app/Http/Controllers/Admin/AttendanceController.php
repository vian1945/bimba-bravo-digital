<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Tutor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['student.program', 'tutor.user', 'schedule']);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tutor_id')) {
            $query->where('tutor_id', $request->tutor_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        $attendances = $query->latest('date')->paginate(20)->withQueryString();
        $tutors = Tutor::where('is_active', true)->with('user')->get();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();

        // Summary stats
        $stats = [
            'total' => Attendance::count(),
            'hadir' => Attendance::where('status', 'hadir')->count(),
            'izin' => Attendance::where('status', 'izin')->count(),
            'sakit' => Attendance::where('status', 'sakit')->count(),
            'alpa' => Attendance::where('status', 'alpa')->count(),
        ];

        return view('admin.attendances.index', compact('attendances', 'tutors', 'students', 'stats'));
    }

    public function correct(Request $request, string $id)
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpa',
            'correction_reason' => 'required|string|max:500',
        ], [
            'correction_reason.required' => 'Wajib menyertakan alasan koreksi absensi untuk pencatatan riwayat audit.',
        ]);

        $oldStatus = $attendance->status;
        $attendance->update([
            'status' => $validated['status'],
            'correction_note' => "Dikoreksi dari '{$oldStatus}' menjadi '{$validated['status']}' oleh Admin (".$request->user()->name.') pada '.Carbon::now()->format('d/m/Y H:i').'. Alasan: '.$validated['correction_reason'],
        ]);

        return back()->with('success', 'Catatan absensi berhasil dikoreksi dengan audit log.');
    }

    public function unrecorded()
    {
        // Monitor schedules that occurred in the last 7 days without any attendance logged
        $schedules = Schedule::where('is_published', true)->with(['tutor.user', 'program', 'bimbaClass'])->get();

        return view('admin.attendances.unrecorded', compact('schedules'));
    }
}
