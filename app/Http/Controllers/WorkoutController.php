<?php

namespace App\Http\Controllers;

use App\Models\Workout; // Mengimpor model Workout
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkoutController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama
     */
    public function index()
    {
        // 1. Ambil data workout yang hanya dimiliki oleh user yang sedang login
        // 2. Urutkan berdasarkan tanggal terbaru (latest)
        $workouts = Workout::where('user_id', Auth::id())
                            ->orderBy('workout_date', 'desc')
                            ->get();

        // 3. Kirim data ke view resources/views/dashboard.blade.php
        return view('dashboard', compact('workouts'));
    }

    /**
     * Menyimpan data workout baru (Logic CRUD - Create)
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Running,Yoga,Cycling',
            'workout_date' => 'required|date',
        ]);

        // Simpan ke database
        Workout::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'status' => 'Unfinished', // Status default saat baru dibuat
            'workout_date' => $request->workout_date,
        ]);

        return redirect()->back()->with('success', 'Rencana latihan berhasil ditambahkan!');
    }

    /**
     * Update status workout (Logic Menarik untuk tombol "Start Workout")
     */
    public function updateStatus($id)
    {
        $workout = Workout::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        // Logic: Jika klik Start, status berubah jadi 'On Progress'
        // Jika sudah 'On Progress', berubah jadi 'Finished'
        if ($workout->status == 'Unfinished') {
            $workout->update(['status' => 'On Progress']);
        } else {
            $workout->update(['status' => 'Finished']);
        }

        return redirect()->back();
    }
}