<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::all();
        return response()->json([
            's' => true,
            'd' => $karyawan
        ]);
    }

    public function store(Request $request)
    {
        
    }
}
