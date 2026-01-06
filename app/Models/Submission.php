<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'link_repository',
        'notes',
        'status',
    ];

    // --- KABEL PENGHUBUNG (RELASI) ---
    
    // Hubungkan ke User (Pemilik Tugas)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Hubungkan ke Task (Soal Tugas)
    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }
}