@extends('frontend/template')
@section('kontak','active')

@section('isi')
<div class="map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d16327776.919929449!2d108.85527983262523!3d-2.415351901626417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2c4c07d7496404b7%3A0xe37b4de71badf485!2sIndonesia!5e0!3m2!1sen!2sid!4v1673790638153!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
<section class="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="contact__text">
                    <div class="section-title">
                        <span>Informasi</span>
                        <h2>Kontak Kami</h2>
                    </div>
                    <ul>
                        <li>
                            <h4>Email</h4>
                            <p>kontak@example.test</p>
                        </li>
                        <li>
                            <h4>Telepon</h4>
                            <p>000 000 000</p>
                        </li>
                        <li>
                            <h4>Alamat</h4>
                            <p>Jalan Simulasi, Sorong.</p>
                        </li>
                    </ul>
                    <br>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="hero__text">
                    <img src="{{ asset('frontend/img/product/demo-beta-0.svg') }}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
