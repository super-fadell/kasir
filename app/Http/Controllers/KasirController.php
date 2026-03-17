<?php

namespace App\Http\Controllers;
use App\Models\Kasir;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $data = Kasir::all();
    return view('kasir.index', compact('data'));
}
    /**
     * Show the form for creating a new resource.
     */
     public function create()
{
    return view('kasir.create');
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    Kasir::create([
        'nama_kasir' => $request->nama_kasir,
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'no_hp' => $request->no_hp
    ]);

    return redirect('/kasir');
}

    /**
     * Display the specified resource.
     */
    public function show(Kasir $kasir)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit($id)
{
    $kasir = Kasir::findOrFail($id);
    return view('kasir.edit', compact('kasir'));
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $kasir = Kasir::findOrFail($id);

    $kasir->update([
        'nama_kasir' => $request->nama_kasir,
        'username' => $request->username,
        'no_hp' => $request->no_hp
    ]);

    return redirect('/kasir');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    Kasir::destroy($id);
    return redirect('/kasir');
}
}
