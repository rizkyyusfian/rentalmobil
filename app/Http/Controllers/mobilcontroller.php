<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use File;

class mobilcontroller extends Controller
{
        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $mobil = DB::table("mobils")
            ->join("rentals","mobils.idrental","=","rentals.idrental")
            ->select("mobils.*","rentals.nama_rental")
            ->get();

        $rental = DB::table("rentals")->get();
        return view("admin/datamobil", compact('mobil','rental'));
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
        $imagename = $file->getClientOriginalName();
        $hargaperhari = preg_replace('/\D/', '', $request->hargaperhari);
        $hargaperjam = preg_replace('/\D/', '', $request->hargaperjam);
        $file->move(base_path() ."/public/frontend/img/product", $imagename );

        DB::table("mobils")->insert([
            "idrental" => $request->idrental,
            "nama_mobil"  => $request->nama_mobil,
            "type_mobil"  => $request->type_mobil,
            "tahun_mobil"  => $request->tahun_mobil,
            "hargaperhari"  => $hargaperhari,
            "hargaperjam"  => $hargaperjam,
            "stok"  => $request->stok,
            "status" => "ada",
            "foto" => $imagename
        ]);

        return redirect('/admin/datamobil');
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
        $data = DB::table("mobils")->where("idmobil",$id)->first();
        $rental = DB::table("rentals")->get();
        return view('admin/mobiledit', compact('data','rental'));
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
        $file = $request->file('foto');
        $data = DB::table("mobils")->where("idmobil",$id)->first();
        $hargaperhari = preg_replace('/\D/', '', $request->hargaperhari);
        $hargaperjam = preg_replace('/\D/', '', $request->hargaperjam);

        if ($file == null) {
            DB::table("mobils")->where("idmobil",$id)->update([
                "idrental" => $request->idrental,
                "nama_mobil"  => $request->nama_mobil,
                "type_mobil"  => $request->type_mobil,
                "tahun_mobil"  => $request->tahun_mobil,
                "hargaperhari"  => $hargaperhari,
                "hargaperjam"  => $hargaperjam,
                "stok"  => $request->stok,
                "status" => "ada"
            ]);
        }
        else {
            $imagename = $file->getClientOriginalName();
            File::delete("frontend/img/product/".$data->foto);
            $imagename = "product-".$file->getClientOriginalName();
            $file->move(base_path() ."/public/frontend/img/product", $imagename );
            DB::table("mobils")->where("idmobil",$id)->update([
                "idrental" => $request->idrental,
                "nama_mobil"  => $request->nama_mobil,
                "type_mobil"  => $request->type_mobil,
                "tahun_mobil"  => $request->tahun_mobil,
                "hargaperhari"  => $hargaperhari,
                "hargaperjam"  => $hargaperjam,
                "stok"  => $request->stok,
                "status" => "ada",
                "foto" => $imagename
            ]);
        }

        return redirect('/admin/datamobil');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = DB::table("mobils")->where("idmobil",$id)->first();
        File::delete("frontend/img/product/".$data->foto);
        DB::table("mobils")->where("idmobil",$id)->delete();
        return redirect('/admin/datamobil');
    }
}
