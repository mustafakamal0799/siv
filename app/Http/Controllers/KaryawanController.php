<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    // INDEX - Daftar Karyawan
    public function index(Request $request)
    {
        $query = Karyawan::with('position');
        
        // Filter pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('hp', 'like', '%' . $request->search . '%');
        }
        
        // Filter posisi
        if ($request->has('position_id') && $request->position_id != '') {
            $query->where('position_id', $request->position_id);
        }
        
        $karyawan = $query->latest()->paginate(10);
        $positions = Position::select('id', 'name')->get();
        
        return view('admin.karyawan.index', compact('karyawan', 'positions'));
    }

    // CREATE - Form Tambah Karyawan
    public function create()
    {
        $positions = Position::select('id', 'name')->get();
        return view('admin.karyawan.create', compact('positions'));
    }

    // STORE - Simpan Karyawan Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'position_id' => 'required|exists:positions,id',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'email' => 'nullable|email|unique:karyawans,email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'alamat' => 'nullable|string',
            'hp' => 'nullable|string|max:15',
        ]);

        $karyawan = new Karyawan();
        $karyawan->nama = $request->nama;
        $karyawan->position_id = $request->position_id;
        $karyawan->tanggal_lahir = $request->tanggal_lahir;
        $karyawan->jenis_kelamin = $request->jenis_kelamin;
        $karyawan->email = $request->email;
        $karyawan->alamat = $request->alamat;
        $karyawan->hp = $request->hp;

        // Upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '.' . $foto->getClientOriginalExtension();
            $path = $foto->storeAs('karyawan', $filename, 'public');
            $karyawan->foto = $path;
        }

        $karyawan->save();

        // Buat akun user jika dicentang
        if ($request->has('create_user_account')) {
            $request->validate([
                'username' => 'required|string|unique:users,username',
                'password' => 'required|string|min:6',
            ]);

            $user = new User();
            $user->name = $request->nama;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->position_id = $request->position_id;
            $user->save();

            $karyawan->user_id = $user->id;
            $karyawan->save();
        }

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan');
    }

    // DETAIL - Lihat Detail Karyawan
    public function detail($id)
    {
        $karyawan = Karyawan::with('position', 'user')->findOrFail($id);
        return view('admin.karyawan.detail', compact('karyawan'));
    }

    // EDIT - Form Edit Karyawan
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $positions = Position::select('id', 'name')->get();
        
        return view('admin.karyawan.edit', compact('karyawan', 'positions'));
    }

    // UPDATE - Update Data Karyawan
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'position_id' => 'required|exists:positions,id',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'email' => 'nullable|email|unique:karyawan,email,' . $id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'alamat' => 'nullable|string',
            'hp' => 'nullable|string|max:15',
        ]);

        $karyawan->nama = $request->nama;
        $karyawan->position_id = $request->position_id;
        $karyawan->tanggal_lahir = $request->tanggal_lahir;
        $karyawan->jenis_kelamin = $request->jenis_kelamin;
        $karyawan->email = $request->email;
        $karyawan->alamat = $request->alamat;
        $karyawan->hp = $request->hp;

        // Upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
                Storage::disk('public')->delete($karyawan->foto);
            }
            
            $foto = $request->file('foto');
            $filename = time() . '.' . $foto->getClientOriginalExtension();
            $path = $foto->storeAs('karyawan', $filename, 'public');
            $karyawan->foto = $path;
        }

        $karyawan->save();

        if (!$karyawan->user_id && $request->create_user_account) {
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'position_id' => $request->position_id,
            ]);

            $karyawan->user_id = $user->id;
            $karyawan->save();
        }

        // Update user terkait jika ada
        if ($karyawan->user_id) {
            $user = User::find($karyawan->user_id);
            if ($user) {
                $user->name = $request->nama;
                $user->email = $request->email;
                $user->position_id = $request->position_id;
                
                if ($request->filled('password')) {
                    $user->password = Hash::make($request->password);
                }
                
                $user->save();
            }
        }

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diupdate');
    }

    // DESTROY - Hapus Karyawan
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        
        // Hapus foto
        if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
            Storage::disk('public')->delete($karyawan->foto);
        }
        
        // Hapus user terkait (optional)
        if ($karyawan->user_id) {
            $user = User::find($karyawan->user_id);
            if ($user) {
                $user->delete();
            }
        }
        
        $karyawan->delete();
        
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus');
    }
}
