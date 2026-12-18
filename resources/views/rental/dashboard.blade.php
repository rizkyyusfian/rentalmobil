@extends('rental.template')
@section('dashboard','active')
@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/prism/prism.css') }}">
@endsection

@section('isi')
<div class="col-12">
      <div class="card card-primary">
        <div class="card-header">
          <div class="col-12">
<div class="section-body">
  <br>
  <h1>Dashboard Tenant: {{ session()->get('nama_rental') }}</h1>
  <!-- {{$jumlah_mobil[0]->jumlah_mobil}}
  {{$jumlah_dipinjam[0]->jumlah_dipinjam}}
  {{$jumlah_rawat[0]->jumlah_rawat}}
  {{$mobil_tersedia[0]->mobil_tersedia}}
  {{$jumlah_sopir[0]->jumlah_sopir}}
  {{$jumlah_karyawan[0]->jumlah_karyawan}} -->
  <br>
  <div class="container-fluid">
  <div class="row">
    <div class="col-6 col-lg-4">
      <div class="small-box bg-primary mb-3 text-start p-3" style="height:150px">
        <div class="inner">
          <h1 style="color:black;">{{$jumlah_mobil[0]->jumlah_mobil}}</h1>
              <div class="icon"  style="float:right; width:100px; height:50px; color:black;">
                <i style="color:black;" class="fa fa-align-center fa-folder fa-5x"></i>
              </div>
          <p style="color:black; font-size:20px">Jumlah Mobil Keseluruhan</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
    <div class="small-box bg-primary mb-3 text-start p-3" style="height:150px">
        <div class="inner">
          <h1 style="color:black">{{$jumlah_dipinjam[0]->jumlah_dipinjam}}</h1>
          <div class="icon"  style="float:right; width:100px; height:50px; color:black;">
                <i style="color:black;" class="fa fa-align-center fa-folder fa-5x"></i>
                </div>
          <p style="color:black; font-size:20px">Jumlah Mobil Dipinjam</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
    <div class="small-box bg-primary mb-3 text-start p-3" style="height:150px">
        <div class="inner">
          <h1 style="color:black">{{$jumlah_rawat[0]->jumlah_rawat}}</h1>
          <div class="icon"  style="float:right; width:100px; height:50px; color:black;">
                <i style="color:black;" class="fa fa-align-center fa-folder fa-5x"></i>
                </div>
          <p style="color:black; font-size:20px">Jumlah Mobil Dalam Perawatan</p>
        </div>
      </div>
    </div>

    <div class="container-fluid">
  <div class="row">
    <div class="col-6 col-lg-4">
    <div class="small-box bg-primary mb-3 text-start p-3" style="height:150px">
        <div class="inner">
          <h1 style="color:black">{{$mobil_tersedia[0]->mobil_tersedia}}</h1>
          <div class="icon"  style="float:right; width:100px; height:50px; color:black;">
                <i style="color:black;" class="fa fa-align-center fa-folder fa-5x"></i>
                </div>
          <p style="color:black; font-size:20px">Jumlah Mobil Tersedia</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
    <div class="small-box bg-primary mb-3 text-start p-3" style="height:150px">
        <div class="inner">
          <h1 style="color:black">{{$jumlah_sopir[0]->jumlah_sopir}}</h1>
          <div class="icon"  style="float:right; width:100px; height:50px; color:black;">
                <i style="color:black;" class="fa fa-align-center fa-folder fa-5x"></i>
                </div>
          <p style="color:black; font-size:20px">Jumlah Sopir</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-4">
    <div class="small-box bg-primary mb-3 text-start p-3" style="height:150px">
        <div class="inner">
          <h1 style="color:black">{{$jumlah_karyawan[0]->jumlah_karyawan}}</h1>
          <div class="icon"  style="float:right; width:100px; height:50px; color:black;">
                <i style="color:black;" class="fa fa-align-center fa-folder fa-5x"></i>
                </div>
          <p style="color:black; font-size:20px">Jumlah Karyawan</p>
        </div>
      </div>
    </div>
    </div>
      </div>
    </div>
</div>
    
</div>
@endsection

@section('js')
<script src="{{ asset('assets/bundles/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/bundles/jquery-ui/jquery-ui.min.js') }}"></script>
<script src="{{asset('assets/js/page/sweetalert.js')}}"></script>
<script src="{{asset('assets/bundles/sweetalert/sweetalert.min.js')}}"></script>
{{-- <script src="{{asset('assets/bundles/upload-preview/assets/js/jquery.uploadPreview.min.js')}}"></script>
<script src="{{asset('assets/js/page/create-post.js')}}"></script> --}}
<!-- Page Specific JS File -->
<script src="{{ asset('assets/js/page/datatables.js') }}"></script>

<script>
  $(document).ready(function() {
    $.ajaxSetup({
      headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content')  }
    });


    $('#modaledit').on('show.bs.modal', function(e) {
      var id = $(e.relatedTarget).data('id');
      tampildata(id);
    });

    $("#formbarang").one("submit", function(e){
      e.preventDefault();
      swal({
        title: 'KONFIRMASI',
        text: 'Apakah anda yakin ingin menginputkan data ini ?',
        icon: 'warning',
        buttons: true,
        cancelButtonText:'BATAL',
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal({
            title: "Sukses", 
            text: "Data Berhasil Dinput", 
            type:"success"}).then(function(){
              $('#formbarang').submit();
            });
          }
        });
    });

    $('#simpnedt').click(function() {
      swal({
        title: 'KONFIRMASI',
        text: 'Apakah anda yakin ingin mengedit data ini ?',
        icon: 'warning',
        buttons: true,
        cancelButtonText:'BATAL',
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal({
            title: "Sukses", 
            text: "Data Berhasil Diedit", 
            type: "success"}).then(function(){
              var id = $('#id').val();
              var kodebarang = $('#kodebrg').val();
              var namabrg = $('#namabrg').val();
              var harga = $('#harga').val();
              var stok = $('#stok').val();
                $.ajax({
                  url : "{{ url('/updatebarang') }}" + "/" + kodebarang,
                  type : "POST",
                  data : {kodebarang:kodebarang,namabrg:namabrg,harga:harga,stok:stok},
                  success:function(data) {
                    console.log(data)
                    location.reload();
                  },
                  error:function(data) {
                    console.log(data);
                  }
                })
              });
            }
         });
    });

    function tampildata(id) {
      $.ajax({
        url : "{{ url('/detail-brg') }}" + "/" + id,
        type:"GET",
        success:function(data) {
          var data = JSON.parse(data);
          console.log(data);
          $('#id').val(data['data']['Id']);
          $('#kodebrg').val(data['data']['kodebarang']);
          $('#namabrg').val(data['data']['namabrg']);
          $('#harga').val(data['data']['harga']);
          $('#stok').val(data['data']['stok']);
          $('#fotolama').attr("src","{{ url('/images') }}" + "/" + data['data']['foto']);
        },
        error:function(data) {
          console.log(data);
        }
      });
    }
  });

  function hanyaAngka(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode
      if (charCode > 31 && (charCode < 48 || charCode > 57))
      return false;
    return true;
  }
    
  function deletex(id) {
    swal({
      title: 'Anda yakin ?',
      text: 'Data yang telah dihapus tidak dapat dikembalikan lagi',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
          swal('Sukses', 'Data berhasil Di hapus', 'success').then(
            function(){
                $.ajax({
                    url:"{{url('/hpsbukti')}}"+ "/" + id,
                    type:"GET",
                    success:function(data){
                      console.log(data)
                      window.location.reload();
                    },
                    error:function(data){
                      console.log(data.responseText);
                    }
                })
            });
          }
    });
  }
</script>

<script>
  $('#modalhps').on('show.bs.modal', function(e) {
    var kodebarang = $(e.relatedTarget).data('kode');
    alert(kodebarang);
    $('#modalhps').val(kodebarang);
    $('#form-hps').attr('action', "{{url('/hpsbrg')}}" +"/"+kodebarang);
  });
</script>
@endsection