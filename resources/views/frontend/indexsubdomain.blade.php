@extends('frontend/template')
@section('rental','active')
@section('isi')
 <!-- Header Section End -->

<!-- Hero Section Begin -->
<section class="hero">
    @if (session('status'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="fa fa-check"></i> Informasi</h5>
            {{ session('status') }}
        </div>
    @endif
    <div class="catalog-intro">
        <div class="hero__items" >
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="hero__text">
                            <span class="accent" aria-hidden="true"></span>
                            <h1 id="gakpunya">Rental {{ $rental->nama_rental }}</h1>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="hero__text">
                            <img src="{{ asset('frontend/img/product/demo-beta-0.svg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

<!-- Banner Section Begin -->
@if(config('services.google_maps.key'))
<section class="banner spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12" style="text-align: center">
                <span class="accent" aria-hidden="true"></span>
                <h2 id="cari">Cari Mobil Pilihanmu Disini</p>
                <table style="width: 100%">
                    <tr colspan="2">
                        <td>Dari : <input class="form-control" type="text" id="asal" name="asal" value="Lokasi Anda saat ini" readonly>
                            Ke :
                            <input class="form-control" type="text" id="tujuan" name="tujuan" value="{{ $rental->alamat }}"> <br>
                            <input type="button" value="Tampilkan Rute" @if(config('services.google_maps.key')) onclick="getRoute()" @else disabled title="Peta belum dikonfigurasi" @endif>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div id="waktuTempuh"></div>
                            <div id="divMap" style="width: 100%; height: 500px"></div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</section>
@endif
<!-- Banner Section End -->

<!-- Product Section Begin -->
<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12" style="text-align: center">
                <span class="accent" aria-hidden="true"></span>
                <h2 id="cari">Pilihan mobil</h2>
            </div>
        </div>
        <div class="row justify-content-center product__filter">
            @foreach ($mobil as $item)
            {{-- @if ($item->status == "tersedia") --}}
                <div class="col-lg-4 col-md-6 mix new-arrivals">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="{{ asset('frontend/img/product/'.$item->foto) }}">
                            <span class="label">{{ ucfirst($item->status) }}</span>

                        </div>
                        <div class="product__item__text">
                            <h5 >{{ $item->nama_mobil }}</h5>
                            <h6 >Kapasitas <b>{{ $item->kapasitas }}</b> Orang</h6>
                            <h6 style="color: #FF6600">Rp {{  number_format($item->harga_per_hari,0,",",".") }}/hari</h6>
                            <h6 style="color: #FF6600">Rp {{  number_format($item->harga_per_jam,0,",",".") }}/jam</h6>
                            <a href="{{ url('/booking/'.$item->idmobils)}}" class="btn btn-primary btn-block" >Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
            {{-- @endif --}}
            @endforeach
        </div>
    </div>
</section>
@endsection

@section('js')
@if(config('services.google_maps.key'))
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>
	
<script src="{{ asset('js/geoLocation.js') }}"></script>
@endif
<script src="{{ asset('js/mainUrl.js') }}"></script>
<script src="{{ asset('js/example-jRespond.min.js') }}"></script>
<script>
    function openMenu(par) {
        window.open(par,"_blank");
    }
</script>
<script>
    includeHTML();
    @if(config('services.google_maps.key'))
    google.maps.event.addDomListener(window, 'load', function () {
        new google.maps.places.SearchBox(document.getElementById('tujuan'));
        directionsDisplay = new google.maps.DirectionsRenderer({ 'draggable': true });
    });
    document.location.href = '#imgLoading';
    document.getElementById("imgLoading").innerHTML = "<div class=\"loading\">Loading&#8230;</div>";
    @endif
</script>
@endsection