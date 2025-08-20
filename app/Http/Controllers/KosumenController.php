<?php

namespace App\Http\Controllers;

use App\Models\Kosumen;
use Illuminate\Http\Request;

class KosumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $konsumen = Kosumen::all();
        return view("beranda",[
            "konsumen"=>$konsumen
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view("create_konsumen");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $konsumen = new Kosumen;
        $konsumen->nama = $request->input("nama");
        $konsumen->alamat = $request->input("alamat");
        $konsumen->no_hp = $request->input("no_hp");
        $jenis_kelamin = $request->input("jenis_kelamin");
        $konsumen->save();
        return redirect("/");
    }

    /**
     * Display the specified resource.
     */
    public function show(Kosumen $kosumen,$id)
    {
        $konsumen = Kosumen::find($id);
        return view("detail_konsumen",[
            "konsumen"=>$konsumen
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kosumen $kosumen,$id)
    {
        $konsumen = Kosumen::find($id);
        return view("edit_konsumen",[
            "konsumen"=>$konsumen
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kosumen $kosumen)
    {
        $konsumen = Kosumen::find($id);
        $konsumen->nama = $request->input("nama");
        $konsumen->alamat = $request->input("alamat");
        $konsumen->no_hp = $request->input("no_hp");
        $jenis_kelamin = $request->input("jenis_kelamin");
        $konsumen->save();
        return redirect("/");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kosumen $kosumen)
    {
        $konsumen = Kosumen::find($id);
        $konsumen->destroy();
        return redirect("/");
    }
}
