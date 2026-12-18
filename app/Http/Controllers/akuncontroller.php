<?php

namespace App\Http\Controllers;

use App\Support\RentalPassword;
use Illuminate\Http\Request;
use DB;

class akuncontroller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $akun = DB::table("akuns")->get();
        return view("admin/dataakun", compact('akun'));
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
        DB::table("akuns")->insert([
            "email" => $request->email,
            "username"  => $request->username,
            ...RentalPassword::fields($request),
            "divisi"  => $request->role
        ]);

        return redirect('/admin/dataakun');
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
        $data = DB::table("akuns")->where("idakun",$id)->first();
        unset($data->password);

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
        DB::table("akuns")->where("idakun",$id)->update([
            "email" => $request->email,
            "username"  => $request->username,
            ...RentalPassword::fields($request, true),
            "divisi"  => $request->role
        ]);
        return redirect('/admin/dataakun');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("akuns")->where("idakun",$id)->delete();

        return redirect('/admin/dataakun');


    }
}
