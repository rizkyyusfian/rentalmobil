@extends('frontend/template')
@section('rental','active')
@section('isi')

<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4"></div>
            <div class="col-lg-4"><img src="{{ asset('frontend/img/product/'.$rentals->foto) }}" alt="" width="100%"></div>
            <div class="col-lg-4"></div>
        </div>
    </div>
    <div class="product__details__content">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-8">
                    <div class="product__details__text"><br>
                        <h4 style="font-family: Lexend Deca">{{ $rentals->nama_rental }}</h4> 
                        <h6>{{ $rentals->alamat }}</h6>
                        <h6>{{ $rentals->kota }}</h6>
                        <h6> {{ $rentals->no_telepon }} </h6>
                        <br>
                        <a  class="btn btn-danger btn-block" href="{{ route('rental.catalog', ['tenant' => strtolower($rentals->nama_rental)]) }}">Lihat mobil {{ $rentals->nama_rental    }}</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="product__details__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item"></li>
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tabs-5"role="tab" style="color: black; font-family: Lexend Deca ">Deskripsi</a></li>
                            <li class="nav-item"></li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane" id="tabs-6" role="tabpanel"></div>
                            <div class="tab-pane active" id="tabs-5" role="tabpanel">
                                <div class="product__details__tab__content">
                                    <div class="product__details__tab__content__item">
                                        <h5>Rental Informasi</h5>
                                        <p> {{ $rentals->deskripsi }} </p>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-7" role="tabpanel"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection