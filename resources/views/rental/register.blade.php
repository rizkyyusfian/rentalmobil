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
                        <div class="col-lg-12 col-md-12">
                            <form action="{{ url('/createrental') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <h4 class="checkout__title" style="text-align: center ;font-family: Lexend Deca;">Register Rental <span style="color: #FF6800"> Rentalin </span> </h4>
                                <div class="checkout__order">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p style="color:#000000">Nama Rental<span>*</span></p>
                                                <input required type="text" class="form-control" name="namarental" placeholder="nama rental tidak boleh spasi">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Nama Lengkap Rental<span>*</span></p>
                                                <input required type="text" class="form-control" name="namalengkaprental">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="checkout__input">
                                                <p>Nama Owner<span>*</span></p>
                                                <input required type="text" class="form-control" name="namaowner">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Alamat<span>*</span></p>
                                                <input required type="text" class="form-control" name="address">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>No Telp<span>*</span></p>
                                                <input required type="number" class="form-control" name="phone_number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p style="color:#000000">Email<span>*</span></p>
                                                <input required type="text" class="form-control" name="email">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Password<span>*</span></p>
                                                <input required type="password" class="form-control" name="password">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Kota<span>*</span></p>
                                                <input required type="text" class="form-control" name="kota">
                                            </div>
                                        </div>
                                        <div class="checkout__input col-lg-6">
                                        <p>Foto rental<span>*</span></p>
                                        <input required type="file" class="form-control" value="0" id="fileInput" name="foto">
                                    </div>
                                    </div>
                                    <div id="output"></div>
                                    <div class="checkout__input">
                                        <p>Deskripsi Rental<span>*</span></p>
                                        <textarea required class="form-control" name="deskripsi" id="" cols="30" rows="10" placeholder="pengisian deskripsi tidak boleh ENTER"></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="checkout__input">
                                                <p>Sudah Punya Akun?<span>*</span> <br>Klik Tombol Login</p>
                                                <a href="{{ url('/login-rental') }}" class="btn btn-primary btn-flat">L O G I N</a>
                                            </div>
                                        </div>
                                        <div class="col=lg-6"></div>
                                    </div>
                                </div>
                                <button type="submit" class="site-btn btn-block">R E G I S T E R</button>
                            </form>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <br>



    <!-- Footer Section Begin -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p> <span id="rentalin"> Rentalin</span> © 2021-2022 | Rental kendaraan nomor 1 di indonesia </p>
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
    <script>
        window.onload = function() {
            var fileInput = document.getElementById('fileInput');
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
</body>
</html>