<?php

namespace App\Models; // Pastikan baris ini ada

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    use HasFactory;

    // Tambahkan ini agar kita bisa mengisi data lewat Tinker/Controller
    protected $fillable = [
        'user_id', 
        'title', 
        'category', 
        'status', 
        'workout_date'
    ];
}