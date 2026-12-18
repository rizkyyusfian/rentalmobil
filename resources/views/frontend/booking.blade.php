@extends('frontend/template')

@push('csss')
    <link href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
@endpush

@section('rental','active')
@section('isi')
<section class="hero">
    <div class="hero__slider owl-carousel">
        <div class="hero__items" >
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="hero__text">
                            <p style="font-size: 45px; font-family:Lexend Deca ">{{ ucfirst($mobil->merk_mobil) }} {{ $mobil->nama_mobil }}</p>
                            <span class="accent" aria-hidden="true"></span>
                            <p style="font-size: 18px; font-family:Lexend Deca;">
                                <br>
                                <span style="color:#FF6600">Harga : Rp {{ number_format($mobil->harga_per_hari,0,",",".") }} / Hari</span> <br>
                                <span style="color:#FF6600">Harga : Rp {{ number_format($mobil->harga_per_jam,0,",",".") }} / Jam</span> <br>
                            </p>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <img src="{{ asset('frontend/img/product/'.$mobil->foto) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if (session()->get('user') == "aktif" )
<section class="checkout">
    <div class="container">
        <div class="checkout__form">
            <input type="text" hidden value="{{ $mobil->harga_per_hari }}" id="perhari">
            <input type="text" hidden value="{{ $mobil->harga_per_jam }}" id="perjam">
            <form id="formbooking" action="{{ url('/pesanbooking')  }}" method="POST" enctype="multipart/form-data">
                <input type="text" hidden value="{{ $mobil->idmobils }}" name="idmobil">
                @csrf
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <h6 class="checkout__title">Booking Detail</h6>
                        <div class="checkout__order">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="checkout__input">
                                        <p>Nama Rental<span>*</span></p>
                                    <input type="text" class="form-control" value="{{ $tenant }}" readonly>
                                    </div>
                                </div>
                            </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Nama Lengkap<span>*</span></p>
                                <input type="text" class="form-control" value="{{ $pelanggan->nama }}" readonly>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>No Handphone<span>*</span></p>
                                    <input type="text" class="form-control" readonly value="{{ $pelanggan->notelp }}" onkeypress="return hanyaAngka(event)">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Pilih Sopir<span>*</span></p>
                                    <select name="sopir" id="sopir" style="width: 100%" required>
                                        <option value="">Pilih Sopir</option>
                                        @foreach ($sopir as $item)
                                            <option value="{{ $item->idpegawai }}">{{ $item->nama }}</option> 
                                        @endforeach
                                        <option value="0">Tidak Menggunakan Sopir</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Harga Sopir<span>*</span></p>
                                    <input class="form-control" readonly type="text" id="hargasopir" required>
                                </div>
                            </div>
                        </div>    
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Tanggal Booking<span>*</span></p>
                                    {{-- min="{{date("Y-m-d")}}" max="" --}}
                                    <div class="wrapper">
                                        <input type="text" name="tglbooking" id="tglbooking" class="form-control" placeholder="dd/mm/yyyy" required readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Pilih Waktu<span>*</span></p>
                                    <select name="" id="waktu" required>
                                        <option value="pilih">Pilih waktu</option>
                                        <option value="hari">Harian</option>
                                        <option value="jam">Jam"an</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12" hidden id="hari">
                                <div class="checkout__input">
                                    <p>Lama Hari<span>*</span></p>
                                    <input type="number" class="form-control" value="0"  id="lamahari" name="jml" required>
                                </div>
                            </div>
                            <div class="col-lg-12" hidden id="jam">
                                <div class="checkout__input">
                                    <p>Lama Jam<span>*</span></p>
                                    <input type="number" class="form-control" value="0" id="lamajam" name="jml1" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Diskon<span>*</span></p>
                                    <p style="color: red">Anda Mendapatkan Diskon {{ $pelanggan->diskon }}%, dari total harga Dikarenakan anda member dari Rental ini. (Harga sopir tidak termasuk dalam diskon)</p>                                                    
                                    <input hidden type="number" class="form-control" id="diskon" readonly value="{{ $pelanggan->diskon }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <p>Total Harga<span>*</span></p>
                                <div class="checkout__input input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp</span>
                                    <input readonly id="rupiah" type="text" class="form-control" name="total">
                                    <input readonly id="rupiahs" type="hidden" class="form-control" name="total">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="checkout__input">
                                    <p>Upload Bukti Pembayaran<span>*</span><br>
                                    Catatan: Bukti pembayaran harus terlihat dan terbaca dengan jelas.</p>
                                    <input type="file" class="form-control" value="0" id="fileInput" name="foto" required>
                                </div>
                                <div id="output"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">  </div>
                            <div class="col-lg-8">
                                <p style="font-size: 30px; font-family:Lexend Deca ">Jumlah Bayar : Rp. <span id="bayar"></span> </p>
                                <input type="text" hidden id="bayar1" name="nota" >
                            </div>
                            <div class="col-lg-4"></div>
                        </div>
                        <br>
                    </div>
                    </div>
                        <button id="btnbooking" type="button" class="site-btn btn-block">Booking Sekarang</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
    <br>
@else
    <p style="color:#FF6600;text-align: center ;font-size: 24px; font-family:Lexend Deca">LOGIN AKUN TERLEBIH DAHULU</p>
    <br>
@endif
@endsection

@section('js')
<script src="{{asset('assets/bundles/sweetalert/sweetalert.min.js')}}"></script>
{{-- <script src="http://code.jquery.com/jquery-1.9.1.js"></script>  //sudah ada di template.blade--}}
<script src="http://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>

<script>
    $(function() {
        // console.log(@json($ArrtanggalPinjam));
        // console.log(JSON.stringify(@json($ArrtanggalPinjam)))
        // An array of objects containing disabled date ranges
        // var disabledArr = [ { "from": "02-02-2023", "to": "08-02-2023" }, { "from": "11-02-2023", "to": "16-02-2023" } ];
        var disabledArr = @json($ArrtanggalPinjam);
        // An array of objects containing disabled date ranges
        $("#tglbooking").datepicker({
            // numberOfMonths: [4,3],
            minDate: 0,
            dateFormat: 'dd-mm-yy',
            beforeShowDay: function(date){
                //console.log(date);

                // For each calendar date, check if it is within a disabled range.
                for(i=0;i<disabledArr.length;i++){
                    // Get each from/to ranges
                    var From = disabledArr[i].from.split("-");
                    var To = disabledArr[i].to.split("-");
                    // Format them as dates : Year, Month (zero-based), Date
                    var FromDate = new Date(From[2],From[1]-1,From[0]);
                    var ToDate = new Date(To[2],To[1]-1,To[0]);

                    // Set a flag to be used when found
                    var found=false;
                    // Compare date
                    if(date>=FromDate && date<=ToDate){
                        found=true;
                        return [false, "red"]; // Return false (disabled) and the "red" class.
                    }
                }
                
                //At the end of the for loop, if the date wasn't found, return true.
                if(!found){
                    return [true, ""]; // Return true (Not disabled) and no class.
                }
            },
        });
    });

    $(document).ready(function(){
        document.getElementById("rupiah").value = 0;
        document.getElementById("bayar").innerHTML = 0

        $('#sopir').on('change', function() {
            if (this.value == 0) {
                document.getElementById("hargasopir").value = 0;
            } else {
                tampildata(formatRupiah(this.value, 'Rp. '));
            }
        });

        $('#waktu').on('change', function() {
            var pilihan = this.value;
            if (pilihan == "pilih") {
                document.getElementById("hari").hidden = true;
                document.getElementById("jam").hidden = true;
            }
            if (pilihan == "hari") {
                document.getElementById("jam").hidden = true;
                document.getElementById("hari").hidden = false;     

            } else if(pilihan == "jam") {
                document.getElementById("hari").hidden = true;
                document.getElementById("jam").hidden = false;
            }
        });

        $('#lamahari').on('change', function() {
            var hargaperhari = $('#perhari').val();
            var hargasopir = $('#hargasopir').val();
            var discount = $('#diskon').val();
            var totaldiskon = ((hargaperhari * this.value) * discount) / 100 ;
            var totalharga = (hargaperhari * this.value);
            var jumlah_mobil = 1;
            var total = (parseInt((totalharga - totaldiskon)) + parseInt(hargasopir)) * parseInt(jumlah_mobil) ;

            document.getElementById("rupiah").value = formatRupiah(totalharga.toString());
            document.getElementById("rupiahs").value = totalharga;
            $('#bayar1').val(total);
            document.getElementById("bayar").innerHTML = formatRupiah(total.toString());
        });

        $('#jml').on('change', function() {
            var hargaperhari = $('#perhari').val();
            var hargasopir = $('#hargasopir').val();
            var discount = $('#diskon').val();
            var totaldiskon = ((hargaperhari * this.value) * discount) / 100 ;
            var totalharga = (hargaperhari * this.value);
            var jumlah_mobil = 1;
            var total = (parseInt((totalharga - totaldiskon)) + parseInt(hargasopir)) * parseInt(jumlah_mobil) ;
            document.getElementById("rupiah").value = formatRupiah(totalharga.toString());
            document.getElementById("rupiahs").value = totalharga;
            document.getElementById("bayar").innerHTML = formatRupiah(total.toString());
        });

        $('#lamajam').on('change', function() {
            var hargasopir = $('#hargasopir').val();
            var hargaperjam = $('#perjam').val();
            var discount = $('#diskon').val();
            var totaldiskon = ((hargaperjam * this.value) * discount) / 100 ;
            var totalharga = (hargaperjam * this.value);
            var jumlah_mobil = 1;
            var total = parseInt((totalharga - totaldiskon)) + parseInt(hargasopir) * parseInt(jumlah_mobil) ;
            document.getElementById("rupiah").value = formatRupiah(totalharga.toString());
            document.getElementById("rupiahs").value = totalharga;
            $('#bayar1').val(total);
            document.getElementById("bayar").innerHTML = formatRupiah(total.toString());
        });

        $('#jmlmobil').on('change', function() {
            var totalharga = $('#bayar1').val();
            var total = (totalharga * this.value);
            document.getElementById("rupiah").value = formatRupiah(totalharga.toString());
            document.getElementById("rupiahs").value = totalharga;
            document.getElementById("bayar").innerHTML = formatRupiah(total.toString());
        });
        $(".tm").on("change", function() {
            this.setAttribute(
                "data-date",
                moment(this.value, "YYYY-MM-DD").format( this.getAttribute("data-date-format"))
            )
            }).trigger("change")
        });
        $('#btnbooking').click(function() {
            swal({
                title: 'KONFIRMASI',
                text: 'Apakah anda sudah yakin?',
                icon: 'warning',
                buttons: true,
                cancelButtonText:'BATAL',
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $('#formbooking').submit();
                }
            });
		});

       function tampildata(id)
       {
        $.ajax({
            url : "{{ url('/hargasopir') }}" + "/" + id,
            type:"GET",
            success:function(data) {
              var data = JSON.parse(data);
              console.log(data);
              $('#hargasopir').val(data['data'][0]['harga_sopir']);
            },
            error:function(data) {
              console.log(data);
            }
        });
       } 
</script>


<script>
    window.onload = function() {
        var fileInput = document.getElementById('fileInput'); //KTP
        var output = document.getElementById('output');

        fileInput.addEventListener('change', function(e) {
            var file = fileInput.files[0];
            var imageType = /image.*/;
            if (file.type.match(imageType)) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    output.innerHTML = "";
                    var img = new Image();
                    img.src = reader.result;
                    img.height = 100;
                    output.appendChild(img);
                }
                reader.readAsDataURL(file);
            } else {
                output.innerHTML = "File not supported!";
            }
        });
    }
</script>

<script>
    function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
        return true;
    }
</script>

<script>
var rupiah = document.getElementById("rupiah");
    rupiah.addEventListener("keyup", function(e) {
    // menambahkan 'Rp.' pada saat form di ketik
    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angkanyaa
    rupiah.value = formatRupiah(this.value, "");
});

function formatRupiah(angka, prefix) {
    var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    // menambahkan titik jika yang di input sudah menjadi angka ribuan
    if (ribuan) {
        separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
    }

    rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
    return prefix == undefined ? rupiah : rupiah ?  rupiah : "";
}
</script>
@endsection