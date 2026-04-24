<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductUnit;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public function index (Request $request) 
    {
        $query = Product::query();

        // 🔍 search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            });
        }

        // 🎯 filter type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // 📌 filter status
        if ($request->status !== null && $request->status !== '') {
            $query->where('suspended', $request->status);
        }

        $products = $query->orderBy('nama_barang', 'asc')->paginate(10);

        return view('admin.produk.index', compact('products'));

    }

    public function create() 
    {
        $units = Unit::where('suspended', false)->get();
        return view('admin.produk.tambah', compact('units'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $lastKode = Product::max('kode_barang');
            $nextNumber = $lastKode ? ((int)$lastKode + 1) : 1;
            $kode = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            $products = Product::create([
                'nama_barang' => $request->nama_barang,
                'kode_barang' => $kode,
                'unit_id' => $request->unitIds ?? null,
                'type' => $request->type,
            ]);

            if ($request->type === 'barang') {
                foreach ($request->unit_id as $key => $unitId) {
                    ProductUnit::create([
                        'product_id' => $products->id,
                        'unit_id' => $unitId,
                        'conversi' => $request->conversi[$key],
                        'price' => $request->price[$key],
                    ]);
                }
            }

            if ($request->type === 'jasa') {
                foreach ($request->name as $key => $name) {
                    ProductPrice::create([
                        'product_id' => $products->id,
                        'name' => $name,
                        'price' => $request->service_price[$key],
                    ]);
                }
            }
            DB::commit();
            toast('Berhasil ditambahkan','success');
            return redirect()->back();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th->getMessage());
        }
    }

    public function edit($id) 
    {
        $products = Product::with([
            'prices',
            'recipes.material',
            'units.unit'
        ])->findOrFail($id);
        $units = Unit::where('suspended', false)->get();
        $materials = Product::where('type', 'barang')->get();

        return view('admin.produk.edit', compact('products', 'materials', 'units'));
    }

    public function update(Request $request, $id) 
    {
        DB::beginTransaction();

        try {
            $product = Product::findOrFail($id);

            $foto = $product->foto_barang;
            if($request->hasFile('foto_barang')){
                if ($foto && Storage::disk('public')->exists($foto)) {
                    Storage::disk('public')->delete($foto);
                }

                $foto = $request->file('foto_barang')->store('products', 'public');
            }

            $product->update([
                'nama_barang' => $request->nama_barang,
                'foto_barang' => $foto,
                'unit_id' => $request->unitIds,
            ]);

            if ($request->type === 'barang') {
                $product->units()->delete();
                foreach ($request->unit_id as $key => $unitId) {
                    $product->units()->create([
                        'unit_id' => $unitId,
                        'conversi' => $request->conversi[$key],
                        'price' => $request->price[$key],
                    ]);
                }
            }
            
            if ($request->type === 'jasa') {
                $product->prices()->delete();
                foreach ($request->name as $key => $name) {
                    $product->prices()->create([
                        'name' => $name,
                        'price' => $request->service_price[$key],
                    ]);
                }
            }

            $product->recipes()->delete();
            if ($request->material_product){
                foreach ($request->material_product as $key => $material) {
                    $product->recipes()->create([
                        'material_product' => $material,
                        'quantity' => $request->quantity[$key],
                    ]);
                }
            }

            // dd($request->all());
            DB::commit();
            toast('Berhasil diubah','success');
            return redirect()->back();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th->getMessage());
        }
    }

    public function destroy($id) 
    {
            $products = Product::findOrFail($id);
    
            if ($products->foto_barang && Storage::exists($products->foto_barang)) {
                Storage::delete($products->foto_barang);
            }
            $products->delete();
            alert()->success('Berhasil','Barang telah dihapus');
            return redirect('/product');
        }

    public function show($id) 
    {
        $product = Product::with('stockMovements')->findOrFail($id);
        // dd($product);
        return view('admin.produk.show', compact('product'));
    }

    public function cetakProduct() 
    {
        $products = Product::all();
        return view('admin.produk.cetak', compact('products'));
    }
}
