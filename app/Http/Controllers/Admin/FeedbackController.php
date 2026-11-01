<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $query = Feedback::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $feedbacks = $query->latest()->paginate(15)->withQueryString();

        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function show($id)
    {
        $feedback = Feedback::findOrFail($id);

        return view('admin.feedback.show', compact('feedback'));
    }

    public function reply(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
            'admin_reply' => 'required|string',
        ]);

        $feedback->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'],
            'replied_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Tanggapan dan tindak lanjut kritik/saran berhasil disimpan.');
    }

    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return redirect()->route('admin.feedback.index')->with('success', 'Pesan kritik/saran berhasil dihapus.');
    }
}
