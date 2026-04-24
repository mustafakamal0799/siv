<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CashFlowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GajiKaryawanController;
use App\Http\Controllers\GeneratePredectionController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LabaRugiController;
use App\Http\Controllers\LaporanBulananController;
use App\Http\Controllers\LaporanHarianController;
use App\Http\Controllers\LaporanTahunanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PendapatanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShiftEmployeeController;
use App\Http\Controllers\StockPredictionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/', [LoginController::class, 'authentication']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    // Position
    Route::get('/jabatan', [PositionController::class, 'index']);
    Route::post('/jabatan-add', [PositionController::class, 'store']);
    Route::put('/jabatan-edit/{id}', [PositionController::class, 'edit']);
    Route::put('/jabatan/{id}', [PositionController::class, 'update']);
    Route::delete('/jabatan-delete/{id}', [PositionController::class, 'destroy']);

    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/karyawan/{id}', [KaryawanController::class, 'detail'])->name('karyawan.detail');
    Route::get('/karyawan/{id}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

    //Gaji
    Route::get('/gaji', [GajiKaryawanController::class, 'index']);
    Route::get('/gaji-create', [GajiKaryawanController::class, 'create']);
    Route::post('/gaji-store', [GajiKaryawanController::class, 'store']);
    Route::get('/gaji-edit/{id}', [GajiKaryawanController::class, 'edit']);
    Route::put('/gaji-update/{id}', [GajiKaryawanController::class, 'update']);
    Route::get('report-gaji', [GajiKaryawanController::class, 'reportGaji']);
    Route::get('report-gaji-detail/{id}', [GajiKaryawanController::class, 'showDetail']);
    Route::get('/cetak-slip-gaji/{id}', [GajiKaryawanController::class, 'cetakSlipGaji']);
    Route::get('/cetak-gaji', [GajiKaryawanController::class, 'cetakGaji']);


    //Produk
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/product-create', [ProductController::class, 'create']);
    Route::get('/product-edit/{id}', [ProductController::class, 'edit']);
    Route::post('/product-store', [ProductController::class, 'store']);
    Route::put('/product-update/{id}', [ProductController::class, 'update']);
    Route::delete('/product-delete/{id}', [ProductController::class, 'destroy']);
    Route::get('/list-pembelian', [ProductController::class, 'listPembelian']);
    Route::get('/cetak-product', [ProductController::class, 'cetakProduct']);


    //Pendapatan
    Route::resource('/pendapatan', PendapatanController::class);

    //Pengeluaran
    Route::get('/pengeluaran', [PengeluaranController::class, 'index']);
    Route::get('/pengeluaran-create', [PengeluaranController::class, 'create']);
    Route::get('/pengeluaran-edit/{id}', [PengeluaranController::class, 'edit']);
    Route::put('/pengeluaran-update/{id}', [PengeluaranController::class, 'update']);
    Route::post('/pengeluaran-store', [PengeluaranController::class, 'store']);
    Route::delete('/pengeluaran-delete/{id}', [PengeluaranController::class, 'destroy']);
    Route::get('/cetak-pengeluaran', [PengeluaranController::class, 'cetakPengeluaran']);

    //Laporan Harian
    Route::get('/laporan-harian', [LaporanHarianController::class, 'index']);
    Route::get('/generate-laporan-harian', [LaporanHarianController::class, 'generateLaporanHarian']);
    Route::get('/generate-laporan-seluruh', [LaporanHarianController::class, 'generateSeluruh']);
    Route::get('/laporan-detailL/{id}', [LaporanHarianController::class, 'detailL']);
    Route::get('/cetak-laporan', [LaporanHarianController::class,'cetakLaporanHarian']);

    //Laporan Bulanan
    Route::get('/laporan-bulanan', [LaporanBulananController::class, 'index']);
    Route::get('/laporan-bulanan-detail/{id}', [LaporanBulananController::class, 'detail']);
    Route::get('/laporan-bulanan-generate', [LaporanBulananController::class, 'generateLaporanBulanan']);
    Route::get('/laporan-bulanan-refresh', [LaporanBulananController::class, 'refresh']);
    Route::get('/cetak-laporan-bulanan', [LaporanBulananController::class,'cetakLaporanBulanan']);

    //Laporan Tahunan
    Route::get('/laporan-tahunan', [LaporanTahunanController::class, 'index']);
    Route::get('/laporan-tahunan-detail/{id}', [LaporanTahunanController::class, 'detail']);
    Route::get('/laporan-tahunan-generate', [LaporanTahunanController::class, 'generateLaporanTahunan']);
    Route::get('/laporan-tahunan-refresh', [LaporanTahunanController::class, 'refresh']);
    Route::get('/cetak-laporan-tahunan', [LaporanTahunanController::class, 'cetakLaporanTahunan']);

    //Laba - Rugi
    Route::get('/laba-rugi', [LabaRugiController::class, 'labaRugi']);
    Route::get('/cetak-laba-rugi', [LabaRugiController::class, 'cetakLabaRugi'])->name('cetak-laba-rugi');
    Route::get('/export-laba-rugi', [LabaRugiController::class, 'exportPdf'])->name('export-laba-rugi');

    //Supplier 
    Route::get('/supplier', [SupplierController::class, 'index']);
    Route::get('/supplier-create', [SupplierController::class, 'create']);
    Route::post('/supplier-store', [SupplierController::class, 'store']);
    Route::get('/supplier-edit/{id}', [SupplierController::class, 'edit']);
    Route::put('/supplier-update/{id}', [SupplierController::class, 'update']);
    Route::delete('/supplier-delete/{id}', [SupplierController::class, 'destroy']);

    //order
    Route::get('/order', [OrderController::class, 'index']);
    Route::get('/order-create', [OrderController::class, 'create']);
    Route::post('/order-store', [OrderController::class, 'store']);
    Route::get('/order-edit/{id}', [OrderController::class, 'edit']);
    Route::put('/order-update/{id}', [OrderController::class, 'update']);
    Route::delete('/order-delete/{id}', [OrderController::class, 'destroy']);
    Route::get('/order-print', [OrderController::class, 'print']);


    //Prediksi
    Route::get('/predictions', [StockPredictionController::class, 'index']);
    Route::get('/generatePredectiont', [GeneratePredectionController::class, 'generateStockPredictions']);

    Route::resource('shifts', ShiftController::class);
    Route::resource('shift-employees', ShiftEmployeeController::class);
    Route::post('shift-employees/bulk', [ShiftEmployeeController::class, 'bulkStore'])->name('shift-employees.bulkStore');

    Route::get('/absen', [AttendanceController::class, 'index'])->name('absen.index');
    Route::post('/absen/masuk', [AttendanceController::class, 'checkIn'])->name('absen.masuk');
    Route::post('/absen/keluar', [AttendanceController::class, 'checkOut'])->name('absen.keluar');
    Route::get('/absensi/laporan', [AttendanceController::class, 'report'])->name('absensi.report');


    // Payroll
    Route::prefix('payroll')->group(function () {
        Route::get('/proses', [PayrollController::class, 'prosesGaji'])->name('payroll.proses');
        Route::post('/bayar', [PayrollController::class, 'bayarGaji'])->name('payroll.bayar');
        Route::post('/bayar-semua', [PayrollController::class, 'bayarSemua'])->name('payroll.bayar-semua');
        Route::get('/', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/laporan', [PayrollController::class, 'laporan'])->name('payroll.laporan');
        Route::get('/cetak-laporan', [PayrollController::class, 'cetakLaporan'])->name('payroll.cetak-laporan');
    });

    Route::resource('/purchases', PurchaseController::class);
    Route::get('/purchase-return/{purchase}', [PurchaseReturnController::class, 'create'])->name('purchase-return.create');
    Route::post('/purchase-return', [PurchaseReturnController::class, 'store'])->name('purchase-return.store');
    Route::get('/purchase-return', [PurchaseReturnController::class, 'index'])->name('purchase-return.index');


    Route::resource('/sales', SaleController::class);
    Route::get('/sales/{id}/print', [SaleController::class, 'printInvoice'])->name('sales.print');
    Route::resource('/units', UnitController::class);
    Route::resource('/pengeluaran', PengeluaranController::class);
    Route::get('/pengeluaran/{id}/print', [PengeluaranController::class, 'print'])->name('pengeluaran.print');
    Route::get('pendapatan/print/{id}', [PendapatanController::class, 'print'])->name('pendapatan.print');

    Route::get('/cash', [CashFlowController::class, 'index'])->name('cash.index');
    Route::get('/cash/print', [CashFlowController::class, 'print'])->name('cash.print');
    Route::get('/laporan/penjualan', [ReportController::class, 'penjualan'])->name('report.penjualan');
    Route::get('/laporan/laba-rugi', [ReportController::class, 'labaRugi'])->name('report.labaRugi');
    Route::get('/laporan/pembelian', [ReportController::class, 'pembelian'])->name('report.pembelian');
    Route::get('/laporan/pembelian/print', [ReportController::class, 'printPembelian'])->name('report.pembelian.print');
    Route::get('/laporan/penjualan/print', [ReportController::class, 'printPenjualan'])->name('report.penjualan.print');
    Route::get('/laporan/stok', [ReportController::class, 'stok'])->name('report.stok');
    Route::get('/laporan/stok/print', [ReportController::class, 'printStok'])->name('report.stok.print');
    Route::get('/laporan/kartu-stok/{id}', [ReportController::class, 'kartuStok'])->name('report.kartuStok');
    Route::get('/laporan/kartu-stok/print/{id}', [ReportController::class, 'printKartuStok'])->name('report.kartuStok.print');
    Route::get('/laporan/absensi', [ReportController::class, 'laporan'])->name('report.absensi');
    Route::get('/laporan/absensi/pdf', [ReportController::class, 'cetak'])->name('report.absensi.pdf');
    Route::get('/laporan/absensi/print', [ReportController::class, 'print'])->name('report.absensi.print');
    Route::get('/laporan/pendapatan', [ReportController::class, 'income'])->name('report.income');
    Route::get('/laporan/pendapatan', [ReportController::class, 'income'])->name('report.income');
    Route::get('/laporan/pendapatan/print', [ReportController::class, 'incomePrint'])->name('report.income.print');
    Route::get('/laporan/pendapatan/export', [ReportController::class, 'incomePdf'])->name('report.income.export');
    Route::get('/laporan/pengeluaran', [ReportController::class, 'expanse'])->name('report.expense');
    Route::get('/laporan/pengeluaran/print', [ReportController::class, 'expansePrint'])->name('report.expense.print');
    Route::get('/laporan/pengeluaran/export', [ReportController::class, 'expansePdf'])->name('report.expense.export');
});



