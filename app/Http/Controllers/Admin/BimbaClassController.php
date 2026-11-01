<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbaClass;
use App\Models\Program;
use App\Models\Tutor;
use Illuminate\Http\Request;

class BimbaClassController extends Controller
{
    public function index()
    {
        $classes = BimbaClass::with(['program', 'tutor.user', 'students'])->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.classes.create', compact('programs', 'tutors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'tutor_id' => 'nullable|exists:tutors,id',
            'name' => 'required|string|max:255',
            'room_name' => 'nullable|string|max:100',
            'academic_year' => 'required|string|max:20',
            'max_students' => 'required|integer|min:1|max:30',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        BimbaClass::create($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Kelompok belajar / rombel berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $class = BimbaClass::findOrFail($id);
        $programs = Program::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.classes.edit', compact('class', 'programs', 'tutors'));
    }

    public function update(Request $request, $id)
    {
        $class = BimbaClass::findOrFail($id);

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'tutor_id' => 'nullable|exists:tutors,id',
            'name' => 'required|string|max:255',
            'room_name' => 'nullable|string|max:100',
            'academic_year' => 'required|string|max:20',
            'max_students' => 'required|integer|min:1|max:30',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $class->update($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Data kelompok belajar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $class = BimbaClass::withCount('students')->findOrFail($id);
        if ($class->students_count > 0) {
            return back()->with('error', 'Kelompok belajar tidak dapat dihapus karena masih ada siswa di dalamnya.');
        }

        $class->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Kelompok belajar berhasil dihapus.');
    }
}
