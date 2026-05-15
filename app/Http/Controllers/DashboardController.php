<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        // ========== DATA YANG SUDAH ADA ==========
        $totalProduct = Product::where('type', 'barang')->count();
        $stokReady = Product::sum('stok_barang');
        $stokHabis = Product::where('stok_barang', 0)->where('type', 'barang')->count();
        $stokMenipis = Product::where('stok_barang', '<=', 'minimal_stok')->where('type', 'barang')->count();

        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        $incomeToday = CashFlow::where('type', 'in')->whereDate('created_at', $today)->sum('amount');
        $incomeMonth = CashFlow::where('type', 'in')->whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->sum('amount');
        $expense = CashFlow::where('type', 'out')->sum('amount');
        $saldo = $incomeMonth - $expense;

        $saleLatest = Sale::latest()->take(5)->get();
        $purchaseLatest = Purchase::latest()->take(5)->get();

        // ========== DATA GRAFIK 1: PENJUALAN 7 HARI TERAKHIR ==========
        $salesChartLabels = [];
        $salesChartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChartLabels[] = $date->format('d/m');
            
            $totalSale = Sale::whereDate('created_at', $date)->sum('total_amount');
            $salesChartData[] = (int) $totalSale;
        }

        // ========== DATA GRAFIK 2: PENDAPATAN VS PENGELUARAN 6 BULAN TERAKHIR ==========
        $monthLabels = [];
        $incomeChartData = [];
        $expenseChartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthLabels[] = $month->format('M Y');
            
            // Pendapatan bulan tersebut
            $monthIncome = CashFlow::where('type', 'in')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            $incomeChartData[] = (int) $monthIncome;
            
            // Pengeluaran bulan tersebut
            $monthExpense = CashFlow::where('type', 'out')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            $expenseChartData[] = (int) $monthExpense;
        }

        // ========== DATA GRAFIK 3: TOP 5 PRODUK TERLARIS ==========
        $topProducts = SaleItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_terjual', 'DESC')
            ->limit(5)
            ->get();

        $topProductNames = [];
        $topProductSales = [];

        foreach ($topProducts as $item) {
            $topProductNames[] = $item->product->nama_barang ?? 'Produk';
            $topProductSales[] = (int) $item->total_terjual;
        }

        // ========== DATA GRAFIK 4: STOK MENIPIS (TOP 5) ==========
        $lowStockProducts = Product::where('stok_barang', '<=', 'minimal_barang')->where('type', 'barang')
            ->orderByRaw('stok_barang / minimal_barang ASC')
            ->limit(5)
            ->get();

        $lowStockNames = [];
        $lowStockCurrent = [];
        $lowStockMinimal = [];

        foreach ($lowStockProducts as $product) {
            $lowStockNames[] = $product->nama_barang;
            $lowStockCurrent[] = (int) $product->stok_barang;
            $lowStockMinimal[] = (int) $product->minimal_stok;
        }

        // ========== DATA TAMBAHAN: PERSENTASE KENAIKAN OMSET ==========
        $lastMonth = Carbon::now()->subMonth();
        $incomeLastMonth = CashFlow::where('type', 'in')
            ->whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->sum('amount');

        $percentageIncrease = 0;
        if ($incomeLastMonth > 0) {
            $percentageIncrease = (($incomeMonth - $incomeLastMonth) / $incomeLastMonth) * 100;
        }

        // ========== DATA TAMBAHAN: RATA-RATA PENJUALAN PER HARI BULAN INI ==========
        $daysInMonth = Carbon::now()->daysInMonth;
        $avgDailySales = $daysInMonth > 0 ? $incomeMonth / $daysInMonth : 0;

        return view('admin.dashboard', compact(
            'totalProduct',
            'stokReady',
            'stokHabis',
            'incomeMonth',
            'incomeToday',
            'expense',
            'saldo',
            'stokMenipis',
            'saleLatest',
            'purchaseLatest',
            'lowStockProducts',
            // Data grafik
            'salesChartLabels',
            'salesChartData',
            'monthLabels',
            'incomeChartData',
            'expenseChartData',
            'topProductNames',
            'topProductSales',
            'lowStockNames',
            'lowStockCurrent',
            'lowStockMinimal',
            // Data tambahan
            'percentageIncrease',
            'avgDailySales',
            'incomeLastMonth'
        ));
    }
}
