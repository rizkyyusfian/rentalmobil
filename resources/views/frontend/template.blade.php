<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Rentalin · Penyewaan mobil">
    <meta name="keywords" content="Male_Fashion, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rental Mobil</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap"
    rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Lexend Deca' rel='stylesheet'>

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/rentalin.css') }}" type="text/css">
    <style>
        #rentalin {
            font-family: 'Lexend Deca';
            font-style: normal;
            font-weight: 600;
            font-size: 34px;
            line-height: 42px;
            color: #FF6800;
                    }
        #gakpunya {
            font-family: 'Lexend Deca';
            font-style: normal;
            font-weight: 500;
            font-size: 45px;
            line-height: 70px;
            color: #000000;
        }
        #cari {
            font-family: 'Lexend Deca';
            font-style: normal;
            font-weight: 500;
            font-size: 54px;
            line-height: 70px;
            /* or 130% */

            text-align: center;

            color: #000000;
        }
        #rentalin, #gakpunya, #cari, body, body p, body h5, body h6 {font-family:"Nunito Sans",system-ui,sans-serif}
        #rentalin {color:#b6420a;font-weight:900}
        .catalog-intro {background:#fff6e9}
        .catalog-intro .hero__items {padding:3rem 0;height:auto}
        .catalog-intro .hero__text p {opacity:1;top:0;margin-bottom:1rem;transition:none}
        .catalog-intro .row {align-items:center}
        #gakpunya {font-size:clamp(2.3rem,4vw,4rem);line-height:1.1;letter-spacing:-.05em;font-weight:800;margin:1rem 0}
        #cari {font-size:clamp(1.6rem,3vw,2.35rem);line-height:1.2;font-weight:800;margin:1rem 0 2rem}
        .hero ~ .product.spad {padding:2.5rem 0}
        .product__item__text .btn {background:#b6420a;border:0;margin-top:1rem}
        .product__item__text .btn:hover {background:#84320e}
        a:focus-visible {outline:3px solid #b6420a;outline-offset:3px}
        @media(max-width:767px){.catalog-intro .hero__items {padding:1.5rem 0}.catalog-intro .hero__text img:not([style]) {max-height:180px;object-fit:contain}}
    </style>
    @stack('csss')
    @yield('css')
</head>

<body>
<div id="imgLoading"></div>
@yield('index')

    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>


    <header class="header">

        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="header__logo">
                    <a href="{{ config('app.url') }}">
                        <p id="rentalin">Rentalin.</p>
                    </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <nav class="header__menu mobile-menu">
                        <ul>
                        <li class="@yield('rental')"><a href="{{ url('/') }}">Rental</a></li>
                        {{-- <a><a href="./shop.html">Servis</a></a> --}}
                        <li class="@yield('kontak')"><a href="{{ url('/kontak-kami') }}">Kontak Kami</a></li>
                        @if (\Spatie\Multitenancy\Models\Tenant::checkCurrent())
                            @if (session('user') === 'aktif')
                                <li><a href="{{ url('/user/profil-user') }}">{{ session('nama') }}</a></li>
                            @else
                                <li><a href="{{ url('/login-user') }}">Login</a></li>
                                <li><a href="{{ url('/register-user') }}">Sign Up</a></li>
                            @endif
                        @else
                            @unless(config('app.demo_mode'))
                                <li><a href="{{ url('/register-rental') }}">Sign up Rental</a></li>
                            @endunless
                            <li><a href="{{ route('rental.owner.login') }}">Login Rental</a></li>
                        @endif
                        </ul>
                    </nav>
                </div>
                {{-- <div class="col-lg-3 col-md-3">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            @if (session()->get('user') == "aktif" )
                                <a href="{{ url('/user/profil-user') }}">{{ session()->get('nama') }}</a>
                            @else
                                @if (app('currentTenant')->name != "rentalin")
                                    <li><a href="{{ url('/login-user') }}" class=""> Login </a></<a></li>
                                    <li><a href="{{ url('/register-user') }}">Sign Up Pelanggan</a></li>
                                @else
                                    <a href="{{ url('/register-user') }}">Sign Up Pelanggan</a></li>
                                @endif
                            @endif 
                        </ul>
                    </nav>
                </div> --}}
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </header>
@yield('isi')
    <!-- Footer Section Begin -->
    <footer class="footer">
        <div class="container">

            <div class="row">
                <div class="col-lg-12 text-center">
               <p> <span id="rentalin"> Rentalin</span> © 2021-2022 | Layanan Sewa Kendaraan </p>


                </div>
            </div>
        </div>
        <small>Inspirasi tata letak dari <a href="https://colorlib.com/wp/template/malefashion/">Colorlib</a></small>
    </footer>
    <!-- Footer Section End -->

    <!-- Search Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search End -->

    <!-- Js Plugins -->
    <script src="{{ asset('frontend/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/rentalin.js') }}"></script>
    @yield('js')
</body>

</html>
