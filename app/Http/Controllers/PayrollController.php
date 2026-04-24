<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\User;
use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    // ==============================
    // PROSES GAJI (HITUNG SAJA)
    // ==============================
    public function prosesGaji(Request $request)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');
        $userFilter = $request->user_id;

        $query = User::whereHas('karyawan.gaji');

        if ($userFilter) {
            $query->where('id', $userFilter);
        }

        $users = $query->get();

        $data = [];

        foreach ($users as $user) {

            $existingPayroll = Payroll::where('user_id', $user->id)
                ->where('periode', 'LIKE', $bulan . '%')
                ->first();

            $attendances = Attendance::where('user_id', $user->id)
                ->whereMonth('tanggal', date('m', strtotime($bulan)))
                ->whereYear('tanggal', date('Y', strtotime($bulan)))
                ->get();

            $hariKerja = $attendances->count();
            $totalTelat = $attendances->sum('terlambat');
            $totalLembur = $attendances->sum('lembur');

            $gajiPerHari = $user->karyawan->gaji->gaji_pokok ?? 0;

            $gajiPokok = $hariKerja * ($gajiPerHari / 30);
            $potongan = $totalTelat * 1000;
            $lemburUang = $totalLembur * 200;

            $totalGaji = $gajiPokok - $potongan + $lemburUang;

            $data[] = (object) [
                'user' => $user,
                'hari_kerja' => $hariKerja,
                'total_telat' => $totalTelat,
                'total_lembur' => $totalLembur,
                'gaji_pokok' => $gajiPokok,
                'potongan' => $potongan,
                'lembur' => $lemburUang,
                'total_gaji' => $totalGaji,
                'status' => $existingPayroll?->status ?? 'draft',
                'payroll_id' => $existingPayroll?->id
            ];
        }

        $usersList = User::whereHas('karyawan.gaji')->get();

        return view('admin.payroll.proses', compact('data', 'bulan', 'usersList'));
    }


    // ==============================
    // BAYAR GAJI (PER USER)
    // ==============================
    public function bayarGaji(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'periode' => 'required',
            'total_gaji' => 'required|numeric',
            'hari_kerja' => 'required',
            'total_telat' => 'required',
            'total_lembur' => 'required',
            'gaji_pokok' => 'required',
            'potongan' => 'required',
            'lembur' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $periode = date('Y-m', strtotime($request->periode));

            $payroll = Payroll::where('user_id', $request->user_id)
                ->where('periode', 'LIKE', $periode . '%')
                ->first();

            // ❗ kalau sudah dibayar, stop
            if ($payroll && $payroll->status === 'dibayar') {
                throw new \Exception('Gaji sudah dibayar');
            }

            if ($payroll) {
                $payroll->update([
                    'hari_kerja' => $request->hari_kerja,
                    'total_telat' => $request->total_telat,
                    'total_lembur' => $request->total_lembur,
                    'gaji_pokok' => $request->gaji_pokok,
                    'potongan' => $request->potongan,
                    'lembur_uang' => $request->lembur,
                    'total_gaji' => $request->total_gaji,
                    'status' => 'dibayar',
                    'tanggal_bayar' => now()
                ]);
            } else {
                $payroll = Payroll::create([
                    'user_id' => $request->user_id,
                    'periode' => $periode . '-01 00:00:00',
                    'hari_kerja' => $request->hari_kerja,
                    'total_telat' => $request->total_telat,
                    'total_lembur' => $request->total_lembur,
                    'gaji_pokok' => $request->gaji_pokok,
                    'potongan' => $request->potongan,
                    'lembur_uang' => $request->lembur,
                    'total_gaji' => $request->total_gaji,
                    'status' => 'dibayar',
                    'tanggal_bayar' => now()
                ]);
            }

            // ✅ CASHFLOW (WAJIB)
            CashFlow::create([
                'user_id' => auth()->id(),
                'date' => now(),
                'type' => 'out',
                'category' => 'gaji',
                'amount' => $request->total_gaji,
                'description' => 'Pembayaran gaji ' . $periode . ' - User ID: ' . $request->user_id,
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Gaji berhasil dibayar');

        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }


    // ==============================
    // BAYAR SEMUA
    // ==============================
    public function bayarSemua(Request $request)
    {
        $bulan = $request->bulan;
        $usersData = json_decode($request->users_data, true);

        DB::beginTransaction();

        try {
            foreach ($usersData as $userData) {

                $payroll = Payroll::where('user_id', $userData['user_id'])
                    ->where('periode', 'LIKE', $bulan . '%')
                    ->first();

                // skip kalau sudah dibayar
                if ($payroll && $payroll->status === 'dibayar') {
                    continue;
                }

                if ($payroll) {
                    $payroll->update([
                        'hari_kerja' => $userData['hari_kerja'],
                        'total_telat' => $userData['total_telat'],
                        'total_lembur' => $userData['total_lembur'],
                        'gaji_pokok' => $userData['gaji_pokok'],
                        'potongan' => $userData['potongan'],
                        'lembur_uang' => $userData['lembur'],
                        'total_gaji' => $userData['total_gaji'],
                        'status' => 'dibayar',
                        'tanggal_bayar' => now()
                    ]);
                } else {
                    $payroll = Payroll::create([
                        'user_id' => $userData['user_id'],
                        'periode' => $bulan . '-01 00:00:00',
                        'hari_kerja' => $userData['hari_kerja'],
                        'total_telat' => $userData['total_telat'],
                        'total_lembur' => $userData['total_lembur'],
                        'gaji_pokok' => $userData['gaji_pokok'],
                        'potongan' => $userData['potongan'],
                        'lembur_uang' => $userData['lembur'],
                        'total_gaji' => $userData['total_gaji'],
                        'status' => 'dibayar',
                        'tanggal_bayar' => now()
                    ]);
                }

                // ✅ CASHFLOW
                CashFlow::create([
                    'user_id' => auth()->id(),
                    'date' => now(),
                    'type' => 'out',
                    'category' => 'gaji',
                    'amount' => $userData['total_gaji'],
                    'description' => 'Pembayaran gaji ' . $bulan . ' - User ID: ' . $userData['user_id'],
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Semua gaji berhasil dibayar');

        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }


    // ==============================
    // INDEX
    // ==============================
    public function index(Request $request)
    {
        $query = Payroll::with('user');

        if ($request->periode) {
            $query->where('periode', 'LIKE', $request->periode . '%');
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $payrolls = $query->latest()->paginate(10);
        $totalSemua = (clone $query)->sum('total_gaji');

        $users = User::whereHas('payrolls')->get();

        return view('admin.payroll.index', compact('payrolls', 'totalSemua', 'users'));
    }
}