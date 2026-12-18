<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class Rmembercontroller extends Controller
{
    public function index()
    {
        $member = DB::table('pelanggans')->get();
        return view('rental/datamember', compact('member'));
    }

    public function tampildata($tenant,$id)
    {
        $data = DB::table('pelanggans')->where("idpelanggan",$id)->first();
        unset($data->password);
        return json_encode(["data" => $data]);
    }
    
    public function tentukandiskon($tenant,$id, Request $req)
    {
       $data = DB::table("pelanggans")->where("idpelanggan",$id)->update([
           "diskon" => $req->discount
       ]);
       return json_encode(['data' => $data]);
    }
}
