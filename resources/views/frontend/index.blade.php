@extends('frontend/template')
@section('rental','active')
@section('css')
    
@endsection
@section('isi')
 <!-- Header Section End -->
<!-- Hero Section Begin -->
<section class="hero">
    <div class="catalog-intro">
        <div class="hero__items" >
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="hero__text">
                            <span class="accent" aria-hidden="true"></span>
                            <h1 id="gakpunya">Sewa mobil di kotamu</h1>
                            <p>
                                Bandingkan mobil, kapasitas penumpang, dan tarif sewa per jam atau per hari.
                            </p>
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
                        <h2 id="cari">Cari Rental Pilihanmu Disini</p>
                        <table style="width: 100%">
                            <tr colspan="2">
                                <td>Dari : <input class="form-control" type="text" id="asal" name="asal" value="Lokasi Anda saat ini" readonly>
                                    Ke :
									<input class="form-control" type="text" id="tujuan" name="tujuan" value="Rungkut Mejoyo Utara"> <br>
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
                            <h2 id="cari">Pilih penyedia rental</h2>
                        </div>
                    </div>
                    <div class="row justify-content-center product__filter">
                        @foreach ($rentals as $item)
                        <div class="col-lg-4 col-md-6 mix new-arrivals">
                                <div class="product__item">
                                    <div class="product__item__pic set-bg" data-setbg="{{ asset('frontend/img/product/'.$item->foto) }}">
                                    </div>
                                    <div class="product__item__text">
                                    <h5 style="font-family: calibri">{{ $item->nama_rental }}</h5>
                                    <h6>{{ $item->alamat }}</h6>
                                    <h6>{{ $item->kota }}</h6>
                                    <h6> {{ $item->no_telepon }} </h6>
                                    <a href="{{ url('/detailrental/'.$item->idrental) }}" class="btn btn-danger btn-block">Detail rental</a>
                                    </div>
                                </div>
                            </div>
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