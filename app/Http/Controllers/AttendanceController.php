<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ShiftEmployee;
// use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $userId = auth()->id();

        $shift = ShiftEmployee::with('shift')
            ->where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        $attendance = Attendance::where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        return view('admin.absensi.index', compact('shift', 'attendance'));
    }

    public function checkIn()
    {
        $today = now()->toDateString();
        $userId = auth()->id();

        // Cek apakah ada jadwal shift hari ini
        $shift = ShiftEmployee::with('shift')
            ->where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        if (!$shift) {
            return back()->with('error', 'Anda tidak memiliki jadwal shift hari ini');
        }

        // Cek apakah sudah absen masuk
        $existingAttendance = Attendance::where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        if ($existingAttendance && $existingAttendance->jam_masuk) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini');
        }

        $now = now();
        $jamShift = \Carbon\Carbon::parse($shift->shift->time_in);

        $telat = $now->gt($jamShift)
            ? $now->diffInMinutes($jamShift)
            : 0;

        Attendance::updateOrCreate(
            ['user_id' => $userId, 'tanggal' => $today],
            [
                'shift_employee_id' => $shift->id,
                'jam_masuk' => $now,
                'status' => 'hadir',
                'terlambat' => $telat
            ]
        );

        $message = $telat > 0 
            ? "Absen masuk berhasil. Anda terlambat {$telat} menit." 
            : "Absen masuk berhasil. Selamat bekerja!";

        return back()->with('success', $message);
    }

    public function checkOut()
    {
        $today = now()->toDateString();
        $userId = auth()->id();

        $attendance = Attendance::with('shiftEmployee.shift')
            ->where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Data absensi tidak ditemukan');
        }

        if (!$attendance->jam_masuk) {
            return back()->with('error', 'Anda belum melakukan absen masuk');
        }

        if ($attendance->jam_keluar) {
            return back()->with('error', 'Anda sudah melakukan absen pulang hari ini');
        }

        $now = now();
        $jamShiftKeluar = \Carbon\Carbon::parse($attendance->shiftEmployee->shift->time_out);

        $lembur = $now->gt($jamShiftKeluar)
            ? $now->diffInMinutes($jamShiftKeluar)
            : 0;

        $attendance->update([
            'jam_keluar' => $now,
            'lembur' => $lembur
        ]);

        $message = $lembur > 0 
            ? "Absen pulang berhasil. Anda lembur {$lembur} menit." 
            : "Absen pulang berhasil. Istirahat yang cukup!";

        return back()->with('success', $message);
    }

    public function report(Request $request)
    {
        $query = Attendance::with(['user', 'shiftEmployee.shift']);

        // filter bulan
        if ($request->bulan) {
            $query->whereMonth('tanggal', date('m', strtotime($request->bulan)));
            $query->whereYear('tanggal', date('Y', strtotime($request->bulan)));
        } else {
            // Default bulan ini
            $query->whereMonth('tanggal', now()->month);
            $query->whereYear('tanggal', now()->year);
        }

        // filter user
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $attendances = $query->orderBy('tanggal')->get();

        // GROUP PER USER
        $grouped = $attendances->groupBy('user_id');

        // Ambil semua user yang ADA di dalam data absensi (biar tidak muncul user tanpa absensi)
        $userIds = $attendances->pluck('user_id')->unique();
        $users = \App\Models\User::whereIn('id', $userIds)->get();

        // Atau kalau mau tampil semua user (termasuk yang tidak punya absensi)
        // $users = \App\Models\User::all();

        return view('admin.absensi.report.index', compact('grouped', 'users'));
    }
}