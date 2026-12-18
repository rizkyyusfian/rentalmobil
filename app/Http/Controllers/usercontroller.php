<?php

namespace App\Http\Controllers;

use App\Support\RentalPassword;
use Illuminate\Http\Request;
use DB;

class usercontroller extends Controller
{
    public function profildiri()
    {
        $iduser = session()->get('iduser');
        $profil = DB::table("pelanggans")->where("idpelanggan",$iduser)->first();
        return view('user/profil-user', compact('profil'));
    }
    public function pengembalianmobil($tenant,$id)
    {
        $nopengembalian = DB::table("pengembalians")->max('idpengembalians');
        $no = 1;

        if ($nopengembalian) {
           $idpengembalian = $nopengembalian + 1;
        } else {
            $idpengembalian = $no;
        }

        $pengembalian = DB::table('transaksis')
            ->join("transaksis_has_mobils","transaksis.idtransaksi","=","transaksis_has_mobils.transaksis_idtransaksis")
            ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
            ->leftjoin("pegawais","transaksis.pegawais_idpegawai","=","pegawais.idpegawai")
            ->select("mobils.*","transaksis.*","transaksis_has_mobils.*","pegawais.*")
            ->where("transaksis.idtransaksi",$id)
            ->first();
        return view('user/pengembalian', compact('pengembalian','idpengembalian'));
    }
    public function simpanpengembalian(Request $req)
    {
        //insert ke tabel pengembalian
        DB::table("pengembalians")->insert([
            "idpengembalians" => $req->idpengembalian,
            "tanggal_kembali" => date('Y-m-d'),
            "total_biaya_kelengkapan" => $req->biaya_tambahankelengkapan,
            "total_biaya_kondisi" => $req->biaya_tambahankondisi,
            "transaksis_idtransaksis" => $req->idtransaksi,
            "mobils_idmobils" => $req->idmobil
        ]);

        DB::table("mobils")->where('idmobils', $req->idmobil)->update([
            "status" => 'tersedia',
        ]);
        
        return redirect('/user/databooking');

    }


    public function databooking()
    {
        $iduser = session()->get('iduser');
        $booking = DB::table('transaksis')
            ->join("transaksis_has_mobils","transaksis.idtransaksi","=","transaksis_has_mobils.transaksis_idtransaksis")
            ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
            ->leftJoin("pegawais","transaksis.pegawais_idpegawai","=","pegawais.idpegawai")
            ->select("transaksis.*", "transaksis_has_mobils.*", "mobils.*", "pegawais.*")
            ->where("transaksis.pelanggans_idpelanggan", $iduser)
            ->get();

        $mobilkembali = Array();
        if ($booking->count() > 0) {
            foreach ($booking as $key) {
                $mobilkembalis = DB::table('pengembalians')->where("transaksis_idtransaksis", $key->idtransaksi)->first();
                $mobilkembali[] = $mobilkembalis;
            }
        } else {
            $mobilkembali = "";
        }     
        return view('user/databooking', compact('booking','mobilkembali'));
    }

    public function updateuser(Request $req)
    {
        $iduser = session()->get('iduser');
        DB::table('pelanggans')->where("idpelanggan",$iduser)->update([
            "nama"          => $req->nama,
            "tempat_lahir"  => $req->tempat_lahir,
            "tanggal_lahir" => $req->tanggal_lahir,
            "alamat"        => $req->alamat,
            "notelp"        => $req->notelp,
            "email"         => $req->username,
            ...RentalPassword::fields($req, true)
        ]);
        return redirect('/');
    }
    
    public function logoutuser() {
        session()->forget('user');
        return redirect(config('app.url'));
    }

    public function loginuser(Request $req)
    {
        $req->validate(['email' => 'required|string']);
        $login = DB::table('pelanggans')->where('email', $req->email)->first();
        if ($login && RentalPassword::matches($req->password, $login->password)) {
            $req->session()->regenerate();
            session()->put('nama',$login->nama);
            session()->put('iduser',$login->idpelanggan);
            session()->put('user',"aktif");
            return redirect('/');
        } else {
            return redirect('/login-user')->with('status','Email atau Password Salah');
        }
    }

    public function daftarmember()
    {
        $iduser = session()->get('iduser');
        $profil = DB::table("pelanggans")->where("idpelanggan",$iduser)->first();
        $member = null;
        $rental = [];
        return view('user/daftarmember', compact('profil','rental','member'));
    }

    public function pendaftaranmember(Request $req)
    {
        $iduser = session()->get('iduser');
        DB::table("pelanggans")->where('idpelanggan', $iduser)->update([
            "membership"  => $req->memberrental,
        ]);
        return redirect('/user/daftarmember');
    }
}
