<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Student;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with('student.program')->latest('issue_date')->paginate(15);

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->with('program')->get();

        return view('admin.certificates.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:sertifikat,piagam',
            'title' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'description' => 'required|string',
            'is_published' => 'boolean',
        ]);

        $prefix = $validated['type'] === 'sertifikat' ? 'SRT' : 'PGM';
        $certCount = Certificate::where('type', $validated['type'])->count() + 1;
        $validated['certificate_number'] = sprintf('%s/BB/%s/%04d', $prefix, date('Y/m'), $certCount);
        $validated['is_published'] = $request->boolean('is_published', true);

        $cert = Certificate::create($validated);

        return redirect()->route('admin.certificates.show', $cert->id)
            ->with('success', 'Sertifikat/Piagam penghargaan berhasil diterbitkan!');
    }

    public function show($id)
    {
        $certificate = Certificate::with(['student.program', 'student.bimbaClass.tutor.user'])->findOrFail($id);

        return view('admin.certificates.show', compact('certificate'));
    }

    public function destroy($id)
    {
        $certificate = Certificate::findOrFail($id);
        $certificate->delete();

        return redirect()->route('admin.certificates.index')->with('success', 'Dokumen sertifikat/piagam berhasil dihapus.');
    }
}
