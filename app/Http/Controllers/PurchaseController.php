<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = Purchase::latest()->get();
        return view('admin.purchase.index', compact('purchases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::with('units.unit')->where('type', 'barang')->get();
        $suppliers = Supplier::all();

        return view('admin.purchase.create', compact('products', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $year = now()->format('Y');
            $month = now()->format('m');
            $lastNumber = Purchase::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(invoice_number, '_', -1) AS UNSIGNED)) as max_number")
                ->value('max_number');
            $nextNumber = ($lastNumber ?? 0) + 1;
            $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $invoiceNumber = "PI_{$year}_{$month}_{$formattedNumber}";

            $purchase = Purchase::create([
                'user_id' => Auth::id(),
                'supplier_id' => $request->supplier_id,
                'invoice_number' => $invoiceNumber,
                'total_amount' => $request->total_amount,
            ]);

            foreach ($request->items as $item) {
                $product = Product::with('units')->find($item['product_id']);

                $qty = $item['qty'] ?? 0;
                $price = $item['price'] ?? 0;

                $subtotal = $qty * $price;

                PurchaseItem::create([
                    'purchase_id' => (int) $purchase->id,
                    'product_id' => $item['product_id'],
                    'product_unit_id' => $item['product_unit_id'] ?? null,
                    'quantity' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $conversion = 1;

                if (!empty($item['product_unit_id'])) {
                    $unit = $product->units->find($item['product_unit_id']);

                    if ($unit) {
                        $conversion = $unit->conversi;
                    }
                }

                $newStock = $qty * $conversion;
                $newUnitPrice = $price / $conversion;

                $oldStock = $product->stok_barang;
                $oldPrice = $product->harga_beli;

                $totalStock = $oldStock + $newStock;

                if ($totalStock > 0) {
                    $averagePrice = (($oldStock * $oldPrice) + ($newStock * $newUnitPrice)) / $totalStock;

                    $product->update([
                        'harga_beli' => $averagePrice
                    ]);
                }

                $product->increment('stok_barang', $newStock);

                $stokSekarang = $product->stok_barang;

                // hitung minimal (20%)
                $minimal = ceil($stokSekarang * 0.2);

                // optional biar gak terlalu kecil
                $minimal = max(1, $minimal);

                $product->update([
                    'minimal_barang' => $minimal
                ]);

                StockMovement::create([
                    'date' => now(),
                    'product_id' => $product->id,
                    'type' => 'in',
                    'qty' => $newStock,
                    'reference' => $invoiceNumber,
                ]);
            }

            CashFlow::create([
                'user_id' => Auth::id(),
                'date' => now(),
                'type' => 'out',
                'category' => 'pengeluaran',
                'amount' => $request->total_amount,
                'description' => 'Pembelian barang pada ' . now()->format('d M Y') . ' (Invoice: ' . $invoiceNumber . ')',
            ]);

            DB::commit();
            toast('Pembelian ditambahkan','success');
            return redirect()->back();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th->getMessage());
        }               
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $purchases = Purchase::with(['items.product', 'items.productUnit.unit'])->findOrFail($id);
        $total = $purchases->total_amount;
        return view('admin.purchase.show', compact('purchases', 'total'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
