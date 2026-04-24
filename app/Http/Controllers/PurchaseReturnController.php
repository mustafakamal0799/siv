<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseReturn::with(['purchase', 'purchase.supplier']);

        // filter tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $returns = $query->latest()->get();
        // dd($returns);

        return view('admin.purchase.retur.index', compact('returns'));
    }

    public function create($id)
    {
        $purchase = Purchase::with('items.product.units')->findOrFail($id);

        // hitung sisa retur
        foreach ($purchase->items as $item) {
            $returned = PurchaseReturnItem::where('product_id', $item->product_id)
                ->whereHas('purchaseReturn', function ($q) use ($purchase) {
                    $q->where('purchase_id', $purchase->id);
                })
                ->sum('qty');

            $item->qty_sisa = $item->quantity - $returned;
        }

        return view('admin.purchase.retur.create', compact('purchase'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $return = PurchaseReturn::create([
                'purchase_id' => $request->purchase_id,
                'date' => now(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                if (empty($item['qty_return']) || $item['qty_return'] <= 0) {
                    continue;
                }

                if ($item['qty_return'] > $item['qty_beli']) {
                    toast('Qty retur melebihi pembelian','warning');
                    throw new \Exception('Qty retur melebihi pembelian');
                }

                $product = Product::with('units')->find($item['product_id']);

                // 🔥 KONVERSI UNIT
                $conversion = 1;

                if (!empty($item['product_unit_id'])) {
                    $unit = $product->units->find($item['product_unit_id']);
                    if ($unit) {
                        $conversion = $unit->conversi;
                    }
                }

                $stockOut = $item['qty_return'] * $conversion;
                $subtotal = $item['qty_return'] * $item['price'];

                // simpan item
                PurchaseReturnItem::create([
                    'purchase_return_id' => $return->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty_return'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal,
                ]);

                // kurangi stok
                $product->decrement('stok_barang', $stockOut);

                // stock movement
                StockMovement::create([
                    'date' => now(),
                    'product_id' => $product->id,
                    'type' => 'out',
                    'qty' => $stockOut,
                    'reference' => 'RETUR-' . $return->id,
                ]);

                $total += $subtotal;
            }

            $return->update(['total' => $total]);

            // 🔥 CASHFLOW
            if ($request->refund == 1) {
                CashFlow::create([
                    'user_id' => auth()->id(),
                    'date' => now(),
                    'type' => 'in',
                    'category' => 'retur_pembelian',
                    'amount' => $total,
                    'description' => 'Refund retur pembelian #' . $return->id,
                ]);
            }

            DB::commit();
            toast('Retur berhasil','success');
            return redirect()->route('purchases.index');

        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }
}