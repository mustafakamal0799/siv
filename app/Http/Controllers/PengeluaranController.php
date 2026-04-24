<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengeluaranController extends Controller
{
    public function index() 
    {
        $cashExpense = CashFlow::where('type', 'out')->whereIn('category', ['operational', 'listrik', 'pdam', 'sewa'])->get();
        return view('admin.pengeluaran.index', compact('cashExpense'));
    }

    public function create () 
    {
        return view('admin.pengeluaran.create');
    }

    public function store(Request $request) 
    {
        CashFlow::create([
            'user_id' => Auth::id(),
            'date' => now(),
            'type' => 'out',
            'category' => $request->category,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        toast('Berhasil menambahkan pengeluaran', 'success');
        return redirect()->back();
    }

    public function edit($id) 
    {
        
    }

    public function update(Request $request, $id) 
    {
        
    }

    public function destroy ($id) 
    {
        
    }

    public function print($id)
    {
        $expense = CashFlow::findOrFail($id);
        return view('admin.pengeluaran.print', compact('expense'));
    }
}
