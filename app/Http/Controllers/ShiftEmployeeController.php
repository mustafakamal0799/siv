<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\ShiftEmployee;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class ShiftEmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = ShiftEmployee::with(['user', 'shift']);
        
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }
        
        $shiftEmployees = $query->orderBy('tanggal')->get();
        
        // Untuk kalender: ambil bulan dan tahun
        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');
        
        // Generate hari-hari dalam bulan
        $daysInMonth = [];
        $totalDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        
        for ($i = 1; $i <= $totalDays; $i++) {
            $date = \Carbon\Carbon::createFromDate($year, $month, $i);
            $daysInMonth[] = [
                'date' => $date,
                'isWeekend' => $date->isWeekend(),
            ];
        }
        
        // Group data shift berdasarkan user_id dan tanggal
        $shiftsByDate = [];
        foreach ($shiftEmployees as $se) {
            $tanggal = $se->tanggal;
            $userId = $se->user_id;
            if (!isset($shiftsByDate[$userId])) {
                $shiftsByDate[$userId] = [];
            }
            $shiftsByDate[$userId][$tanggal] = [
                'shift' => $se->shift,
                'id' => $se->id,
            ];
        }
        
        $users = User::all();
        $shifts = Shift::all();
        
        // Navigasi bulan
        $currentDate = \Carbon\Carbon::createFromDate($year, $month, 1);
        $prevMonth = $currentDate->copy()->subMonth()->format('m');
        $prevYear = $currentDate->copy()->subMonth()->format('Y');
        $nextMonth = $currentDate->copy()->addMonth()->format('m');
        $nextYear = $currentDate->copy()->addMonth()->format('Y');
        $monthName = $currentDate->translatedFormat('F');
        
        return view('admin.absensi.shiftEmploye.index', compact(
            'shiftsByDate', 'users', 'shifts', 'daysInMonth', 
            'month', 'year', 'monthName', 'prevMonth', 'prevYear', 
            'nextMonth', 'nextYear'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'shift_id' => 'nullable|exists:shifts,id'
        ]);
        
        if ($request->shift_id) {
            // Simpan atau update jadwal
            ShiftEmployee::updateOrCreate(
                [
                    'user_id' => $request->user_id,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'shift_id' => $request->shift_id,
                ]
            );
            $message = 'Jadwal shift berhasil disimpan';
        } else {
            // Hapus jadwal (libur)
            ShiftEmployee::where('user_id', $request->user_id)
                ->where('tanggal', $request->tanggal)
                ->delete();
            $message = 'Jadwal shift dihapus (libur)';
        }
        
        return redirect()->back()->with('success', $message);
    }

    public function update(Request $request, $id)
    {
        $shiftEmployee = ShiftEmployee::findOrFail($id);
        
        $request->validate([
            'shift_id' => 'nullable|exists:shifts,id'
        ]);
        
        if ($request->shift_id) {
            $shiftEmployee->update([
                'shift_id' => $request->shift_id,
            ]);
            $message = 'Jadwal shift berhasil diupdate';
        } else {
            $shiftEmployee->delete();
            $message = 'Jadwal shift dihapus (libur)';
        }
        
        return redirect()->back()->with('success', $message);
    }

    public function destroy($id)
    {
        $shiftEmployee = ShiftEmployee::findOrFail($id);
        $shiftEmployee->delete();
        
        return response()->json(['success' => true]);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_id' => 'required|exists:shifts,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        
        $dates = [];
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $dates[] = $date->copy()->format('Y-m-d');
        }
        
        foreach ($dates as $tanggal) {
            ShiftEmployee::updateOrCreate(
                [
                    'user_id' => $request->user_id,
                    'tanggal' => $tanggal,
                ],
                [
                    'shift_id' => $request->shift_id,
                ]
            );
        }
        
        return redirect()->back()->with('success', 'Berhasil generate ' . count($dates) . ' jadwal shift');
    }
}
