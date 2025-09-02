<?php

namespace App\Http\Controllers\rumahsakit;

use App\Http\Controllers\Controller;
use App\Models\RumahSakit;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RumahSakitController extends Controller
{
    public function index()
    {
        $data = RumahSakit::all();
        return view('rumah_sakit.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit'  => 'required|string|max:255',
            'alamat'            => 'required|string',
            'email'             => 'required|string',
            'telepon'           => 'nullable|string|max:20',
        ]);

        RumahSakit::create($request->all());

        Alert::success('Success', 'Rumah Sakit berhasil ditambahkan!', '1500');
        return redirect()->route('rumah-sakit.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat'           => 'required|string',
            'email'            => 'required|string',
            'telepon'          => 'nullable|string|max:20',
        ]);

        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->update($request->all());

        Alert::success('Success', 'Data rumah sakit berhasil diperbarui!', '1500');
        return redirect()->route('rumah-sakit.index');
    }

    public function destroy($id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->delete();

        Alert::success('Success', 'Data rumah sakit berhasil dihapus!');
        return redirect()->route('rumah-sakit.index');
    }
}
