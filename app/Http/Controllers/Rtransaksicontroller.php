<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use PDF;
use Carbon\Carbon;

class Rtransaksicontroller extends Controller
{
    
    public function index()
    {
        $idrental = session()->get('idrental');
        $transaksi = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->where("sts_bayar","proses")
            ->orderBy('tanggal_transaksi', 'DESC')
            ->get();

        $transaksisudah = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->where("sts_bayar","sudah proses")
            ->orderBy('tanggal_transaksi', 'DESC')
            ->get();
        return view('rental/datatransaksi', compact('transaksi',"transaksisudah"));
    }

    public function validasi($tenant,$id)
    {
        DB::table('transaksis')->where("idtransaksi",$id)->update([
            "sts_bayar" => "sudah proses"
        ]);

        return redirect('/rental/transaksi');
    }

    public function detailnota(Request $request)
    {
        $id=$request->get("id");
        $data = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->leftjoin('pegawais', 'transaksis.pegawais_idpegawai', '=', 'pegawais.idpegawai')
            ->join('transaksis_has_mobils', 'transaksis.idtransaksi', '=', 'transaksis_has_mobils.transaksis_idtransaksis')
            ->join('mobils', 'mobils.idmobils', '=', 'transaksis_has_mobils.mobils_idmobils')
            ->select('transaksis.*','pelanggans.*','pegawais.nama as nama_pegawai', 'pegawais.divisi as divisi', 'transaksis_has_mobils.*', 'mobils.*')
            ->where("transaksis.idtransaksi", $id)
            ->first();
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('rental.detailnota',compact('data'))->render()),200);
    }

    public function cetaknota($id, Request $request)
    {
        $id = $request->route('id');
        $data = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->leftjoin('pegawais', 'transaksis.pegawais_idpegawai', '=', 'pegawais.idpegawai')
            ->join('transaksis_has_mobils', 'transaksis.idtransaksi', '=', 'transaksis_has_mobils.transaksis_idtransaksis')
            ->join('mobils', 'mobils.idmobils', '=', 'transaksis_has_mobils.mobils_idmobils')
            ->select('transaksis.*','pelanggans.*','pegawais.nama as nama_pegawai', 'pegawais.divisi as divisi', 'transaksis_has_mobils.*', 'mobils.*')
            ->where("transaksis.idtransaksi", $id)
            ->first();

        $rental = DB::table('usersrentals')->first();        
        $pdf = PDF::loadView('rental.cetaknota', compact('data', 'rental'));
        $pdf->setPaper(0,0,609,440, 'potrait');
        return $pdf->stream('Nota-'. $data->idtransaksi .'.pdf');
    }
}
