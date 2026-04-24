<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'shift_employee_id',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
        'terlambat',
        'lembur',
        'catatan'
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relasi ke jadwal
    public function shiftEmployee()
    {
        return $this->belongsTo(ShiftEmployee::class);
    }
}
