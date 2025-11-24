<?php

namespace App\Http\Controllers;

use App\Models\Perbaikan;
use Illuminate\Http\Request;

class PerbaikanController extends Controller
{
    public function index()
    {
        $perbaikans = Perbaikan::all();
        return view('perbaikan.index', compact('perbaikans'));
    }

    public function create()
    {
        return view('perbaikan.create');
    }

    public function store(Request $request)
    {
        Perbaikan::create($request->all());
        return redirect()->route('perbaikan.index')->with('success', 'Berhasil ditambahkan');
    }

    public function edit(Perbaikan $perbaikan)
    {
        return view('perbaikan.edit', compact('perbaikan'));
    }

    public function update(Request $request, Perbaikan $perbaikan)
    {
        $perbaikan->update($request->all());
        return redirect()->route('perbaikan.index')->with('success', 'Berhasil diupdate');
    }

    public function destroy(Perbaikan $perbaikan)
    {
        $perbaikan->delete();
        return redirect()->route('perbaikan.index')->with('success', 'Berhasil dihapus');
    }
}
