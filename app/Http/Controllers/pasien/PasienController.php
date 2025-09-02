<?php

namespace App\Http\Controllers\pasien;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PasienController extends Controller
{
    public function index()
    {
        $rumahSakit = RumahSakit::all();
        $pasiens = Pasien::with('rumahSakit')->get();
        return view('pasien.index', compact('pasiens', 'rumahSakit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien'    => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telpon'      => 'nullable|string|max:20',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        Pasien::create($request->all());

        Alert::success('Success', 'Pasien berhasil ditambahkan!', '1500');
        return redirect()->route('pasien.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pasien'    => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telpon'      => 'nullable|string|max:20',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());

        Alert::success('Success', 'Data pasien berhasil diperbarui!', '1500');
        return redirect()->route('pasien.index');
    }

    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        Alert::success('Success', 'Data pasien berhasil dihapus!');
        return redirect()->route('pasien.index');
    }

    public function filter($rumahSakitId)
    {
        $data = Pasien::where('rumah_sakit_id', $rumahSakitId)
            ->with('rumahSakit')
            ->get();

        return response()->json($data);
    }
}
