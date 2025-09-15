<?php

namespace App\Http\Controllers;

use App\Models\Tas;
use Illuminate\Http\Request;

class TasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tas = Tas::all();
        return view('tas.index', compact('tas'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    Tas::create([
        'nama'  => $request->nama,
        'merk'  => $request->merk,
        'harga' => $request->harga,
    ]);

    return redirect()->route('tas.index')->with('success','Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tas $tas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tas $tas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tas $tas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tas $tas)
    {
        //
    }
}
