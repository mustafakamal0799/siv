<?php

namespace App\Models;

use App\Models\ShiftEmployee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'time_in',
        'time_out',
        'tolerance_minutes',
    ];

    public function shiftEmployees()
    {
        return $this->hasMany(ShiftEmployee::class);
    }
}
