<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TutorController extends Controller
{
    public function index(Request $request)
    {
        $query = Tutor::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('nip', 'like', "%{$search}%")
                ->orWhere('specializations', 'like', "%{$search}%");
        }

        $tutors = $query->paginate(15)->withQueryString();

        return view('admin.tutors.index', compact('tutors'));
    }

    public function create()
    {
        return view('admin.tutors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'nip' => 'required|string|unique:tutors,nip',
            'education' => 'nullable|string|max:255',
            'specializations' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'boolean',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'tutor',
                'is_active' => $request->boolean('is_active', true),
            ]);

            $user->tutorProfile()->create([
                'photo' => $request->hasFile('photo_upload') ? $request->file('photo_upload')->store('tutors', 'public') : null,
                'nip' => $validated['nip'],
                'education' => $validated['education'],
                'specializations' => $validated['specializations'],
                'bio' => $validated['bio'],
                'is_published' => $request->boolean('is_published', true),
                'is_active' => $request->boolean('is_active', true),
            ]);
        });

        return redirect()->route('admin.tutors.index')
            ->with('success', 'Tutor baru berhasil ditambahkan.');
    }

    public function show($id)
    {
        $tutor = Tutor::with(['user', 'classes.program', 'schedules.program', 'attendances', 'materials'])->findOrFail($id);

        return view('admin.tutors.show', compact('tutor'));
    }

    public function edit($id)
    {
        $tutor = Tutor::with('user')->findOrFail($id);

        return view('admin.tutors.edit', compact('tutor'));
    }

    public function update(Request $request, $id)
    {
        $tutor = Tutor::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$tutor->user_id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'nip' => 'required|string|unique:tutors,nip,'.$tutor->id,
            'education' => 'nullable|string|max:255',
            'specializations' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $tutor->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (! empty($validated['password'])) {
            $tutor->user->update(['password' => Hash::make($validated['password'])]);
        }

        $tutor->update([
            'photo' => $request->hasFile('photo_upload') ? $request->file('photo_upload')->store('tutors', 'public') : $tutor->photo,
            'nip' => $validated['nip'],
            'education' => $validated['education'],
            'specializations' => $validated['specializations'],
            'bio' => $validated['bio'],
            'is_published' => $request->boolean('is_published', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.tutors.show', $tutor->id)
            ->with('success', 'Data tutor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tutor = Tutor::findOrFail($id);
        $user = $tutor->user;
        $tutor->delete();
        if ($user) {
            $user->delete();
        }

        return redirect()->route('admin.tutors.index')
            ->with('success', 'Data tutor dan akun berhasil dihapus.');
    }
}
