<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\ReportCard;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function index()
    {
        $reportCards = ReportCard::with('student.program')->latest()->paginate(15);

        return view('admin.report_cards.index', compact('reportCards'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->with(['program', 'bimbaClass'])->get();

        return view('admin.report_cards.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_period' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'achievements' => 'nullable|string',
            'tutor_notes' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $student = Student::findOrFail($validated['student_id']);

        // Calculate attendance summary for the report card
        $hadir = Attendance::where('student_id', $student->id)->where('status', 'hadir')->count();
        $izin = Attendance::where('student_id', $student->id)->where('status', 'izin')->count();
        $sakit = Attendance::where('student_id', $student->id)->where('status', 'sakit')->count();
        $alpa = Attendance::where('student_id', $student->id)->where('status', 'alpa')->count();

        $validated['attendance_summary'] = [
            'hadir' => $hadir,
            'izin' => $izin,
            'sakit' => $sakit,
            'alpa' => $alpa,
        ];

        if ($validated['status'] === 'published') {
            $validated['published_at'] = Carbon::now();
        }

        $reportCard = ReportCard::create($validated);

        return redirect()->route('admin.report-cards.show', $reportCard->id)
            ->with('success', 'E-Rapor berhasil diterbitkan!');
    }

    public function show($id)
    {
        $reportCard = ReportCard::with(['student.program', 'student.bimbaClass.tutor.user', 'student.parent'])->findOrFail($id);
        $student = $reportCard->student;
        $grades = Grade::where('student_id', $student->id)->latest('assessment_date')->get();

        return view('admin.report_cards.show', compact('reportCard', 'student', 'grades'));
    }

    public function destroy($id)
    {
        $reportCard = ReportCard::findOrFail($id);
        $reportCard->delete();

        return redirect()->route('admin.report-cards.index')->with('success', 'E-Rapor berhasil dihapus.');
    }
}
