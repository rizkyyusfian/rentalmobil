<?php

namespace App\Http\Controllers;

use App\Support\RentalPassword;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use File;
use PDF;
use Spatie\Multitenancy\Models\Tenant;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Artisan;

class rentalcontroller extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rental = DB::table("rentals")->get();

        return view("admin/datarental", compact('rental'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function tracking()
    {
        $mobil = DB::table("mobils")->get();
        return view('rental/tracking', compact('mobil'));
    }

    public function cetakriwayat($id, Request $request) 
    {
        $mobil = $request->route('id');
        $data = DB::table('mobils')->where('idmobils', $mobil)->first();

        $mobil_dipinjam = DB::table("transaksis_has_mobils")
            ->join('transaksis', 'transaksis_has_mobils.transaksis_idtransaksis', '=', 'transaksis.idtransaksi')
            ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
            ->leftjoin('pegawais', 'transaksis.pegawais_idpegawai', '=', 'pegawais.idpegawai')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->select("transaksis_has_mobils.*", "transaksis.*", "mobils.*", 'pelanggans.*','pegawais.nama as nama_pegawai', 'pegawais.divisi as divisi')
            ->where("transaksis_has_mobils.mobils_idmobils", $mobil)
            ->get();

        $mobil_kembali = DB::table("pengembalians")
            ->join('transaksis', 'pengembalians.transaksis_idtransaksis', '=', 'transaksis.idtransaksi')
            ->join("mobils","pengembalians.mobils_idmobils","=","mobils.idmobils")
            ->leftjoin('pegawais', 'transaksis.pegawais_idpegawai', '=', 'pegawais.idpegawai')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->select("pengembalians.*", "transaksis.*", "mobils.*", 'pelanggans.*','pegawais.nama as nama_pegawai', 'pegawais.divisi as divisi')
            ->where("mobils_idmobils",$mobil)
            ->get();
        
        $mobil_rawat = DB::table('mobilrawats')->where("mobils_idmobil", $mobil)->get();

        $rental = DB::table('usersrentals')->first();

        
        $pdf = PDF::loadView('rental.cetaktracking', compact('data', 'mobil_dipinjam', 'mobil_kembali', 'mobil_rawat', 'rental'));
        $pdf->setPaper(0,0,609,440, 'potrait');
        // return view('rental.cetaktracking', compact('data', 'mobil_dipinjam', 'mobil_kembali', 'mobil_rawat', 'rental'));
        return $pdf->stream('RiwayatMobil-'. $data->nama_mobil .'.pdf');
    }

    public function cetaklaporanbulanan($tenant, $bulan, $tahun, Request $request)
    {
        $mobil_dipinjam = DB::table("transaksis_has_mobils")
        ->join('transaksis', 'transaksis_has_mobils.transaksis_idtransaksis', '=', 'transaksis.idtransaksi')
        ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
        ->select("transaksis_has_mobils.*", "transaksis.*", "mobils.*")
        ->whereMonth('transaksis.tanggal_transaksi', $bulan)
        ->whereYear('transaksis.tanggal_transaksi', $tahun)
        ->get();

        $rental = DB::table('usersrentals')->first();

        $pdf = PDF::loadView('rental.cetaktrackingbulanan', compact('mobil_dipinjam', 'rental'));
        $pdf->setPaper(0,0,609,440, 'potrait');
        // return view('rental.cetaktracking', compact('data', 'mobil_dipinjam', 'mobil_kembali', 'mobil_rawat', 'rental'));
        return $pdf->stream('LaporanBulanan.pdf');
    }

    public function ceklaporan($tenant, $bulan, $tahun)
    {
        // return $tahun;
        // return "TES";
        //mobil dipinjam
        $mobil_dipinjam = DB::table("transaksis_has_mobils")
            ->join('transaksis', 'transaksis_has_mobils.transaksis_idtransaksis', '=', 'transaksis.idtransaksi')
            ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
            ->select("transaksis_has_mobils.*", "transaksis.*", "mobils.*")
            ->whereMonth('transaksis.tanggal_transaksi', $bulan)
            ->whereYear('transaksis.tanggal_transaksi', $tahun)
            ->get();
      
        $table_pinjam = "";
        $link_cetak = "<a href='/rental/cetaklaporanbulanan/".$bulan."/".$tahun."' target='_blank' class='btn btn-danger btn-block'><i class='fa fa-print'></i> Cetak Laporan Bulanan</a>";
        $table_pinjam.= ' 
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Tabel Laporan Bulanan</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table class="table table-striped text-center" id="table-1" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>Nomor Transaksi</th>
                                    <th>Nama Mobil</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jam Pinjam</th>
                                    <th>Berapa Lama</th>
                                    <th>Total Awal</th>
                                    <th>Total Akhir</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>';
                            $no = 0;
                            $total = 0;
                            $total_mobil = 0;
                            foreach ($mobil_dipinjam as $pinjam) {
                                $jam = substr($pinjam->created_at,11);
                                $total += $pinjam->total_awal;
                                $total_mobil += 1;
                                $table_pinjam .= 
                                    "<tr>
                                        <td>NOTA$pinjam->idtransaksi</td>
                                        <td>".ucwords($pinjam->merk_mobil)." $pinjam->nama_mobil<br>$pinjam->plat_nomor</td>
                                        <td>$pinjam->tanggal_transaksi</td>
                                        <td>$jam</td>
                                        <td>{$pinjam->jumlah_hari} {$pinjam->kategori}</td>
                                        <td>Rp. ".number_format($pinjam->total_awal)."</td>
                                        <td>Rp. ".number_format($pinjam->total_akhir)."</td>
                                        <td>Rp. ".number_format($pinjam->total_awal + $pinjam->total_akhir)."</td>
                                    </tr>";
                            }
                            $table_pinjam.='
                            
                            <tr>
                                <td class="text-center" colspan="7"><b>Total Pendapatan</b></td>
                                <td class="text-center"><b>Rp. '.number_format($total).'</b></td>
                            </tr>
                            <tr>
                                <td class="text-center" colspan="7"><b>Total Mobil Disewakan</b></td>
                                <td class="text-center"><b>'.$total_mobil.'x</b></td>
                            </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>';
        $table_pinjam .= '<script>$("#table-1").dataTable();</script>';

        return json_encode([
            "data" => $table_pinjam,
            "data1" => $link_cetak
        ]);
    }

    public function cekmobil($tenant,$mobil)
    {
        //mobil dipinjam
        $mobil_dipinjam = DB::table("transaksis_has_mobils")
            ->join('transaksis', 'transaksis_has_mobils.transaksis_idtransaksis', '=', 'transaksis.idtransaksi')
            ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
            ->leftjoin('pegawais', 'transaksis.pegawais_idpegawai', '=', 'pegawais.idpegawai')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->select("transaksis_has_mobils.*", "transaksis.*", "mobils.*", 'pelanggans.*','pegawais.nama as nama_pegawai', 'pegawais.divisi as divisi')
            ->where("transaksis_has_mobils.mobils_idmobils", $mobil)
            ->get();
      
        $table_pinjam = "";
        $table_kembali = "";
        $table_rawat = "";
        $link_cetak = "<a href='/rental/cetakriwayat/".$mobil."' target='_blank' class='btn btn-danger btn-block'><i class='fa fa-print'></i> Cetak Riwayat Mobil</a>";


        $table_pinjam.= ' 
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Tabel Peminjaman</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table class="table table-striped" id="table-1" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>Nomor Transaksi</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jam Pinjam</th>
                                    <th>Berapa Lama</th>
                                    <th>Sopir</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>';
                            $no = 0;
                            foreach ($mobil_dipinjam as $pinjam) {
                                $jam = substr($pinjam->created_at,11);
                                $table_pinjam .= 
                                    "<tr>
                                        <td>NOTA$pinjam->idtransaksi</td>
                                        <td>$pinjam->nama</td>
                                        <td>$pinjam->tanggal_transaksi</td>
                                        <td>$jam</td>
                                        <td>{$pinjam->jumlah_hari} {$pinjam->kategori}</td>
                                        <td>";
                                            if($pinjam->divisi == "sopir") {
                                                $table_pinjam .=$pinjam->nama_pegawai;
                                            }else{
                                                $table_pinjam .='Tidak Menggunakan Sopir';
                                            }
                                        $table_pinjam .= "</td>
                                        <td>Rp. ".number_format($pinjam->total_awal + $pinjam->total_akhir)."</td>
                                    </tr>";
                            }
                            $table_pinjam . "
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>";
        $table_pinjam .= '<script>$("#table-1").dataTable();</script>';

        //kembali
        $mobil_kembali = DB::table("pengembalians")
            ->join('transaksis', 'pengembalians.transaksis_idtransaksis', '=', 'transaksis.idtransaksi')
            ->join("mobils","pengembalians.mobils_idmobils","=","mobils.idmobils")
            // ->join('transaksis_has_mobils', 'transaksis.idtransaksi', '=', 'transaksis_has_mobils.transaksis_idtransaksis')
            ->leftjoin('pegawais', 'transaksis.pegawais_idpegawai', '=', 'pegawais.idpegawai')
            ->join('pelanggans', 'transaksis.pelanggans_idpelanggan', '=', 'pelanggans.idpelanggan')
            ->select("pengembalians.*", "transaksis.*", "mobils.*", 'pelanggans.*','pegawais.nama as nama_pegawai', 'pegawais.divisi as divisi')

            ->where("mobils_idmobils",$mobil)
            ->get();
        
        $table_kembali.= ' 
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Tabel Pengembalian</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-2" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Nomor Transaksi</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Tanggal Dikembalikan</th>
                                        <th>Jam Kembali</th>
                                        <th>Total Biaya Kelengkapan</th>
                                        <th>Total Biaya Kondisi</th>
                                    </tr>
                                </thead>
                                    <tbody>';
                                    $no = 0;
                                    foreach ($mobil_kembali as $kembali) {
                                        $jamkem = substr($kembali->created_at,11);
                                        $table_kembali .= "
                                            <tr>
                                                <td>NOTA$kembali->idtransaksi</td>
                                                <td>$kembali->nama</td>
                                                <td>$kembali->tanggal_kembali</td>
                                                <td>$jamkem</td>
                                                <td>Rp. ".number_format($kembali->total_biaya_kelengkapan)."</td>
                                                <td>Rp. ".number_format($kembali->total_biaya_kondisi)."</td>
                                            </tr>";
                                    }
                                    $table_kembali . "
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>";
        $table_kembali .= '<script>$("#table-2").dataTable();</script>';

        //mobil rawat
        $mobil_rawat = DB::table('mobilrawats')->where("mobils_idmobil", $mobil)->get();

        $table_rawat.= '
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Tabel Perawatan</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-3" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Tanggal Perawatan</th>
                                        <th>Tanggal Perawatan Selesai</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>';
                                    $no = 0;
                                    foreach ($mobil_rawat as $rawat) {
                                        $table_rawat .= "
                                            <tr>
                                                <td>{$rawat->tanggal_perawatan}</td>
                                                <td>{$rawat->tanggal_perawatan_selesai}</td>
                                                <td>{$rawat->keterangan}</td>
                                        </tr>";
                                    }
                                    $table_rawat . "
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>";
        $table_rawat .= '<script>$("#table-3").dataTable();</script>';

        return json_encode([
            "data" => $table_pinjam,
            "data1" => $table_kembali,
            "data2" => $table_rawat,
            "data3" => $link_cetak
        ]);
    }
    
    public function cektracing($tenant,$tanggal)
    {
        //mobil dipinjam
        $mobil_dipinjam = DB::table("transaksis_has_mobils")
            ->join("mobils","transaksis_has_mobils.mobils_idmobils","=","mobils.idmobils")
            ->select("mobils.*","transaksis_has_mobils.*")  
            ->where("tanggal_pinjam",$tanggal)->get();
      
        $table_pinjam = "";
        $table_kembali = "";
        $table_rawat = "";

        $table_pinjam.= ' 
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Data Mobil Yang Dipinjam</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table class="table table-striped" id="table-1" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>Nama mobil</th>
                                    <th>Jam Pinjam</th>
                                    <th>Berapa Lama</th>
                                </tr>
                            </thead>
                            <tbody>';
                            $no = 0;
                            foreach ($mobil_dipinjam as $pinjam) {
                                $jam = substr($pinjam->created_at,11);
                                $table_pinjam .= 
                                    "<tr>
                                        <td>{$pinjam->nama_mobil}</td>
                                        <td>$jam</td>
                                        <td>{$pinjam->jumlah_hari} {$pinjam->kategori}</td>
                                    </tr>";
                            }
                            $table_pinjam . "
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>";
        $table_pinjam .= '<script>$("#table-1").dataTable();</script>';

        //kembali
        $mobil_kembali = DB::table("pengembalians")
            ->join("mobils","pengembalians.mobils_idmobils","=","mobils.idmobils")
            ->select("pengembalians.*","mobils.*")
            ->where("tanggal_kembali",$tanggal)->get();

        $table_kembali.= ' 
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Data Mobil Yang Sudah Kembali</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-2" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Nama mobil</th>
                                        <th>Jam Kembali</th>
                                        <th>Total Biaya Kelengkapan</th>
                                        <th>Total Biaya Kondisi</th>
                                    </tr>
                                </thead>
                                    <tbody>';
                                    $no = 0;
                                    foreach ($mobil_kembali as $kembali) {
                                        $jamkem = substr($kembali->created_at,11);
                                        $table_kembali .= "
                                            <tr>
                                                <td>{$kembali->nama_mobil}</td>
                                                <td>$jamkem</td>
                                                <td>{$kembali->total_biaya_kelengkapan}</td>
                                                <td>{$kembali->total_biaya_kondisi}</td>
                                            </tr>";
                                    }
                                    $table_kembali . "
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>";
        $table_kembali .= '<script>$("#table-2").dataTable();</script>';

        //mobil rawat
        $mobil_rawat = DB::table('mobilrawats')
            ->join("mobils","mobilrawats.mobils_idmobil","=","mobils.idmobils")
            ->select("mobils.*","mobilrawats.*")
            ->where("tanggal_perawatan",$tanggal)->get();

        $table_rawat.= '
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-9">
                            <h4>Data Mobil Yang Dirawat</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-3" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Nama mobil</th>
                                        <th>Jam Rawat</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>';
                                    $no = 0;
                                    foreach ($mobil_rawat as $rawat) {
                                        $jamraw = substr($rawat->created_at,11);
                                        $table_rawat .= "
                                            <tr>
                                                <td>{$rawat->nama_mobil}</td>
                                                <td>$jamraw</td>
                                                <td>{$rawat->keterangan}</td>
                                        </tr>";
                                    }
                                    $table_rawat . "
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>";
        $table_rawat .= '<script>$("#table-3").dataTable();</script>';

        return json_encode([
            "data" => $table_pinjam,
            "data1" => $table_kembali,
            "data2" => $table_rawat,
            "data3" => ""
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort_if(config('app.demo_mode'), 403, 'Pembuatan atau penghapusan tenant dinonaktifkan dalam demo.');
        // return $request->all();
        $request->validate([
            'namarental' => ['required', 'string', 'max:63', 'regex:/[A-Za-z0-9]/'],
            'foto' => ['required', 'image'],
        ]);
        $namarental = preg_replace('/[^A-Za-z0-9]/', '', $request->namarental);
        $database = strtolower($namarental);
        $password = RentalPassword::fields($request);
        $file = $request->file('foto');
        $imagename = "product-".$file->hashName();
        $file->move(base_path() ."/public/frontend/img/product", $imagename );
        // $kota = $request->kota;

        $rental = [
            "nama_rental" => $namarental,
            "nama_lengkap_rental" => $request->namalengkaprental,
            "nama_owner" => $request->namaowner,
            "alamat" => $request->address,
            "email" => $request->email,
            ...$password,
            "deskripsi" => $request->deskripsi,
            "foto" => $imagename,
            "kota" => $request->kota,
        ];
        $landlord = DB::connection('landlord');
        $landlord->table("rentals")->insert($rental + ['no_telepon' => $request->phone_number]);

        //di db pusat, menambah ke table tenants
        $tenant = new Tenant();
        $tenant->name = $namarental;
        $tenant->domain = $database.'.localhost';
        $tenant->database = $database;
        $tenant->save();

        //CREATE db kosongan rental
        $landlord->statement("CREATE DATABASE `$database`");

        //import table ke db kosongan
        $connection = DB::build(array_replace(config('database.connections.tenant'), [
            'database' => $database,
            'url' => null,
        ]));
        $connection->unprepared(file_get_contents(database_path('tenant.sql')));

        //insert ke tabel rentals subdomain berdasarkan inputan nama rental
        $connection->table("usersrentals")->insert($rental + ['nohp' => $request->phone_number]);

        return redirect()->route('rental.owner.login');
    }

    public function show($id)
    {

    }

    public function login(Request $req)
    {
        $req->validate(['email' => 'required|string', 'password' => 'required|string']);
        $owner = DB::connection('landlord')->table('rentals')->where('email', $req->email)->first();
        if (!$owner || !RentalPassword::matches($req->password, $owner->password)) {
            return redirect('/login-rental')->with('status', 'Email atau Password Salah');
        }

        $tenant = strtolower($owner->nama_rental);
        abort_unless(preg_match('/^[a-z0-9]{1,63}$/D', $tenant), 403);
        $ticket = Str::random(64);
        Cache::put("rental:$ticket", [$tenant, $owner->idrental, $owner->nama_rental], 60);

        return redirect()->to(URL::temporarySignedRoute('rental.access', now()->addMinute(), [
            'tenant' => $tenant,
            'ticket' => $ticket,
        ]));
    }

    public function access(Request $request, string $tenant, string $ticket)
    {
        $owner = Cache::lock("rental-lock:$ticket", 5)->get(fn () => Cache::pull("rental:$ticket"));
        abort_unless($owner && $owner[0] === $tenant, 403);
        $request->session()->regenerate();
        $request->session()->put([
            'idrental' => $owner[1],
            'nama_rental' => $owner[2],
            'rental_tenant' => $tenant,
        ]);

        return redirect()->route('rental.dashboard', ['tenant' => $tenant])
            ->header('Referrer-Policy', 'no-referrer')->header('Cache-Control', 'no-store');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DB::table("rentals")->where("idrental",$id)->first();

        return view('admin/editrental', compact('data'));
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
        $data = DB::table("rentals")->where("idrental",$id)->first();
        $password = RentalPassword::fields($request, true);
        $file = $request->file('foto');
        if ($file == null) {
            DB::table("rentals")->where("idrental",$id)->update([
                "nama_rental"  => $request->namarental,
                "nama_owner"  => $request->namaowner,
                "alamat"  => $request->address,
                "nohp"  => $request->phone_number,
                "email" => $request->email,
                ...$password,
                "deskripsi" => $request->deskripsi,
                "kota"=> $request->kota
            ]);
        }
        else {
            $imagename = $file->getClientOriginalName();
            File::delete("frontend/img/product/".$data->foto);
            $imagename = "product-".$file->getClientOriginalName();
            $file->move(base_path() ."/public/frontend/img/product", $imagename );
            DB::table("rentals")->where("idrental",$id)->update([
                "nama_rental"  => $request->namarental,
                "nama_owner"  => $request->namaowner,
                "alamat"  => $request->address,
                "nohp"  => $request->phone_number,
                "email" => $request->email,
                ...$password,
                "deskripsi" => $request->deskripsi,
                "foto" => $imagename,
                "kota"=> $request->kota
            ]);
        }
        return redirect('/admin/datarental');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("rentals")->where("idrental",$id)->delete();
        return redirect('/admin/datarental');
    }
    public function dashboard(Request $request)
    {
        $jumlah_mobil = DB::select("select count(idmobils) as jumlah_mobil from mobils"); //jumlah mobil keseluruhan
        $mobil_tersedia = DB::select("select count(idmobils) as mobil_tersedia from mobils where status =?",['tersedia']); //jumlah mobil yang bisa dipinjam
        $jumlah_dipinjam = DB::select("select count(idtransaksi) as jumlah_dipinjam from transaksis where sts_mobil =?",['belum dikembalikan']); //jumlah mobil yg sdg dipinjam
        $jumlah_rawat = DB::select("select count(idmobil_rawats) as jumlah_rawat from mobilrawats where tanggal_perawatan_selesai IS NULL"); //jumlah mobil yg sdg perawatan
        $jumlah_sopir = DB::select("select count(idpegawai) as jumlah_sopir from pegawais where divisi =?",['sopir']);
        $jumlah_karyawan = DB::select("select count(idpegawai) as jumlah_karyawan from pegawais");
        // dd($jumlah_mobil);
        return view('rental/dashboard', compact('jumlah_mobil','jumlah_dipinjam','jumlah_rawat','mobil_tersedia','jumlah_sopir','jumlah_karyawan'));
    }

    public function pengembalian()
    {
        $pengembalian = DB::table('pengembalians')
                        ->join("mobils","pengembalians.mobils_idmobils","=","mobils.idmobils")
                        ->select("pengembalians.*","mobils.*")
                        ->get();
        return view('rental/pengembalian', compact('pengembalian'));
    }

    public function cekkelengkapan($tenant,$id)
    {
        $pengembalian = DB::table('pengembalians')
                        ->join("mobils","pengembalians.mobils_idmobils","=","mobils.idmobils")
                        ->select("pengembalians.*","mobils.*")
                        ->where("idpengembalians",$id)->first();
        return view('rental/cek_kelengkapan', compact('pengembalian'));
    }

    public function postcekkelengkapan($tenant,Request $req,$id)
    {
        $total_biaya_tambahankondisi = preg_replace('/\D/', '', $req->biaya_tambahankondisi);
        $total_biaya_tambahankelengkapan = preg_replace('/\D/', '', $req->biaya_tambahankelengkapan);
        //insert ke tbkelengkapan
        DB::table('kelengkapan_mobils')->insert([
                    "nama_barang" => $req->nama_barang,
                    "status" => $req->status,
                    "detail_kelengkapan" => $req->keterangan_kelengkapan,
                    "biaya_tambahan" => $total_biaya_tambahankelengkapan,
                    "pengembalians_idpengembalians" => $req->idpengembalian
                 ]);
        //insert kondisi        
        DB::table('kondisi_mobils')->insert([
            "kondisi" => $req->kondisi,
            "detail_kondisi" => $req->keterangan_kondisi,
            "biaya_tambahan" =>$total_biaya_tambahankondisi,
            "pengembalians_idpengembalians" => $req->idpengembalian
        ]);
          
        $pengembalian = DB::table("pengembalians")->where("idpengembalians",$req->idpengembalian)->first();
        DB::table('pengembalians')->where("idpengembalians",$req->idpengembalian)->update([
            "total_biaya_kelengkapan" => $total_biaya_tambahankelengkapan,
            "total_biaya_kondisi"   => $total_biaya_tambahankondisi
        ]);
        DB::table('transaksis')->where("idtransaksi",$pengembalian->transaksis_idtransaksis)->update([
            "total_akhir" => $total_biaya_tambahankelengkapan + $total_biaya_tambahankondisi,
            "sts_mobil" => "dikembalikan"
        ]);
        return redirect('/rental/pengembalian');  
    }
}
