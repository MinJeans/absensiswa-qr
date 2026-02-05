<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('student')->latest()->paginate(15);
        return view('attendance.index', compact('attendances'));
    }

    public function scan()
    {
        return view('attendance.scan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'qr_token' => 'required',
        ]);

        $student = Student::where('qr_token', $request->qr_token)->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode QR tidak valid atau sudah kedaluwarsa.'
            ], 404);
        }

        // Check if already present today
        $alreadyPresent = Attendance::where('student_id', $student->id)
            ->whereDate('scanned_at', Carbon::today())
            ->exists();

        if ($alreadyPresent) {
            return response()->json([
                'status' => 'error',
                'message' => 'Siswa sudah melakukan absensi hari ini.',
                'student' => $student
            ], 400);
        }

        // Ambil pengaturan batas waktu dari database (default 07:30)
        $lateSetting = \App\Models\Setting::where('key', 'late_threshold')->first();
        $threshold = $lateSetting ? $lateSetting->value : '07:30';

        // Logika Terlambat
        $status = 'present';
        if (Carbon::now()->format('H:i') > $threshold) {
            $status = 'late';
        }

        $attendance = Attendance::create([
            'student_id' => $student->id,
            'scanned_at' => now(),
            'status' => $status
        ]);

        // Invalidate the token after single use
        $student->update(['qr_token' => null]);

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil dicatat!',
            'data' => $attendance,
            'student' => $student
        ]);
    }

    public function createManual()
    {
        $students = Student::orderBy('name')->get();
        return view('attendance.create', compact('students'));
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'scanned_at' => 'required|date',
            'status' => 'required|in:present,late,sick,permission,alpha',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'notes' => 'nullable|string',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        Attendance::create([
            'student_id' => $request->student_id,
            'scanned_at' => $request->scanned_at,
            'status' => $request->status,
            'attachment_path' => $attachmentPath,
            'notes' => $request->notes,
        ]);

        return redirect()->route('attendance.index')->with('success', 'Absensi manual berhasil dicatat!');
    }
}
