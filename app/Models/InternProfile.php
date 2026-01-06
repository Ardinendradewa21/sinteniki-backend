<?php

namespace App\Models;

// --- BAGIAN 1: DAFTAR KONTAK (LIBRARY) ---
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class InternProfile extends Model
{
    // --- BAGIAN 2: MENGAKTIFKAN FITUR ---
    use HasFactory;

    // --- BAGIAN 3: KONFIGURASI TABLE ---
    
    // Kolom apa saja yang boleh diisi manual
    protected $fillable = [
        'user_id', 
        'university', 
        'major', 
        'position', 
        'start_date', 
        'end_date'
    ];

    // --- BAGIAN 4: RELASI (HUBUNGAN) ---
    public function user()
    {
        // Logika: Profil ini milik satu User
        return $this->belongsTo(User::class);
    }
}