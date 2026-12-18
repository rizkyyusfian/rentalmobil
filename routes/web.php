<?php

use Illuminate\Support\Facades\Route;


//rentalcontroller
use App\Http\Controllers\rentalcontroller;
use App\Http\Controllers\Remployecontroller;
use App\Http\Controllers\Rmobilcontroller;
use App\Http\Controllers\Rtransaksicontroller;
use App\Http\Controllers\Rrawatcontroller;
use App\Http\Controllers\Rsewacontroller;
use App\Http\Controllers\Rmembercontroller;
//end

use App\Http\Controllers\frontendcontroller;
use  App\Http\Controllers\usercontroller;
use Spatie\Multitenancy\Models\Tenant;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//frontend

Route::domain('{tenant}.localhost')->middleware('tenant')->group(function () {
    Route::get('/', [frontendcontroller::class,'indexsubdomain'])->name('rental.catalog');
    Route::post('/createrental',[rentalcontroller::class,'store']);
    Route::get('/importpelanggan/{alamat}', [frontendcontroller::class,'importpelanggan']);
    //menu
     
    Route::get('/detailrental/{id}', function ($id) {
    $rentals = DB::table("rentals")->where("idrental",$id)->first(); 
        return view('frontend/detailrental', compact('rentals'));
    });
    Route::get('/booking/{id}',[frontendcontroller::class,'booking']);
    Route::get('/hargasopir/{idpegawai}', [frontendcontroller::class,'tampilhargasopir']);
    
    Route::post('/pesanbooking',[frontendcontroller::class,'pesanbooking']);
    Route::get('/kontak-kami', [frontendcontroller::class,'kontakkamisubdomain']);
    // Route::get('/kontak-kami', function() {
    //     return view('frontend/kontak');
    // });
    Route::post('/registrasiuser',[frontendcontroller::class,'registrasiuser']);
    //endfrontend
 
    //user
    Route::get('/register-user', function() {
        return view('user/register');
    });
    Route::get('/login-user', function() {
        return view('user/login');
    });
    Route::post('/user/postloginuser',[usercontroller::class,'loginuser']);
    Route::get('/user/logout-user', [usercontroller::class,'logoutuser']);

    Route::group(['middleware' => ['login']], function () {
        Route::get('/user/profil-user', [usercontroller::class,'profildiri']);
        Route::get('/user/databooking', [usercontroller::class,'databooking']);
        Route::post('/user/updateuser',[usercontroller::class,'updateuser']);
        Route::get('/user/daftarmember',[usercontroller::class,'daftarmember']);
        Route::post('/user/pendaftaranmember',[usercontroller::class,'pendaftaranmember']);
        Route::get('/user/pengembalianmobil/{id}',[usercontroller::class,'pengembalianmobil']);
        Route::post('/user/postpengembalian',[usercontroller::class,'simpanpengembalian']);
    });

    //enduser
 
    //rental
    Route::get('/register-rental', function() {
        return view('rental/register');
    });
    Route::get('/login-rental', function() {
        return view('rental/login');
    });
    Route::get('/logout-rental', function() {
        session()->forget(['rental_tenant', 'nama_rental', 'idrental']);
        session()->regenerate();
        return redirect('http://localhost:8000/');
    });
    Route::post('/postlogin',[rentalcontroller::class,'login'])->middleware('throttle:5,1');
    //endrental
    
    Route::get('/rental/access/{ticket}', [rentalcontroller::class, 'access'])
        ->middleware('signed')->where('ticket', '[A-Za-z0-9]{64}')->name('rental.access');

    Route::group(['middleware' => ['loginrental']], function () {
        Route::get('/rental/dashboard', [rentalcontroller::class,'dashboard'])->name('rental.dashboard');
        //rental untuk transaksi
        Route::get('/rental/transaksi', [Rtransaksicontroller::class,'index']);
        Route::post('/rental/updatetrans/{id}', [Rtransaksicontroller::class,'validasi']);
        Route::post('/rental/detailnota', [Rtransaksicontroller::class,'detailnota'])->name('rental.detailnota');
        Route::get('/rental/cetaknota/{id}', [Rtransaksicontroller::class, 'cetaknota'])->name('rental.cetaknota');
        //end rental untuk transaksi
        
        //tracking
        Route::get('/rental/tracking', [rentalcontroller::class,'tracking']);
        Route::get('/rental/cektracking/{tanggal}',[rentalcontroller::class,'cektracing']);
        Route::get('/rental/cekmobil/{mobil}',[rentalcontroller::class,'cekmobil']);
        Route::get('/rental/ceklaporan/{bulan}/{tahun}',[rentalcontroller::class,'ceklaporan']);
        
        Route::get('/rental/cetakriwayat/{id}', [rentalcontroller::class, 'cetakriwayat'])->name('rental.cetakriwayat');
        Route::get('/rental/cetaklaporanbulanan/{bulan}/{tahun}', [rentalcontroller::class, 'cetaklaporanbulanan'])->name('rental.cetaklaporanbulanan');
        //endtracking

        //rental untuk mobil sewa
        Route::get('/rental/datasewamobil', [Rsewacontroller::class,'index']);
        Route::post('/rental/jadwalkansopir/{id}',[Rsewacontroller::class,'jadwalkansopir']);
        Route::get('/rental/tampildata',[Rsewacontroller::class,'tampildata']);
        //end rental untuk mobil sewa
        
        //rental untuk rawat mobil
        Route::get('/rental/rawatmobil', [Rrawatcontroller::class,'index']);
        Route::post('/rental/createrawatmobil', [Rrawatcontroller::class,'store']);
        Route::get('/rental/editrawat/{Id}', [Rrawatcontroller::class,'edit']);
        Route::post('/rental/updaterawat/{Id}', [Rrawatcontroller::class,'update']);
        Route::post('/rental/deleterawat/{Id}',[Rrawatcontroller::class,'destroy']);
        //end rental untuk rawat mobil
        
        //rental untuk karyawan
        Route::get('/rental/datakaryawan', [Remployecontroller::class,'index']);
        Route::post('/rental/createkaryawan', [Remployecontroller::class,'store']);
        Route::get('/rental/editkaryawan/{idpegawai}', [Remployecontroller::class,'edit']);
        Route::post('/rental/updatekaryawan/{idpegawai}', [Remployecontroller::class,'update']);
        Route::post('/rental/deletekaryawan/{idpegawai}', [Remployecontroller::class,'destroy']);
        //end rental untuk karyawan
        
        //rental untuk mobil
        Route::get('/rental/datamobil', [Rmobilcontroller::class,'index']);
        Route::post('/rental/createmobil', [Rmobilcontroller::class,'store']);
        Route::get('/rental/editmobil/{idmobil}', [Rmobilcontroller::class,'edit']);
        Route::post('/rental/updatemobil/{idmobil}', [Rmobilcontroller::class,'update']);
        Route::post('/rental/deletemobil/{idmobil}',[Rmobilcontroller::class,'destroy']);
        //end rental untuk mobil
        
        //rental untuk datamember
        Route::get('/rental/datamember', [Rmembercontroller::class,'index']);
        Route::post('/rental/tentukandiskon/{id}',[Rmembercontroller::class,'tentukandiskon']);
        Route::get('/rental/tampilmember/{id}',[Rmembercontroller::class,'tampildata']);
        //end rental untuk datamember
        //endrental
        
        //pengembalian
        Route::get('/rental/pengembalian', [rentalcontroller::class,'pengembalian']);
        Route::get('/rental/cekkelengkapan/{id}', [rentalcontroller::class,'cekkelengkapan']);
        Route::post('/rental/postcekkelengkapan/{id}',[rentalcontroller::class,'postcekkelengkapan']);
        //endpengembalian
    });
});

Route::domain('localhost')->group(function() {
    Route::post('/createrental',[rentalcontroller::class,'store']);
    Route::get('/', [frontendcontroller::class,'index']);
    Route::get('/importpelanggan', [frontendcontroller::class,'importpelanggan']);
    Route::get('/detailrental/{id}', function ($id) {
        $rentals = DB::table("rentals")->where("idrental",$id)->first(); 
        return view('frontend/detailrental', compact('rentals'));
    });
    Route::get('/booking/{id}',[frontendcontroller::class,'booking']);
    Route::get('/hargasopir/{idpegawai}', [frontendcontroller::class,'tampilhargasopir']);

    Route::post('/pesanbooking',[frontendcontroller::class,'pesanbooking']);
    Route::get('/kontak-kami', [frontendcontroller::class,'kontakkami']);
    // Route::get('/kontak-kami', function() {
    //     return view('frontend/kontak');
    // });
    Route::post('/registrasiuser',[frontendcontroller::class,'registrasiuser']);
    //endfrontend

    //user
    Route::get('/register-user', function() {
        return view('user/register');
    });
    Route::get('/login-user', function() {
        return view('user/login');
    });
    Route::get('/user/profil-user', [usercontroller::class,'profildiri']);
    Route::get('/user/databooking', [usercontroller::class,'databooking']);
    Route::post('/user/postloginuser',[usercontroller::class,'loginuser']);
    Route::post('/user/updateuser',[usercontroller::class,'updateuser']);
    Route::get('/user/logout-user', [usercontroller::class,'logoutuser']);
    Route::get('/user/daftarmember',[usercontroller::class,'daftarmember']);
    Route::post('/user/pendaftaranmember',[usercontroller::class,'pendaftaranmember']);
    //enduser

    //rental
    Route::get('/register-rental', function() {
        return view('rental/register');
    });
    Route::get('/login-rental', function() {
        return view('rental/login');
    })->name('rental.owner.login');
    Route::get('/logout-rental', function() {
        session()->forget(['rental_tenant', 'nama_rental', 'idrental']);
        session()->regenerate();
        return redirect('http://localhost:8000/');
    });
    Route::post('/postlogin',[rentalcontroller::class,'login'])->middleware('throttle:5,1');
    //endrental


    Route::middleware('loginrental')->group(function () {
        //rental untuk transaksi
        Route::get('/rental/transaksi', [Rtransaksicontroller::class,'index']);
        Route::post('/rental/updatetrans/{id}', [Rtransaksicontroller::class,'validasi']);
        //end rental untuk transaksi


        //rental untuk mobil sewa
        Route::get('/rental/datasewamobil', [Rsewacontroller::class,'index']);
        Route::post('/rental/jadwalkansopir/{id}',[Rsewacontroller::class,'jadwalkansopir']);
        Route::get('/rental/tampildata/{id}',[Rsewacontroller::class,'tampildata']);
        //end rental untuk mobil sewa

        //rental untuk rawat mobil
        Route::get('/rental/rawatmobil', [Rrawatcontroller::class,'index']);
        Route::post('/rental/createrawatmobil', [Rrawatcontroller::class,'store']);
        Route::get('/rental/editrawat/{Id}', [Rrawatcontroller::class,'edit']);
        Route::post('/rental/updaterawat/{Id}', [Rrawatcontroller::class,'update']);
        Route::post('/rental/deleterawat/{Id}',[Rrawatcontroller::class,'destroy']);
        //end rental untuk rawat mobil


        //rental untuk karyawan
        Route::get('/rental/dashboard', [rentalcontroller::class,'dashboard']);
        Route::get('/rental/datakaryawan', [Remployecontroller::class,'index']);
        Route::post('/rental/createkaryawan', [Remployecontroller::class,'store']);
        Route::get('/rental/editkaryawan/{idpegawai}', [Remployecontroller::class,'edit']);
        Route::post('/rental/updatekaryawan/{idpegawai}', [Remployecontroller::class,'update']);
        Route::post('/rental/deletekaryawan/{idpegawai}', [Remployecontroller::class,'destroy']);
        //end rental untuk karyawan

        //rental untuk mobil
        Route::get('/rental/datamobil', [Rmobilcontroller::class,'index']);
        Route::post('/rental/createmobil', [Rmobilcontroller::class,'store']);
        Route::get('/rental/editmobil/{idmobil}', [Rmobilcontroller::class,'edit']);
        Route::post('/rental/updatemobil/{idmobil}', [Rmobilcontroller::class,'update']);
        Route::post('/rental/deletemobil/{idmobil}',[Rmobilcontroller::class,'destroy']);
        //end rental untuk mobil

        //rental untuk datamember
        Route::get('/rental/datamember', [Rmembercontroller::class,'index']);
        Route::post('/rental/tentukandiskon/{id}',[Rmembercontroller::class,'tentukandiskon']);
        Route::get('/rental/tampilmember/{id}',[Rmembercontroller::class,'tampildata']);
        //end rental untuk datamember
    });
    //endrental
});
//endrental
//end admin

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});