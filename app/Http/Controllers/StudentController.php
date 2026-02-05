<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(15);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|unique:students|max:20',
            'class' => 'required|in:X Ikhwan,X Akhwat,XI Ikhwan,XI Akhwat,XII Ikhwan,XII Akhwat',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan dan Kode QR telah dibuat!');
    }

    public function showQr(Student $student)
    {
        // Generate a new unique token every time the QR page is shown
        $student->update([
            'qr_token' => \Illuminate\Support\Str::random(64)
        ]);

        return view('students.qr', compact('student'));
    }

    public function destroy(Student $student)
    {
        // Opsional: Hapus file QR
        if (file_exists(public_path($student->qr_code_path))) {
            unlink(public_path($student->qr_code_path));
        }
        $student->delete();
        return back()->with('success', 'Data siswa berhasil dihapus.');
    }
}
