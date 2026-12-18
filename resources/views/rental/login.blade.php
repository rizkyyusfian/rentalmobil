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
    </style>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <section class="checkout" style="margin-top: 8px;">
        <div class="container">
            <div class="checkout__form">
                    <div class="row">
                        <div class="col-lg-3 col-md-3">
                        </div>
                        <div class="col-lg-6 col-md-6">
                        <form action="{{ url('/postlogin') }}" method="post">
                           @csrf
                            <h4 class="checkout__title" style="text-align: center ;font-family: Lexend Deca;">Login Rental <span style="color: #FF6800"> Rentalin </span> </h4>
                            @if (session('status'))
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                    <h5><i class="fa fa-check"></i> Informasi!</h5>
                                    {{ session('status') }}
                                </div>
                            @endif
                            <div class="checkout__order">
                                <div class="checkout__input">
                                    <p>Email<span>*</span></p>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="checkout__input">
                                    <p>Password<span>*</span></p>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                                <button type="submit" class="site-btn btn-block">L O G I N</button>
                                <br>
                                <br>
                             <a class="btn btn-primary btn-block" href="{{ url('/') }}">Kembali Ke Rentalin</a>
                         </form>
                        </div>
                        <div class="col-lg-3 col-md-3"></div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer Section Begin -->
    <footer class="footer" style="margin-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p> <span id="rentalin"> Rentalin</span> © 2021-2022 | Layanan sewa kendaraan </p>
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
</body>
</html>