<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sale::latest()->get();
        return view('admin.sale.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::with(['prices', 'units.unit'])->get();

        return view('admin.sale.create', compact('products'));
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
            $lastNumber = Sale::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(invoice_number, '_', -1) AS UNSIGNED)) as max_number")
                ->value('max_number');
            $nextNumber = ($lastNumber ?? 0) + 1;
            $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $invoiceNumber = "SI_{$year}_{$month}_{$formattedNumber}";

            $sale = Sale::create([
                'user_id' => Auth::id(),
                'invoice_number' => $invoiceNumber,
                'total_amount' => $request->total_amount,
                'paid_amount' => $request->paid_amount,
                'payment_method' => $request->payment_method,
                'change_amount' => $request->paid_amount - $request->total_amount,
            ]);

            foreach ($request->items as $item) {
                $product = Product::with('recipes.material')->find($item['product_id']);

                $qty = $item['qty'];
                $price = $item['price'];
                $subtotal = $qty * $price;

                $costPrice = 0;

                if ($product->type === 'barang') {
                    $costPrice = $product->harga_beli;
                }

                if ($product->type === 'jasa') {
                    foreach ($product->recipes as $recipe) {
                        $material = Product::find($recipe->material_product);

                        $costPrice += $recipe->quantity * $material->harga_beli;
                    }
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'product_price_id' => $item['product_price_id'] ?? null,
                    'product_unit_id' => $item['product_unit_id'] ?? null,
                    'cost_price' => $costPrice ?? 0,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                if ($product->type === 'barang') {
                    $conversion = 1;

                    if (!empty($item['product_unit_id'])) {
                        $unit = $product->units->find($item['product_unit_id']);

                        if ($unit) {
                            $conversion = $unit->conversi;
                        }
                    }

                    $stockOut = $qty * $conversion;

                    if ($product->stok_barang < $stockOut) {
                        DB::rollBack();
                        alert()->warning('Peringatan','Stok tidak mencukupi');
                        return redirect()->back();
                    }

                    $product->decrement('stok_barang', $stockOut);

                    StockMovement::create([
                        'date' => now(),
                        'product_id' => $product->id,
                        'type' => 'out',
                        'qty' => $stockOut,
                        'reference' => $invoiceNumber,
                    ]);
                }

                if ($product->type == 'jasa') {
                    foreach ($product->recipes as $recipe) {
                        // dd($recipe->material);
                        if ($recipe->material) {

                            $usedQty = $recipe->quantity * $qty;

                            $recipe->material->decrement('stok_barang', $usedQty);

                            StockMovement::create([
                                'date' => now(),
                                'product_id' => $recipe->material->id,
                                'type' => 'out',
                                'qty' => $usedQty,
                                'reference' => $invoiceNumber,
                            ]);
                        }
                    }
                }
            }

            CashFlow::create([
                'user_id' => Auth::id(),
                'date' => now(),
                'type' => 'in',
                'category' => 'pendapatan',
                'amount' => $request->total_amount,
                'description' => 'Penjualan barang pada ' . now()->format('d M Y') . ' (Invoice: ' . $invoiceNumber . ')',
            ]);

            DB::commit();
            toast('Penjualan ditambahkan','success');
            return redirect()->back();
        } catch (\Throwable $th) {
            dd($th->getMessage());
            //throw $th;
        }
    }

    /**
     * Print invoice
     */
    public function printInvoice($id)
    {
        $sale = Sale::with(['items.product', 'user'])->findOrFail($id);
        return view('admin.sale.print', compact('sale'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sale::with(['items.product', 'items.productUnit', 'items.productPrice'])->findOrFail($id);
        return view('admin.sale.show', compact('sale'));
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
