@extends('rental.template')
@section('rawatmobil','active')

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
            <h4>Data Perawatan Mobil</h4>
          </div>
          <div class="col-3" style="text-align: right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i class="fa fa-plus"></i> Tambah Data</button>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped text-center" id="table-1" style="width: 100%">
              <thead>
                <tr>
                <th class="text-center" style="width: 5%">#</th>
                <th style="width: 20%">Nama Mobil</th>
                <th style="width: 20%">Nomor Polis</th>
                <th style="width: 10%">Tanggal Perawatan</th>
                <th style="width: 10%">Tanggal Selesai</th>
                <th style="width: 20%">Keterangan Perawatan</th>
                <th style="width: 20%">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @php $no = 1; @endphp
                @foreach ($rawat as $item)
                  <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ ucfirst($item->merk_mobil) }} {{ $item->nama_mobil }}</td>
                    <td>{{ $item->plat_nomor }}</td>
                    <td>{{ $item->tanggal_perawatan }}</td>
                    <td>{{ $item->tanggal_perawatan_selesai }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>
                      @if ($item->tanggal_perawatan_selesai == null)
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modaledit"  data-id="{{$item->idmobil_rawats}}" ><i class="fa fa-edit"></i> Selesai Perawatan</button> &nbsp;&nbsp;&nbsp;
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalhps" data-id="{{$item->idmobil_rawats}}"><i class="fa fa-trash"></i> Hapus</button>
                      @else
                        Mobil Sudah Selesai Perawatan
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

@section('modal')
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="myLargeModalLabel">Input Data Perawatan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formakun" method="POST" action="{{ url('/rental/createrawatmobil') }}" enctype="multipart/form-data">
          @csrf

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Mobil</label>
            <div class="col-sm-9" style="Z-index:999; position:relative">
              <select required name="idmobil" id="" class="form-control" style="width: 100%">
                <option value="">Pilih Nama Mobil</option>
                @foreach ($mobil as $item)
                  <option value="{{ $item->idmobils }}">{{ $item->nama_mobil }} | Nopol: {{ $item->plat_nomor }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal Perawatan</label>
            <div class="col-sm-9">
              <input required type="date" class="form-control" name="tanggal">
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Keterangan Perawatan</label>
            <div class="col-sm-9">
              
              <textarea required name="keterangan"  cols="30" rows="10" class="form-control"></textarea><br>
              <div style="font-size: 12px;">
                  <span style="color:red;">*</span>Contoh Pengisian Keterangan :
                  <div style="font-size: 11px;">1. Ganti oli</div>
                  <div style="font-size: 11px;">2. Pengecekan & ganti ban per 6 bulan</div>
                  <div style="font-size: 11px;">3. Perawatan kerusakan body</div>
              </div>
            </div>
          </div>

          <div class="card-footer" style="text-align: center">
            <button type="submit" class="btn btn-block btn-primary">S I M P A N</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<div id="modaledit" class="modal fade bd-edit-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="form-edit">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Edit Perawatan Mobil</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
        
          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Mobil</label>
            <div class="col-sm-9">
              <input type="hidden" class="form-control" name="idmobil" id="idmobil">
              <input type="text" class="form-control" name="namamobil" id="namamobil" readonly>
              <input type="text" name="" id="idrawat" hidden>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal Selesai Perawatan</label>
            <div class="col-sm-9">
              <input required type="date" class="form-control" name="tanggal" id="tanggal">
            </div>
          </div>
        </div>

        <div class="card-footer" style="text-align: center">
          <button type="button" id="simpanedt" class="btn btn-block btn-primary">S I M P A N</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div id="modalhps" class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <form id="form-hps" action="" method="POST">
         @csrf
         <div class="modal-header">
          <h5 class="modal-title" id="mySmallModalLabel">Konfirmasi</h5>
        </div>
        <div class="modal-body">
          <p>Apakah Data Ini Mau Dihapus ?</p>
          <div class="modal-footer bg-whitesmoke br">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
        </div>
      </form>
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
    headers: {'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content')}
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
        swal({title: "Sukses", text: "Data Berhasil Diedit", type:
        "success"}).then(function(){
          var id_rawat = $('#idrawat').val();
          var idmobil = $('#idmobil').val();
          var tanggal = $('#tanggal').val();
          var keterangan = "";
          $.ajax({
            url : "{{ url('/rental/updaterawat') }}" + "/" + id_rawat,
            type : "POST",
            data : {idmobil:idmobil,tanggal:tanggal,keterangan:keterangan},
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
      url : "{{ url('/rental/editrawat') }}" + "/" + id,
      type:"GET",
      success:function(data) {
        var data = JSON.parse(data);
        console.log(data);
        $('#idrawat').val(data['data']['idmobil_rawats']);
        $('#idmobil').val(data['data']['mobils_idmobil']);
        $('#namamobil').val(data['data']['nama_mobil'] + " | Nopol: " + data['data']['plat_nomor']);
        $('#keterangan').val(data['data']['keterangan']);
        $('#tanggal').val(data['data']['tanggal_perawatan']);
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
  var id = $(e.relatedTarget).data('id');
  $('#modalhps').val(id);
  $('#form-hps').attr('action', "{{url('/rental/deleterawat')}}" +"/"+id);
});
</script>
@endsection