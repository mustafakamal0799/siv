<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CashFlow;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function penjualan(Request $request)
    {
        $mode = $request->mode ?? 'invoice';
        
        if ($mode == 'invoice') {
            // Mode per invoice
            $invoices = Sale::with(['items.product'])
                ->when($request->start_date, function($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                })
                ->when($request->end_date, function($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                })
                ->when($request->type, function($q) use ($request) {
                    $q->whereHas('items.product', function($sq) use ($request) {
                        $sq->where('type', $request->type);
                    });
                })
                ->latest()
                ->get();
            
            $total = $invoices->sum('total_amount');
            
            return view('admin.reports.penjualan', compact('invoices', 'total', 'mode'));
        } else {
            // Mode per item
            $query = SaleItem::with(['product', 'sale']);
            
            if ($request->start_date) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                });
            }
            
            if ($request->end_date) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                });
            }
            
            if ($request->type) {
                $query->whereHas('product', function ($q) use ($request) {
                    $q->where('type', $request->type);
                });
            }
            
            $items = $query->latest()->get();
            $total = $items->sum('subtotal');
            
            return view('admin.reports.penjualan', compact('items', 'total', 'mode'));
        }
    }

    public function printPenjualan(Request $request)
    {
        // Sama seperti method penjualan, tapi return view print
        $mode = $request->mode ?? 'invoice';
        
        if ($mode == 'invoice') {
            $invoices = Sale::with(['items.product'])
                ->when($request->start_date, function($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                })
                ->when($request->end_date, function($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                })
                ->when($request->type, function($q) use ($request) {
                    $q->whereHas('items.product', function($sq) use ($request) {
                        $sq->where('type', $request->type);
                    });
                })
                ->latest()
                ->get();
            
            $total = $invoices->sum('total_amount');
            
            return view('admin.reports.print.penjualan', compact('invoices', 'total', 'mode'));
        } else {
            $query = SaleItem::with(['product', 'sale']);
            
            if ($request->start_date) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                });
            }
            
            if ($request->end_date) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                });
            }
            
            if ($request->type) {
                $query->whereHas('product', function ($q) use ($request) {
                    $q->where('type', $request->type);
                });
            }
            
            $items = $query->latest()->get();
            $total = $items->sum('subtotal');
            
            return view('admin.reports.print.penjualan', compact('items', 'total', 'mode'));
        }
    }

    public function pembelian(Request $request)
    {
        $query = PurchaseItem::with(['product', 'purchase']);
        
        // Filter tanggal
        if ($request->start_date) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->start_date);
            });
        }
        if ($request->end_date) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->end_date);
            });
        }

        // Mode: 'invoice' atau 'item' (default item)
        $mode = $request->mode ?? 'item';
        
        if ($mode == 'invoice') {
            // Ambil data per invoice
            $invoices = Purchase::with('items.product')
                ->whereHas('items', function($q) use ($request) {
                    // Apply filter yang sama
                    if ($request->start_date) {
                        $q->whereHas('purchase', function($sq) use ($request) {
                            $sq->whereDate('created_at', '>=', $request->start_date);
                        });
                    }
                    if ($request->end_date) {
                        $q->whereHas('purchase', function($sq) use ($request) {
                            $sq->whereDate('created_at', '<=', $request->end_date);
                        });
                    }
                })
                ->latest()
                ->get();
            
            $total = $invoices->sum('total_amount');
            
            return view('admin.reports.pembelian', compact('invoices', 'total', 'mode'));
        } else {
            // Mode item (seperti sebelumnya)
            $items = $query->latest()->get();
            $total = $items->sum('subtotal');
            
            return view('admin.reports.pembelian', compact('items', 'total', 'mode'));
        }
    }

    public function printPembelian(Request $request)
    {
        $query = PurchaseItem::with(['product', 'purchase']);
        
        if ($request->start_date) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->start_date);
            });
        }
        if ($request->end_date) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->end_date);
            });
        }

        $mode = $request->mode ?? 'invoice';
        
        if ($mode == 'invoice') {
            $invoices = Purchase::with(['items.product'])
                ->when($request->start_date, function($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                })
                ->when($request->end_date, function($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                })
                ->latest()
                ->get();
            
            $total = $invoices->sum('total_amount');
            
            return view('admin.reports.print.pembelian', compact('invoices', 'total', 'mode'));
        } else {
            $items = $query->latest()->get();
            $total = $items->sum('subtotal');
            
            return view('admin.reports.print.pembelian', compact('items', 'total', 'mode'));
        }
    }

    public function labaRugi(Request $request)
    {
        // Filter bulan dan tahun
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        
        // Data untuk filter
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $years = range(2020, Carbon::now()->year);

        $items = SaleItem::whereHas('sale', function($query) use ($month, $year) {
            $query->whereMonth('created_at', $month)
                ->whereYear('created_at', $year);
                })->get();
        
        $totalPenjualan = $items->sum('subtotal');

        $hpp = $items->sum(function ($item) {
            return $item->qty * $item->cost_price;
        });

        $labaKotor = $totalPenjualan - $hpp;

        $expense = CashFlow::where('type', 'out')
            ->whereIn('category', ['operational', 'sewa', 'listrik', 'pdam', 'transportasi', 'gaji'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('amount');

        $income = CashFlow::where('type', 'in')
            ->whereNotIn('category', ['modal', 'pendapatan'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('amount');

        $labaBersih = $labaKotor + $income - $expense;

        $chartData = $this->getChartData($year);

        return view('admin.reports.labaRugi', compact(
            'month',
            'year',
            'months',
            'years',
            'totalPenjualan',
            'hpp',
            'income',
            'expense',
            'labaKotor',
            'labaBersih',
            'chartData',
        ));
    }

    private function getChartData($year)
    {
        $data = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $sales = Sale::whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->sum('total_amount');

            $hpp = SaleItem::whereHas('sale', function($query) use ($year, $i) {
                    $query->whereMonth('created_at', $i)
                        ->whereYear('created_at', $year);
                        })->get()->sum(function ($item) {
                                            return $item->qty * $item->cost_price;
                                        });

            $expense = CashFlow::where('type', 'out')
                ->whereIn('category', ['operational', 'sewa', 'listrik', 'pdam', 'transportasi', 'gaji'])
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->sum('amount');

            $expenseDetails = CashFlow::where('type', 'out')
                ->whereIn('category', ['operational', 'sewa', 'listrik', 'pdam', 'transportasi', 'gaji'])
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->selectRaw('category, SUM(amount) as total')
                ->groupBy('category')
                ->get();

            $income = CashFlow::where('type', 'in')
                ->whereNotIn('category', ['modal', 'pendapatan'])
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->sum('amount');

            $data[] = [
                'month' => $i,
                'sales' => $sales,
                'hpp' => $hpp,
                'income' => $income,
                'expense' => $expense,
                'gross_profit' => $sales - $hpp,
                'net_profit' => ($sales - $hpp) - ($expense) + $income,
                'expense_details' => $expenseDetails,
            ];
        }

        return $data;
    }

    public function stok(Request $request)
    {
        $query = Product::query();
        
        // Filter tipe
        if ($request->type && $request->type != 'all') {
            $query->where('type', $request->type);
        }
        
        $products = $query->get();
        
        // Hitung stok hanya untuk tipe 'barang'
        $barangOnly = $products->where('type', 'barang');
        
        $totalBarang = $barangOnly->count();
        $habis = $barangOnly->where('stok_barang', 0)->count();
        $menipis = $barangOnly->filter(function ($p) {
                        return $p->stok_barang > 0 &&
                            $p->stok_barang <= $p->minimal_barang;
                    })->count();
        
        // Total jasa (tidak punya stok)
        $totalJasa = $products->where('type', 'jasa')->count();

        return view('admin.reports.stok', compact('products', 'totalBarang', 'habis', 'menipis', 'totalJasa'));
    }

    public function printStok(Request $request)
    {
        $query = Product::query();
        
        if ($request->type && $request->type != 'all') {
            $query->where('type', $request->type);
        }
        
        $products = $query->get();
        
        $barangOnly = $products->where('type', 'barang');
        $habis = $barangOnly->where('stok_barang', 0)->count();
        $menipis = $barangOnly->where('stok_barang', '<=', 'minimal_barang')
                            ->where('stok_barang', '>', 0)
                            ->count();
        $totalJasa = $products->where('type', 'jasa')->count();

        return view('admin.reports.print.stok', compact('products', 'habis', 'menipis', 'totalJasa'));
    }

    public function kartuStok($product_id)
    {
        $product = Product::findOrFail($product_id);
        $movements = StockMovement::where('product_id', $product_id)->orderBy('date')->get();
        $saldo = 0;
        foreach ($movements as $m) {
            if ($m->type == 'in') { $saldo += $m->qty; } 
            else { $saldo -= $m->qty; }
            $m->saldo = $saldo;
        }
        return view('admin.reports.kartuStok', compact('product', 'movements'));
    }

    public function printKartuStok($product_id)
    {
        $product = Product::findOrFail($product_id);
        $movements = StockMovement::where('product_id', $product_id)->orderBy('date')->get();
        $saldo = 0;
        foreach ($movements as $m) {
            if ($m->type == 'in') { $saldo += $m->qty; } 
            else { $saldo -= $m->qty; }
            $m->saldo = $saldo;
        }
        return view('admin.reports.print.kartuStok', compact('product', 'movements'));
    }

    public function laporan(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $data = Attendance::with(['user'])
            ->when($start && $end, function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.reports.attendance', compact('data', 'start', 'end'));
    }

    
    public function cetak(Request $request)
    {
        // Ambil parameter filter jika ada
        $start = $request->get('start_date', date('Y-m-01'));
        $end = $request->get('end_date', date('Y-m-d'));
        
        $data = Attendance::with('user')
            ->whereBetween('tanggal', [$start, $end])
            ->orderBy('tanggal', 'desc')
            ->get();
        
        $pdf = Pdf::loadView('admin.reports.print.attendance', compact('data', 'start', 'end'));
        
        // Set paper size
        $pdf->setPaper('A4', 'portrait');
        
        // Stream ke browser
        return $pdf->stream('Laporan_Absensi_' . $start . '_sampai_' . $end . '.pdf');
    }

    public function print(Request $request)
    {
        // Ambil parameter filter jika ada
        $start = $request->get('start_date', date('Y-m-01'));
        $end = $request->get('end_date', date('Y-m-d'));
        
        $data = Attendance::with('user')
            ->whereBetween('tanggal', [$start, $end])
            ->orderBy('tanggal', 'desc')
            ->get();
        
        return view('admin.reports.print.attendance', compact('data', 'start', 'end'));
    }

    public function income(Request $request) 
    {
        $query = CashFlow::with('user')->where('type', 'in');

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $user_id = $request->user_id;

        if ($start_date && $end_date) {
            $query->whereBetween('date', [$start_date, $end_date]);
        }
        
        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        $cashIncome = $query->latest()->get();
        
        // Ambil semua user untuk filter dropdown
        $users = User::all(); // atau sesuai model user Anda

        return view('admin.reports.income', compact('cashIncome', 'users'));
    }

    // METHOD UNTUK PRINT (langsung dari browser)
    public function incomePrint(Request $request) 
    {
        $query = CashFlow::with('user')->where('type', 'in');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $cashIncome = $query->latest()->get();
        $selectedUser = $request->user_id ? User::find($request->user_id) : null;

        return view('admin.reports.print.income_print', compact('cashIncome', 'selectedUser'), [
            'isPdf' => false,
        ]);
    }

    // METHOD UNTUK PDF (pakai DOMPDF)
    public function incomePdf(Request $request) 
    {
        $query = CashFlow::with('user')->where('type', 'in');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $cashIncome = $query->latest()->get();
        $selectedUser = $request->user_id ? User::find($request->user_id) : null;

        $pdf = Pdf::loadView('admin.reports.print.income_print', compact('cashIncome', 'selectedUser'), [
            'isPdf' => true,
        ]);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_pendapatan_' . date('Y-m-d') . '.pdf');
        // atau return $pdf->stream() untuk preview di browser
    }

    private function getExpanse(Request $request)
    {
        $query = CashFlow::with('user')->where('type', 'out');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        return $query->latest()->get();
    }

    public function expanse(Request $request)
    {
        $cashExpense = $this->getExpanse($request);
        $users = User::all();
        return view('admin.reports.expanse',compact('cashExpense', 'users'));
    }

    // METHOD UNTUK PRINT (langsung dari browser)
    public function expansePrint(Request $request) 
    {
        $cashExpense = $this->getExpanse($request);
        $selectedUser = $request->user_id ? User::find($request->user_id) : null;

        return view('admin.reports.print.expanse_print', compact('cashExpense', 'selectedUser'), [
            'isPdf' => false,
        ]);
    }

    // METHOD UNTUK PDF (pakai DOMPDF)
    public function expansePdf(Request $request) 
    {
        $cashExpense = $this->getExpanse($request);
        $selectedUser = $request->user_id ? User::find($request->user_id) : null;

        $pdf = Pdf::loadView('admin.reports.print.expanse_print', compact('cashExpense', 'selectedUser'), [
            'isPdf' => true,
        ]);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_pendapatan_' . date('Y-m-d') . '.pdf');
        // atau return $pdf->stream() untuk preview di browser
    }
}
