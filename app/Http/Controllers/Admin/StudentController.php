<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbaClass;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['parent', 'program', 'bimbaClass']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('student_nis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        $students = $query->latest()->paginate(15)->withQueryString();
        $programs = Program::where('is_active', true)->get();

        return view('admin.students.index', compact('students', 'programs'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->get();
        $classes = BimbaClass::where('is_active', true)->get();
        $parents = User::where('role', 'parent')->get();

        return view('admin.students.create', compact('programs', 'classes', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'required|exists:users,id',
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'full_name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:50',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'required|date',
            'school_origin' => 'nullable|string|max:200',
            'school_grade' => 'nullable|string|max:50',
            'learning_mode' => 'required|in:offline,online',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,active,inactive,graduated',
        ]);

        $datePrefix = Carbon::now()->format('Ym');
        $count = Student::where('registration_number', 'LIKE', "REG-{$datePrefix}-%")->count();
        $validated['registration_number'] = sprintf('REG-%s-%04d', $datePrefix, $count + 1);

        if ($validated['status'] === 'active') {
            $validated['enrolled_at'] = Carbon::now();
            $validated['student_nis'] = sprintf('BB-%s-%03d', date('Y'), Student::whereNotNull('student_nis')->count() + 1);
        }

        $student = Student::create($validated);

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $student = Student::with([
            'parent.parentProfile',
            'program',
            'bimbaClass.tutor.user',
            'attendances.schedule',
            'grades',
            'progressRecords',
            'reportCards',
            'certificates',
            'invoices',
        ])->findOrFail($id);

        return view('admin.students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $programs = Program::where('is_active', true)->get();
        $classes = BimbaClass::where('is_active', true)->get();
        $parents = User::where('role', 'parent')->get();

        return view('admin.students.edit', compact('student', 'programs', 'classes', 'parents'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'parent_id' => 'required|exists:users,id',
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'student_nis' => 'nullable|string|unique:students,student_nis,'.$student->id,
            'full_name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:50',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'required|date',
            'school_origin' => 'nullable|string|max:200',
            'school_grade' => 'nullable|string|max:50',
            'learning_mode' => 'required|in:offline,online',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,active,inactive,graduated',
        ]);

        if ($validated['status'] === 'active' && empty($student->enrolled_at)) {
            $validated['enrolled_at'] = Carbon::now();
        }

        if ($validated['status'] === 'active' && empty($student->student_nis) && empty($validated['student_nis'])) {
            $validated['student_nis'] = sprintf('BB-%s-%03d', date('Y'), Student::whereNotNull('student_nis')->count() + 1);
        }

        $student->update($validated);

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function approve($id)
    {
        $student = Student::findOrFail($id);

        $nis = $student->student_nis ?: sprintf('BB-%s-%03d', date('Y'), Student::whereNotNull('student_nis')->count() + 1);

        $student->update([
            'status' => 'active',
            'student_nis' => $nis,
            'enrolled_at' => Carbon::now(),
        ]);

        return back()->with('success', "Pendaftaran siswa {$student->full_name} berhasil disetujui! Status siswa kini AKTIF dengan NIS {$nis}.");
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
