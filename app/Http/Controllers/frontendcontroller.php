<?php

namespace App\Http\Controllers;
use DB;
use App\Support\RentalPassword;
use Illuminate\Http\Request;

class frontendcontroller extends Controller
{
    public function index()
    {
        $rentals = DB::table("rentals")->get();
        return view('frontend/index', compact('rentals'));
    }

    public function indexsubdomain($tenant)
    {   
        $mobil = DB::table("mobils")->get();
        $rental = DB::table("usersrentals")->first();
        return view('frontend/indexsubdomain', compact('mobil', 'rental'));
    }

    public function kontakkami()
    {   
        return view('frontend/kontak');
    }

    public function kontakkamisubdomain()
    {   
        $rental = DB::table("usersrentals")->first();
        $mobil = DB::table("mobils")->get();
        return view('frontend/kontaksubdomain', compact('mobil', 'rental'));
    }
    
    public function booking($tenant,$id)
    {
        $tgl = date('d/m/Y');
        $iduser = session()->get('iduser');
        $mobil = DB::table("mobils")->where("idmobils",$id)->first();
        $sopir = DB::table("pegawais")->where("divisi","sopir")->get();
        $pelanggan = DB::table("pelanggans")->where("idpelanggan",$iduser)->first();
        $transaksimobils = DB::table("transaksis_has_mobils")->where("mobils_idmobils",$id)->get();
        
        $ArrtanggalPinjam = [];
        $i = 0;
        foreach ($transaksimobils as $key => $value) {
            $ArrtanggalPinjam[$i]["from"] = date("d-m-Y", strtotime($value->tanggal_pinjam));
            $ArrtanggalPinjam[$i]["to"] = date("d-m-Y", strtotime($value->tanggal_kembali));
            $i++;
        }
        // return $ArrtanggalPinjam;


        return view('frontend/booking', compact('tgl','mobil','pelanggan','sopir','tenant', 'transaksimobils', 'ArrtanggalPinjam'));
    }

    public function tampilhargasopir($tenant,$id)
    {
        $data = DB::table("pegawais")->where("idpegawai",$id)->get();
        return json_encode(["data" => $data]);
    }

    public function pesanbooking(Request $req)
    {
        abort_if(config('app.demo_mode'), 403, 'Unggahan dokumen dinonaktifkan dalam demo.');
        // return $req->all();
        try {
            $sopir = $req->get('sopir', 0);
            $iduser = session()->get('iduser');
            $jmlhari = $req->jml;

            $file = $req->file('foto');
            $imagename = $file->getClientOriginalName();
            $file->move(base_path() ."/public/frontend/img/transaksi", $imagename );
            $cekmobil = DB::table("mobils")->where("idmobils",$req->idmobil)->first();
            // if($cekmobil->status == "tersedia") {
                if ($jmlhari != 0) {
                    DB::table("transaksis")->insert([
                        "tanggal_transaksi" => date("y-m-d"),
                        "pelanggans_idpelanggan" => $iduser,
                        "pegawais_idpegawai" => $req->sopir,
                        "tanggal_transaksi" => date('Y-m-d'),
                        "nota" => $req->nota,
                        "total_akhir" => 0,
                        "total_awal" => $req->nota,
                        "bukti_transfer"  => $imagename,
                        "sts_bayar" => "proses",
                        "sts_mobil" => "belum dikembalikan",
                    ]);
    
                    DB::table('transaksis_has_mobils')->insert([
                        "mobils_idmobils" => $req->idmobil,
                        "jumlah_hari"   => $req->jml,
                        "tanggal_pinjam" => date("Y-m-d", strtotime($req->tglbooking)),
                        "tanggal_kembali" =>  date("Y-m-d", strtotime("+".$req->jml."days", strtotime($req->tglbooking))),
                        "kategori"  => "hari"
                    ]);
    
                    DB::table("mobils")->where('idmobils', $req->idmobil)->update([
                        "status" => "sedang tidak tersedia",
                    ]);
                } else {
                    DB::table("transaksis")->insert([
                        "tanggal_transaksi" => date("y-m-d"),
                        "pelanggans_idpelanggan" => $iduser,
                        "pegawais_idpegawai" => $req->sopir,
                        "tanggal_transaksi" => date('Y-m-d'),
                        "nota" => $req->nota,
                        "total_akhir" => 0,
                        "total_awal" => $req->nota,
                        "bukti_transfer"  => $imagename,
                        "sts_bayar" => "proses",
                        "sts_mobil" => "belum dikembalikan",
                    ]);

                    DB::table('transaksis_has_mobils')->insert([
                        "mobils_idmobils" => $req->idmobil,
                        "jumlah_hari"   => $req->jml1,
                        "tanggal_pinjam" => date("Y-m-d", strtotime($req->tglbooking)),
                        "tanggal_kembali" =>  date("Y-m-d", strtotime($req->tglbooking)),
                        "kategori"  => "jam"
                    ]);
    
                    DB::table("mobils")->where('idmobils', $req->idmobil)->update([
                        "status" => "sedang tidak tersedia",
                    ]);
                }
                return redirect('/');
            // } else if($cekmobil->status == "sedang tidak tersedia") {
                // return redirect('/')->with('status', 'Gagal Booking, Mobil Sudah Dipesan. Silahkan Pilih Mobil Lain');  
            // }
        } catch (\Throwable $th) {
            return redirect('/')->with('status', "Pesan".$th->getMessage());  
        }
        
    }
    
    public function registrasiuser(Request $req)
    {
        abort_if(config('app.demo_mode'), 403, 'Unggahan dokumen dinonaktifkan dalam demo.');
        $password = RentalPassword::fields($req);
        $file = $req->file('foto');
        $imagename = $file->getClientOriginalName();
        $file->move(base_path() ."/public/frontend/img/ktp", $imagename );

        DB::table('pelanggans')->insert([
            "nama" =>$req->nama,
            "tempat_lahir" => $req->tempat_lahir,
            "tanggal_lahir" => $req->tanggal_lahir,
            "alamat" => $req->alamat,
            "notelp" => $req->notelp,
            "email" => $req->username,
            ...$password,
            "diskon" => 0,
            "kartu_identitas"  => $imagename,
        ]);
        return redirect('/');
    }
    public function importpelanggan($tenant,$alamat)
    {
        // $datapelanggantenant = json_decode($id);
        // foreach ($datapelanggantenant as $key ) {
        //     $cek = DB::table("pelanggans")->where("idpelanggan",$key->idpelanggan)->first();
        //     if ($cek == null) {
        //         DB::table('pelanggans')->insert([
        //             "idpelanggan" =>$key->idpelanggan,
        //             "nama" =>$key->nama,
        //             "tempat_lahir" => $key->tempat_lahir,
        //             "tanggal_lahir" => $key->tanggal_lahir,
        //             "alamat" => $key->alamat,
        //             "notelp" => $key->notelp,
        //             "email" => $key->email,
        //             "password" => $key->password,
        //             "diskon" => 0,
        //             "kartu_identitas"  => $key->kartu_identitas
        //         ]);
        //     }
        // }
        session()->put("alamat",$alamat);
        return redirect()->route('rental.catalog', ['tenant' => $tenant]);
    }
}
