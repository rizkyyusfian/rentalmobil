<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class Rrawatcontroller extends Controller
{
       /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rawat = DB::table("mobilrawats")
                ->join("mobils","mobilrawats.mobils_idmobil","mobils.idmobils")
                ->select("mobilrawats.*","mobils.*")
                ->get();

        $mobil = DB::table("mobils")->where('status', 'tersedia')->get();
        return view("rental/rawatmobil", compact('rawat','mobil'));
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
            "mobils_idmobil" => $request->idmobil,
            "tanggal_perawatan"  => $request->tanggal,
            "keterangan"  => $request->keterangan
        ]);

        DB::table("mobils")->where('idmobils', $request->idmobil)->update([
            "status" => "sedang tidak tersedia"
        ]);

        return redirect('/rental/rawatmobil');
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
    public function edit($tenant,$id)
    {
        $data = DB::table("mobilrawats")
            ->join('mobils', 'mobilrawats.mobils_idmobil', '=', 'mobils.idmobils')
            ->where("idmobil_rawats",$id)
            ->first();
        return json_encode(["data" => $data]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($tenant,Request $request, $id)
    {
        DB::table("mobilrawats")->where("idmobil_rawats",$id)->update([
            "tanggal_perawatan_selesai"  => $request->tanggal,
        ]);

        DB::table("mobils")->where('idmobils', $request->idmobil)->update([
            "status" => "tersedia"
        ]);
        return redirect('/rental/rawatmobil');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($tenant,Request $request,$id)
    {
        $data = DB::table("mobilrawats")->where("idmobil_rawats",$id)->first();

        DB::table("mobils")->where('idmobils', $data->mobils_idmobil)->update([
            "status" => "tersedia"
        ]);

        DB::table("mobilrawats")->where("idmobil_rawats",$id)->delete();
        return redirect('/rental/rawatmobil');
    }
}
