<?php

namespace App\Http\Controllers;

use App\Models\Perbaikan;
use Illuminate\Http\Request;

class PerbaikanController extends Controller
{
    public function index() {
    $perbaikans = Perbaikan::orderBy('created_at','desc')->get();
    return view('perbaikan.index', compact('perbaikans'));
}

    public function create()
    {
        return view('perbaikan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kerusakan' => 'required',
            'tanggal' => 'required|date',
        ]);

        Perbaikan::create($request->all());

        return redirect()->route('perbaikan.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function show(Perbaikan $perbaikan)
    {
        return view('perbaikan.show', compact('perbaikan'));
    }

    public function edit(Perbaikan $perbaikan)
    {
        return view('perbaikan.edit', compact('perbaikan'));
    }

    public function update(Request $request, Perbaikan $perbaikan)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kerusakan' => 'required',
            'tanggal' => 'required|date',
        ]);

        $perbaikan->update($request->all());

        return redirect()->route('perbaikan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Perbaikan $perbaikan)
    {
        $perbaikan->delete();

        return redirect()->route('perbaikan.index')->with('success', 'Data berhasil dihapus!');
    }
}
