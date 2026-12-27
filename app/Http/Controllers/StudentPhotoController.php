<?php

namespace App\Http\Controllers;

use App\Models\Student;

class StudentPhotoController extends Controller
{
    public function __invoke(Student $student)
    {
        abort_unless(preg_match('/\Astudents\/photo-[a-f0-9]{64}\.jpg\z/', (string) $student->private_photo), 404);
        $path = storage_path('app/private/'.$student->private_photo);
        abort_unless(is_file($path), 404);
        return response()->file($path, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}
