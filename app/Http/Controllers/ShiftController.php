<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::all();
        return view('admin.absensi.shift.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.absensi.shift.tambah');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'time_in' => 'required',
            'time_out' => 'required',
            'tolerance_minutes' => 'nullable|integer'
        ]);

        Shift::create($data);

        toast('Berhasil menambahkan shift', 'success');
        return redirect()->back();
    }

    public function show($id)
    {
        return Shift::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $shift = Shift::findOrFail($id);

        $shift->update($request->validate([
            'name' => 'required',
            'time_in' => 'required',
            'time_out' => 'required',
            'tolerance_minutes' => 'nullable|integer'
        ]));

        return $shift;
    }

    public function destroy($id)
    {
        Shift::findOrFail($id)->delete();
        toast('Data berhasil dihapus', 'success');
        return redirect()->back();
    }
}
