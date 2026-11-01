<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $tutor = $user->tutorProfile;

        return view('tutor.profile', compact('user', 'tutor'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $tutor = $user->tutorProfile;

        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'education' => 'nullable|string|max:255',
            'specializations' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $user->update(['phone' => $validated['phone']]);

        $tutor->update([
            'education' => $validated['education'],
            'specializations' => $validated['specializations'],
            'bio' => $validated['bio'],
        ]);

        if (! empty($validated['new_password'])) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                return back()->with('error', 'Kata sandi saat ini yang Anda masukkan tidak cocok.');
            }
            $user->update(['password' => Hash::make($validated['new_password'])]);
        }

        return back()->with('success', 'Profil dan kata sandi berhasil diperbarui.');
    }
}
