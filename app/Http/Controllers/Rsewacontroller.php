<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class Rsewacontroller extends Controller
{
    public function index()
    {
        $idrental = session()->get('idrental');
        $pegawai = DB::table("pegawais")->where("divisi","sopir")->get();
        $mobil = DB::table('transaksis')
                    ->join("mobils","transaksis.idmobil","=","mobils.idmobil")
                    ->select("transaksis.*","mobils.*")
                    ->where("transaksis.idrental", $idrental)
                    ->get();
        return view('rental/datasewamobil', compact('mobil','pegawai'));
    }
    public function jadwalkansopir($id, Request $req)
    {
       $data = DB::table("transaksis")->where("Id",$id)->update([
           "idpegawai" => $req->idpegawai
       ]);
       return json_encode(['data' => $data]);
    }
    public function tampildata($id)
    {
        $data = DB::table('transaksis')->where("Id",$id)->first();
        return json_encode(["data" => $data]);
    }
}
