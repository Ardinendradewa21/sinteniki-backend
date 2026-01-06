<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // 1. Get: ambil semua data tugas (read)
    public function index()
    {
        $tasks = Task::all();
        return response()->json([
            'status' => 'success',
            'data' => $tasks], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'deadline' => 'required|date',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'message' => 'Tugas berhasil dibuat',
            'data' => $task
        ], 201);
    }

    // PUT: update data tugas (update)
    // logikanya kita butuh ID ($id) untuk tahu tugas mana yg mau diupdate
    public function update(Request $request, $id)
    {
        $task = Task::find($id);
        // kalau tugasnya ga ketemu (misal ID salah), kasih respon 404 atau kasih tau user
        if (!$task) {
            return response()->json(['message' => 'Tugas tidak ditemukan'], 404);
        }
        // validasi data baru (yang mau diubah)
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255', // sometimes artinya boleh diisi atau boleh ga diisi
            'description' => 'sometimes',
            'deadline' => 'sometimes|date',
            'is_active' => 'boolean'
        ]);
        // update data tugas dengan data baru yang sudah divalidasi
        $task->update($validated);

        return response()->json([
            'message' => 'Tugas berhasil diperbarui!',
            'data' => $task
        ], 200);
    }
    // DELETE: hapus data tugas (REMOVE)
    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json(['message' => 'Tugas tidak ditemukan'], 404);
        }
        // Hapus dari database
        $task->delete();
        return response()->json(['message' => 'Tugas berhasil dihapus'], 200);
    }
}