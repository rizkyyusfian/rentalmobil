@extends('user.template')
@section('databooking','active')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('isi')
<form id="form-pengembalian" action="{{ url('/user/postpengembalian') }}" method="POST">
  @csrf
  <div class="row">   
    <div class="col-12 col-md-4 col-lg-4">
      <div class="card card-primary">
        <div class="card-header">
          <h4>Informasi Transaksi</h4>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label>Nomor Transaksi</label>
            <input type="text" name="idtransaksi" class="form-control" readonly value="{{ $pengembalian->idtransaksi }}">
          </div>
          <div class="form-group">
            <label>Tanggal Transaksi</label>
            <input type="text" class="form-control" readonly value="{{ $pengembalian->tanggal_transaksi }}">
            <input type="text" hidden name="idmobil" class="form-control" readonly value="{{ $pengembalian->idmobils }}">
            <input type="text" hidden name="idpengembalian" class="form-control" readonly value="{{ $idpengembalian }}">
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-8 col-lg-8">
      <div class="card card-primary">
        <div class="card-header">
            <h4>Detail Mobil yang Disewa</h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped" id="table-1" style="width: 100%">
              <thead>
                <tr>
                  
                  <th style="text-align: center">Nama Mobil</th>
                  <th style="text-align: center">Tanggal Booking</th>
                  <th style="text-align: center">Tanggal Kembali</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="text-align: center">{{ $pengembalian->nama_mobil }}</td>
                  <td style="text-align: center">{{ $pengembalian->tanggal_pinjam }}</td>
                  <td style="text-align: center">{{ $pengembalian->tanggal_kembali }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-12 col-lg-12">
      <button class="btn btn-primary btn-block">S I M P A N</button>
    </div>
  </div>
</form>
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
      $('#status').on('change',function() {
        if (this.value == "ada") {
          document.getElementById("biayatambahan").value = 0;
          document.getElementById("biayatambahan").readOnly = true;
        } else {
          document.getElementById("biayatambahan").value = null;
          document.getElementById("biayatambahan").readOnly = false;
        }
      });

      $("#form-pengembalian").one("submit", function(e){
        e.preventDefault();
        swal({
          title: 'KONFIRMASI',
          text: 'Apakah anda yakin ingin mengembalikan mobil?',
          icon: 'warning',
          buttons: true,
          cancelButtonText:'BATAL',
          dangerMode: true,
        }).then((willDelete) => {
          if (willDelete) {
            swal({title: "Sukses", text: "Data berhasil dinput", type:
            "success"}).then(function(){
              $('#form-pengembalian').submit();
            });
          }
        });
      });
  });
</script>
@endsection