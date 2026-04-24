<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendapatanController extends Controller
{
    public function index() 
    {
        $cashIncome = CashFlow::where('type', 'in')
            ->whereIn('category', ['modal', 'bonus', 'komisi', 'pendapatan_lainnya'])
            ->latest()
            ->get();
        return view('admin.pendapatan.index', compact('cashIncome'));
    }

    public function create() 
    {
        return view('admin.pendapatan.create');
    }

    public function store(Request $request) 
    {
        $request->validate([
            'category'      => 'required|in:modal,bonus,komisi,pendapatan_lainnya',
            'amount'        => 'required|numeric|min:1000',
            'description'   => 'nullable|string|max:500',
        ]);

        CashFlow::create([
            'user_id' => Auth::id(),
            'date' => now(),
            'type' => 'in',
            'category' => $request->category,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        toast('Pendapatan berhasil ditambahkan', 'success');
        return redirect()->route('pendapatan.index');
    }

    public function print($id)
    {
        $income = CashFlow::findOrFail($id);
        return view('admin.pendapatan.print', compact('income'));
    }

    public function edit($id)
    {
        // Optional: Implement if needed
    }

    public function update(Request $request, $id)
    {
        // Optional: Implement if needed
    }

    public function destroy($id)
    {
        // Optional: Implement if needed
    }
}