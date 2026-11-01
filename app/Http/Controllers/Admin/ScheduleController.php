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

        $schedules = $query->orderBy('day_of_week')->orderBy('start_time')->get();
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
            'tutor_id' => 'required|exists:tutors,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject' => 'required|string|max:255',
            'learning_mode' => 'required|in:offline,online',
            'room_or_link' => 'nullable|string|max:255',
            'is_published' => 'boolean',
        ]);

        // Check for tutor schedule collision
        $clash = Schedule::where('tutor_id', $validated['tutor_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->first();

        if ($clash) {
            return back()->withInput()->with('error', "Peringatan bentrok jadwal! Tutor yang bersangkutan telah memiliki jadwal bimbingan pada hari {$validated['day_of_week']} jam {$clash->time_range} ({$clash->subject}).");
        }

        $validated['is_published'] = $request->boolean('is_published', true);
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
            'tutor_id' => 'required|exists:tutors,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'subject' => 'required|string|max:255',
            'learning_mode' => 'required|in:offline,online',
            'room_or_link' => 'nullable|string|max:255',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);
        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal bimbingan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal bimbingan berhasil dihapus.');
    }
}
