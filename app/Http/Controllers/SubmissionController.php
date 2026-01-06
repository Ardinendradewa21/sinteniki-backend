<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission; // <--- WAJIB ADA: Biar kenal tabel Submission
use App\Models\Task;       // <--- WAJIB ADA: Biar kenal tabel Task (opsional tapi bagus)
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    // KUMPUL TUGAS (Buat Anak Magang)
    public function store(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'link_repository' => 'required|url',
        ]);

        $submission = Submission::create([
            'user_id' => Auth::id(), // Ambil ID user yang sedang login
            'task_id' => $request->task_id,
            'link_repository' => $request->link_repository,
            'notes' => $request->notes,
            'status' => 'pending' // Default status
        ]);

        return response()->json([
            'message' => 'Tunggu review ya.',
            'data' => $submission
        ], 201);
    }

    // LIHAT DATA SUBMISSION (Buat Admin)
    public function allSubmissions()
    {
        // "with(['user', 'task'])" artinya ambil data Submission + data Pemiliknya + data Tugasnya
        // Kalau Model Submission belum punya fungsi user() atau task(), ini bakal ERROR 500.
        $data = Submission::with(['user', 'task'])->latest()->get();

        return response()->json([
            'message' => 'Data semua pengumpulan tugas (mode admin)',
            'data' => $data
        ]);
    }

    // UPDATE STATUS (Buat Admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $submission = Submission::findOrFail($id);
        
        $submission->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Status berhasil diperbarui bos!',
            'data' => $submission
        ]);
    }
}