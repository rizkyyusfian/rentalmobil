<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <meta name="csrf-token" content="{{csrf_token()}}">
  <title>Menu Rental</title>
  <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bundles/bootstrap-daterangepicker/daterangepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bundles/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bundles/jquery-selectric/selectric.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
  <!-- Template CSS -->
  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('assets/bundles/summernote/summernote-bs4.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
  <link rel='shortcut icon' type='image/x-icon' href='{{ asset('assets/img/favicon.ico') }}' />
  @yield('css')
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn"> <i data-feather="align-justify"></i></a></li>

            <li>

            </li>
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">

        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="#">    
              <span class="logo-name">RENTAL</span>
            </a>
          </div>
          <ul class="sidebar-menu">

            <li class="dropdown @yield('dashboard')">
              <a href="{{ url('rental/dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            {{-- <li class="@yield('akun')"><a class="nav-link" href="{{ url('admin/dataakun') }}"><i data-feather="user"></i><span>Data Akun</span></a></li> --}}
            <li class="@yield('karyawan')"><a class="nav-link" href="{{ url('rental/datakaryawan') }}"><i data-feather="user"></i><span>Data Karyawan</span></a></li>
            {{-- <li class="@yield('rental')"><a class="nav-link" href="{{ url('admin/datarental') }}"><i data-feather="home"></i><span>Data Rental</span></a></li> --}}
            <li class="@yield('mobil')"><a class="nav-link" href="{{ url('/rental/datamobil') }}"><i data-feather="file"></i><span>Data Mobil</span></a></li>
            <li class="@yield('rawatmobil')"><a class="nav-link" href="{{ url('/rental/rawatmobil') }}"><i data-feather="folder"></i><span>Data Perawatan Mobil</span></a></li>
            <li class="@yield('transaksi')"><a class="nav-link" href="{{ url('/rental/transaksi') }}"><i data-feather="dollar-sign"></i><span>Data Transaksi</span></a></li>
            <li class="@yield('pengembalian')"><a class="nav-link" href="{{ url('/rental/pengembalian') }}"><i data-feather="paperclip"></i><span>Data Pengembalian</span></a></li>
            {{-- <li class="@yield('datasewa')"><a class="nav-link" href="{{ url('/rental/datasewamobil') }}"><i data-feather="paperclip"></i><span>Data Sewa Mobil</span></a></li> --}}
            {{-- <li><a class="nav-link" href="blank.html"><i data-feather="list"></i><span>Jadwal Sopir</span></a></li> --}}
            <li class="@yield('datamember')"><a class="nav-link" href="{{ url('/rental/datamember') }}"><i data-feather="users"></i><span>Data Member</span></a></li>
            <li class="@yield('tracking')"><a class="nav-link" href="{{ url('/rental/tracking') }}"><i data-feather="archive"></i><span>Laporan Tracking</span></a></li>
            <li><a class="nav-link" href="{{ url('/logout-rental') }}"><i data-feather="log-out"></i><span>Keluar</span></a></li>






          </ul>
        </aside>
      </div>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
                @yield('isi')
        </section>
        @yield('modal')
      </div>
      <footer class="main-footer">
        <div class="footer-left">
          <a href="templateshub.net">Templateshub</a></a>
        </div>
        <div class="footer-right">
        </div>
      </footer>
    </div>
  </div>
  <script src="{{ asset('assets/js/app.min.js') }}"></script>
  <!-- JS Libraies -->
  <script src="{{ asset('assets/bundles/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/bundles/cleave-js/dist/cleave.min.js') }}"></script>
  <script src="{{ asset('assets/bundles/cleave-js/dist/addons/cleave-phone.us.js') }}"></script>
  <script src="{{ asset('assets/bundles/select2/dist/js/select2.full.min.js') }}"></script>
  <script src="{{ asset('assets/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>
  <script src="{{ asset('assets/bundles/summernote/summernote-bs4.js') }}"></script>
  <script src="{{asset('assets/bundles/sweetalert/sweetalert.min.js')}}"></script>
  <!-- Page Specific JS File -->
  <script src="{{ asset('assets/js/page/index.js') }}"></script>
  <!-- Template JS File -->
  <script src="{{ asset('assets/js/scripts.js') }}"></script>
  <!-- Custom JS File -->
  <script src="{{ asset('assets/js/custom.js') }}"></script>
  @yield('js')
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>
