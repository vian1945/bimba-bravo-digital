<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TutorPhotoController extends Controller
{
    public function __invoke(Request $request, Tutor $tutor)
    {
        abort_unless(($tutor->is_published && $tutor->is_active) || ($request->user()?->role === 'admin' && $request->user()->is_active), 404);
        abort_unless(preg_match('/\Atutors\/[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)\z/', (string) $tutor->photo), 404);
        abort_unless(Storage::disk('public')->exists($tutor->photo), 404);
        return response()->file(Storage::disk('public')->path($tutor->photo), ['X-Content-Type-Options' => 'nosniff']);
    }
}
