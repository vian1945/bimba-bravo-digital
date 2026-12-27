<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbaClass;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Tutor;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['program', 'bimbaClass', 'tutor.user']);

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        if ($request->filled('day')) {
            $query->where('day_of_week', $request->day);
        }

        if ($request->filled('tutor_id')) {
            $query->where('tutor_id', $request->tutor_id);
        }

        $schedules = $query->chronological()->get();
        $programs = Program::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.schedules.index', compact('schedules', 'programs', 'tutors'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->get();
        $classes = BimbaClass::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.schedules.create', compact('programs', 'classes', 'tutors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'tutor_id' => 'nullable|exists:tutors,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject' => 'required|string|max:255',
            'learning_mode' => 'required|in:offline,online',
            'room_or_link' => 'nullable|string|max:255',
            'is_published' => 'boolean',
        ]);

        // Check for tutor schedule collision
        $clash = $this->findTutorClash($validated);

        if ($clash) {
            return back()->withInput()->with('error', "Peringatan bentrok jadwal! Tutor yang bersangkutan telah memiliki jadwal bimbingan pada hari {$validated['day_of_week']} jam {$clash->time_range} ({$clash->subject}).");
        }

        $validated['is_published'] = $request->boolean('is_published');
        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal bimbingan baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        $programs = Program::where('is_active', true)->get();
        $classes = BimbaClass::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.schedules.edit', compact('schedule', 'programs', 'classes', 'tutors'));
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'tutor_id' => 'nullable|exists:tutors,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject' => 'required|string|max:255',
            'learning_mode' => 'required|in:offline,online',
            'room_or_link' => 'nullable|string|max:255',
            'is_published' => 'boolean',
        ]);

        if ($clash = $this->findTutorClash($validated, $schedule->id)) {
            return back()->withInput()->with('error', "Tutor sudah memiliki jadwal pada {$clash->day_of_week}, {$clash->time_range}.");
        }

        $validated['is_published'] = $request->boolean('is_published');
        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal bimbingan berhasil diperbarui.');
    }

    private function findTutorClash(array $data, ?int $exceptId = null): ?Schedule
    {
        if (empty($data['tutor_id'])) {
            return null;
        }

        // Interval terbuka mengizinkan sesi berurutan, tetapi menolak semua tumpang tindih.
        return Schedule::where('tutor_id', $data['tutor_id'])
            ->when($exceptId, fn ($query) => $query->where('id', '!=', $exceptId))
            ->where('day_of_week', $data['day_of_week'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->first();
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal bimbingan berhasil dihapus.');
    }
}
