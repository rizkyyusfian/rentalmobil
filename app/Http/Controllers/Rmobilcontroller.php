<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use File;

class Rmobilcontroller extends Controller
{
        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $mobil = DB::table("mobils")->get();
        return view("rental/datamobil", compact('mobil'));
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
        $file = $request->file('foto');
        $imagename = "product-".$file->getClientOriginalName();
        $hargaperhari = preg_replace('/\D/', '', $request->hargaperhari);
        $hargaperjam = preg_replace('/\D/', '', $request->hargaperjam);
        $file->move(base_path() ."/public/frontend/img/product", $imagename );
    
        DB::table("mobils")->insert([
            "nama_mobil"  => $request->nama_mobil,
            "tahun_mobil"  => $request->tahun_mobil,
            "harga_per_hari"  => $hargaperhari,
            "harga_per_jam"  => $hargaperjam,
            "plat_nomor"  => $request->stok,
            "status" => "tersedia",
            "foto" => $imagename,
            "merk_mobil" => $request->merk_mobil,
            "jenis_mobil" => $request->jenis_mobil,
            "kondisi_mobil" => $request->kondisi_mobil,
            "detail_kondisi" => $request->detail_kondisi,
            "kelengkapan_mobil" => $request->kelengkapan_mobil,
            'kapasitas' => $request->kapasitas,
        ]);
        return redirect('/rental/datamobil');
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
        $data = DB::table("mobils")->where("idmobils",$id)->first();
        return view('rental/mobiledit', compact('data'));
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
        $file = $request->file('foto');
        $data = DB::table("mobils")->where("idmobils",$id)->first();
        $hargaperhari = preg_replace('/\D/', '', $request->hargaperhari);
        $hargaperjam = preg_replace('/\D/', '', $request->hargaperjam);

        if ($file == null) {
            DB::table("mobils")->where("idmobils",$id)->update([
                "nama_mobil"  => $request->nama_mobil,
                "tahun_mobil"  => $request->tahun_mobil,
                "harga_per_hari"  => $hargaperhari,
                "harga_per_jam"  => $hargaperjam,
                "plat_nomor"  => $request->stok,
                "status" => "tersedia",
                "merk_mobil" => $request->merk_mobil,
                "jenis_mobil" => $request->jenis_mobil,
                "kondisi_mobil" => $request->kondisi_mobil,
                "kelengkapan_mobil" => $request->kelengkapan_mobil,
                'kapasitas' => $request->kapasitas,
            ]);
        }
        else {
            $imagename = $file->getClientOriginalName();
            File::delete("frontend/img/product/".$data->foto);
            $imagename = "product-".$file->getClientOriginalName();
            $file->move(base_path() ."/public/frontend/img/product", $imagename );
            DB::table("mobils")->where("idmobils",$id)->update([
                "nama_mobil"  => $request->nama_mobil,
                "tahun_mobil"  => $request->tahun_mobil,
                "harga_per_hari"  => $hargaperhari,
                "harga_per_jam"  => $hargaperjam,
                "plat_nomor"  => $request->stok,
                "status" => "tersedia",
                "foto" => $imagename,
                "merk_mobil" => $request->merk_mobil,
                "jenis_mobil" => $request->jenis_mobil,
                "kondisi_mobil" => $request->kondisi_mobil,
                "kelengkapan_mobil" => $request->kelengkapan_mobil,
                'kapasitas' => $request->kapasitas,
            ]);
        }

        return redirect('/rental/datamobil');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($tenant,$id)
    {
        $data = DB::table("mobils")->where("idmobils",$id)->first();
        File::delete("frontend/img/product/".$data->foto);
        DB::table("mobils")->where("idmobils",$id)->delete();
        return redirect('/rental/datamobil');
    }
}
