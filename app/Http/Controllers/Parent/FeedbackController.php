<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $feedbacks = Feedback::where('user_id', $user->id)->latest()->paginate(10);

        return view('parent.feedback.index', compact('feedbacks'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'category' => 'required|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Feedback::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'baru',
        ]);

        return back()->with('success', 'Kritik dan saran Anda berhasil dikirim ke manajemen BIMBA BRAVO.');
    }
}
