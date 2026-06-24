<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    public function index()
    {
        $santris = Santri::latest()->get();

        return view(
            'santri.index',
            compact('santris')
        );
    }

    public function create()
    {
        return view('santri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
        ]);

        Santri::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('santri.index')
            ->with(
                'success',
                'Data santri berhasil ditambahkan'
            );
    }

    public function edit(Santri $santri)
    {
        return view(
            'santri.edit',
            compact('santri')
        );
    }

    public function update(
        Request $request,
        Santri $santri
    ) {
        $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
        ]);

        $santri->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('santri.index')
            ->with(
                'success',
                'Data santri berhasil diperbarui'
            );
    }

    public function destroy(Santri $santri)
    {
        $santri->delete();

        return redirect()
            ->route('santri.index')
            ->with(
                'success',
                'Data santri berhasil dihapus'
            );
    }
}