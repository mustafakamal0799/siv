<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashFlowController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $filterType = $request->get('type'); // 'in', 'out', atau null

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $years = range(2020, Carbon::now()->year);

        // tanggal periode
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = (clone $startDate)->endOfMonth();

        // saldo awal (sebelum bulan ini)
        $saldoAwal = CashFlow::where('date', '<', $startDate)
            ->selectRaw("
                SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END) -
                SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END)
                as saldo
            ")
            ->value('saldo') ?? 0;

        // query data periode dengan filter type
        $query = CashFlow::whereBetween('date', [$startDate, $endDate]);
        
        if ($filterType) {
            $query->where('type', $filterType);
        }
        
        $cashflows = $query->orderBy('date', 'asc')->get();

        // running saldo (tetap pakai semua transaksi untuk akurasi saldo)
        $saldoBerjalan = $saldoAwal;
        
        // Untuk menampilkan saldo yang benar, kita perlu ambil semua transaksi
        $allTransactions = CashFlow::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();
        
        $saldoMap = [];
        foreach ($allTransactions as $trans) {
            if ($trans->type === 'in') {
                $saldoBerjalan += $trans->amount;
            } else {
                $saldoBerjalan -= $trans->amount;
            }
            $saldoMap[$trans->id] = $saldoBerjalan;
        }
        
        // Assign saldo ke cashflows yang sudah difilter
        foreach ($cashflows as $cash) {
            $cash->saldo = $saldoMap[$cash->id] ?? $saldoBerjalan;
        }

        // total (hanya dari data yang difilter)
        $totalMasuk = $cashflows->where('type', 'in')->sum('amount');
        $totalKeluar = $cashflows->where('type', 'out')->sum('amount');
        
        // saldo akhir (dari semua transaksi)
        $saldoAkhir = $saldoBerjalan;

        return view('admin.cashflow.index', compact(
            'cashflows',
            'months',
            'years',
            'month',
            'year',
            'totalMasuk',
            'totalKeluar',
            'saldoAkhir',
            'saldoAwal',
            'filterType'
        ));
    }

    public function print(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $filterType = $request->get('type'); // 'in', 'out', atau null

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = (clone $startDate)->endOfMonth();

        // saldo awal
        $saldoAwal = CashFlow::where('date', '<', $startDate)
            ->selectRaw("
                SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END) -
                SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END)
                as saldo
            ")
            ->value('saldo') ?? 0;

        // query dengan filter
        $query = CashFlow::whereBetween('date', [$startDate, $endDate]);
        
        if ($filterType) {
            $query->where('type', $filterType);
        }
        
        $cashflows = $query->orderBy('date', 'asc')->get();

        // hitung saldo berjalan dari semua transaksi
        $allTransactions = CashFlow::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();
        
        $saldoBerjalan = $saldoAwal;
        $saldoMap = [];
        foreach ($allTransactions as $trans) {
            if ($trans->type === 'in') {
                $saldoBerjalan += $trans->amount;
            } else {
                $saldoBerjalan -= $trans->amount;
            }
            $saldoMap[$trans->id] = $saldoBerjalan;
        }
        
        foreach ($cashflows as $cash) {
            $cash->saldo = $saldoMap[$cash->id] ?? $saldoBerjalan;
        }

        $totalMasuk = $cashflows->where('type', 'in')->sum('amount');
        $totalKeluar = $cashflows->where('type', 'out')->sum('amount');
        $saldoAkhir = $saldoBerjalan;

        $pdf = Pdf::loadView('admin.cashflow.print', compact(
            'cashflows',
            'month',
            'year',
            'totalMasuk',
            'totalKeluar',
            'saldoAkhir',
            'saldoAwal',
            'filterType'
        ));
        
        $pdf->setPaper('A4', 'landscape');
        
        $fileName = 'Laporan_Arus_Kas_' . $months[$month] . '_' . $year;
        if ($filterType == 'in') {
            $fileName .= '_Pemasukan_Saja';
        } elseif ($filterType == 'out') {
            $fileName .= '_Pengeluaran_Saja';
        }
        
        return $pdf->stream($fileName . '.pdf');
    }
}
