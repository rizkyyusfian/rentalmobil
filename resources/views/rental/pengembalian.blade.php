@extends('rental.template')
@section('pengembalian','active')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('isi')
<div class="section-body">
  <div class="row">
    <div class="col-12">
      <div class="card card-primary">

        <div class="card-header">
          <div class="col-9">
            <h4>Data Pengembalian Pelanggan </h4>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped" id="table-1" style="width: 100%">
              <thead>
                <tr>
                  <th style="text-align: center">No Pengembalian</th>
                  <th style="text-align: center">Tanggal Kembali</th>
                  <th style="text-align: center">Total Biaya Kelengkapan</th>
                  <th style="text-align: center">Total Biaya Kondisi</th>
                  <th style="text-align: center">No Transaksi</th>
                  <th style="text-align: center">Nama Mobil</th>
                  <th style="text-align: center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @php $no = 1; @endphp
                  @foreach ($pengembalian as $item)
                      <tr>
                        <td style="text-align: center" style="width: 10%">{{ $item->idpengembalians}}</td>
                        <td style="text-align: center" style="width: 20%">{{ $item->tanggal_kembali }}</td>
                        <td style="text-align: center" style="width: 20%">Rp. {{ number_format($item->total_biaya_kelengkapan) }}</td>
                        <td style="text-align: center" style="width: 20%">Rp. {{ number_format($item->total_biaya_kondisi) }}</td>
                        <td style="text-align: center" style="width: 10%">{{ $item->transaksis_idtransaksis }}</td>
                        <td style="text-align: center" style="width: 10%">{{  $item->nama_mobil}}</td>
                        <td style="text-align: center" style="width: 20%">
                            @if (!isset($item->total_biaya_kelengkapan) && !isset($item->total_biaya_kondisi) )
                              <a href="{{ url('/rental/cekkelengkapan/'.$item->idpengembalians) }}"><button class="btn btn-danger"> Cek Kelengkapan </button></a>  
                            @else
                              Data Sudah Divalidasi
                            @endif    
                        </td>
                      </tr>
                  @endforeach
              </tbody>
            </table>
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
<!-- Page Specific JS File -->
<script src="{{asset('assets/js/page/datatables.js')}}"></script>

<script>
  $(document).ready(function() {
    $.ajaxSetup({
      headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') }
    });

    $('#modaledit').on('show.bs.modal', function(e) {
      var id = $(e.relatedTarget).data('id');
         tampildata(id);
    });

    $("#formakun").one("submit", function(e){
      e.preventDefault();
      swal({
        title: 'KONFIRMASI',
        text: 'Apakah anda yakin ingin menginputkan data ini?',
        icon: 'warning',
        buttons: true,
        cancelButtonText:'BATAL',
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal({title: "Sukses", text: "Data Berhasil Dinput", type:
          "success"}).then(function(){
            $('#formakun').submit();
          });
        }
      });
    });

    $('#simpanedt').click(function() {
      swal({
        title: 'KONFIRMASI',
        text: 'Apakah anda yakin ingin mengedit data ini?',
        icon: 'warning',
        buttons: true,
        cancelButtonText:'BATAL',
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal({title: "Sukses", text: "Data Berhasil Diedit", type: "success"}).then(function(){
            var id_dataEmployee = $('#id_dataEmployee').val();
            var name = $('#name').val();
            var birth_place = $('#birth_place').val();
            var birth_date = $('#birth_date').val();
            var address = $('#address').val();
            var phone_number = $('#phone_number').val();
            var email = $('#email').val();
            var password = $('#password').val();
            var divisi = $('#divisi').val();
            $.ajax({
              url : "{{ url('/rental/updatekaryawan') }}" + "/" + id_dataEmployee,
              type : "POST",
              data : {name:name,birth_place:birth_place,birth_date:birth_date,address:address,phone_number:phone_number,email:email,password:password,divisi:divisi},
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
          url : "{{ url('/rental/editkaryawan') }}" + "/" + id,
          type:"GET",
          success:function(data) {
            var data = JSON.parse(data);
            console.log(data);
            $('#id_dataEmployee').val(data['data']['idpegawai']);
            $('#id_account').val(data['data']['idakun']);
            $('#name').val(data['data']['nama']);
            $('#birth_place').val(data['data']['tempat_lahir']);
            $('#birth_date').val(data['data']['tanggal_lahir']);
            $('#address').val(data['data']['alamat']);
            $('#phone_number').val(data['data']['nohp']);
            $('#email').val(data['data']['email']);
            $('#password').val('');
            $('#divisi').val(data['data']['divisi']);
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
      title: 'Anda yakin?',
      text: 'Data yang telah dihapus tidak dapat dikembalikan lagi',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
        swal('Sukses', 'Data berhasil Di hapus', 'success').then( function(){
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
        // window.location.reload();
      }
    });
  }
</script>

<script>
  $('#modalhps').on('show.bs.modal', function(e) {
    var id = $(e.relatedTarget).data('id');
    $('#modalhps').val(id);
    $('#form-hps').attr('action', "{{url('/rental/deletekaryawan')}}" +"/"+id);
  });
</script>
@endsection