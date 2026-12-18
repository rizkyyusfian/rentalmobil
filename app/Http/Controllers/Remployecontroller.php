<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class Remployecontroller extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $employe = DB::table("pegawais")->get();
        return view("rental/dataemploye", compact('employe'));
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
        $hargasopir = preg_replace('/\D/','', $request->hargasopir);
        if ($request->divisi == "manajer") {
            DB::table("pegawais")->insert([
                "nama"  => $request->name,
                "tempat_lahir"  => $request->birth_place,
                "tanggal_lahir"  => $request->birth_date,
                "alamat"  => $request->address,
                "no_telp"  => $request->phone_number,
                "email" => $request->email,
                "divisi"   => $request->divisi,
                "harga_sopir" => 0,
            ]);
        } else {
            DB::table("pegawais")->insert([
                "nama"  => $request->name,
                "tempat_lahir"  => $request->birth_place,
                "tanggal_lahir"  => $request->birth_date,
                "alamat"  => $request->address,
                "no_telp"  => $request->phone_number,
                "email" => $request->email,
                "divisi"   => $request->divisi,
                "harga_sopir" => preg_replace('/\D/', '', $request->hargasopir),
            ]);
        }
        return redirect('/rental/datakaryawan');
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
        $data = DB::table("pegawais")->where("idpegawai",$id)->first();
        unset($data->password);
        return view('rental/employeedit', compact('data'));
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
        $hargasopir = preg_replace('/\D/','', $request->hargasopir);
 
        DB::table("pegawais")->where("idpegawai",$id)->update([
            "nama"  => $request->name,
            "tempat_lahir"  => $request->birth_place,
            "tanggal_lahir"  => $request->birth_date,
            "alamat"  => $request->address,
            "no_telp"  => $request->phone_number,
            "email" => $request->email,
            "divisi"   => $request->divisi,
            "harga_sopir" => $hargasopir
        ]);
        return redirect('/rental/datakaryawan');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($tenant,$id)
    {
        DB::table("pegawais")->where("idpegawai",$id)->delete();
        return redirect('/rental/datakaryawan');
    }
}
