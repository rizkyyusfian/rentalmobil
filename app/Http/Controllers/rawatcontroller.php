<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class rawatcontroller extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rawat = DB::table("mobilrawats")
            ->join("mobils","mobilrawats.idmobil","=","mobils.idmobil")
            ->select("mobilrawats.*","mobils.nama_mobil")
            ->get();
        $mobil = DB::table("mobils")->get();
        return view("admin/rawatmobil", compact('rawat','mobil'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::table("mobilrawats")->insert([
            "idmobil" => $request->idmobil,
            "date"  => $request->tanggal,
            "keterangan"  => $request->keterangan
        ]);

        return redirect('/admin/rawatmobil');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DB::table("mobilrawats")->where("Id",$id)->first();
        return json_encode(["data" => $data]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::table("mobilrawats")->where("Id",$id)->update([
            "idmobil" => $request->idmobil,
            "date"  => $request->tanggal,
            "keterangan"  => $request->keterangan
        ]);
        return redirect('/admin/rawatmobil');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("mobilrawats")->where("Id",$id)->delete();
        return redirect('/admin/rawatmobil');
    }
}
