<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Barangs;

class BarangsController extends Controller
{
    public function exportPdf()
    {
        $barangs = Barangs::all();
        $pdf = Pdf::loadView('barangs.pdf', compact('barangs'))
        ->setPaper('a4', 'potrait');
        return $pdf->download('daftar-barangs.pdf');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barangs::all();
        //
        return view('barangs.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('barangs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|String|max:255',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
    
        ]);
        Barangs::create($request->all());
        return redirect()->route('barangs.index')->
        with('success', 'Barang berhasil ditambahkan');
        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function exportExcel()
    {
        return Excel::download(new BarangsExport, 'barangs.xlsx');
    }
}
