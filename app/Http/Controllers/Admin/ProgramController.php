<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCount(['students', 'classes', 'schedules'])->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:calistung,sd,smp,privat_sd',
            'level_name' => 'required|string|max:100',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'registration_fee' => 'nullable|numeric|min:0',
            'monthly_fee' => 'nullable|numeric|min:0',
            'facilities' => 'nullable|string',
            'sessions_per_week' => 'required|integer|min:1|max:7',
            'session_duration_minutes' => 'required|integer|min:30|max:180',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(4);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured', false);

        Program::create($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program bimbingan baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $program = Program::findOrFail($id);

        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $program = Program::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:calistung,sd,smp,privat_sd',
            'level_name' => 'required|string|max:100',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'registration_fee' => 'nullable|numeric|min:0',
            'monthly_fee' => 'nullable|numeric|min:0',
            'facilities' => 'nullable|string',
            'sessions_per_week' => 'required|integer|min:1|max:7',
            'session_duration_minutes' => 'required|integer|min:30|max:180',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured', false);

        $program->update($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Data program dan tarif berhasil diperbarui. Perubahan langsung aktif di halaman publik.');
    }

    public function destroy($id)
    {
        $program = Program::withCount('students')->findOrFail($id);

        if ($program->students_count > 0) {
            return back()->with('error', 'Program tidak dapat dihapus karena masih memiliki data siswa terdaftar.');
        }

        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }
}
