<?php

// app/Models/Task.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'deadline', 'is_active'];

    public function submissions()
    {
        // Logika: Tugas ini memiliki banyak pengumpulan dari berbagai user
        return $this->hasMany(Submission::class);
    }
}