@extends('rental.template')
@section('transaksi','active')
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
            <h4>Data Transaksi Proses</h4>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped text-center" id="table-1" style="width: 100%">
              <thead>
                <tr>
                  <th class="text-center" style="width: 5%">#</th>
                  <th style="width: 10%">Nota</th>
                  <th style="width: 10%">Nama</th>
                  <th style="width: 10%">Telepon</th>
                  <th style="width: 15%">Tanggal Transaksi</th>
                  <th style="width: 10%">Total Awal</th>
                  <th style="width: 10%">Total Akhir</th>
                  <th style="width: 10%">Status Mobil</th>
                  <th style="width: 35%">Bukti Transaksi</th>
                  <th style="width: 15%">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @php $no =1; @endphp
                @foreach ($transaksi as $item)
                  <tr>
                    <td>{{ $no++ }}</td>
                    <td><a href="#modalDetail" data-toggle="modal" onclick="DetailForm({{ $item->idtransaksi  }})">NOTA{{ $item->idtransaksi }}</a></td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->notelp }}</td>
                    <td>{{ $item->tanggal_transaksi }}</td>
                    <td>Rp. {{ number_format($item->total_awal) }}</td>
                    <td>Rp. {{ number_format($item->total_akhir) }}</td>
                    <td>{{ ucfirst($item->sts_mobil) }}</td>
                    <td><img src="{{ url('frontend/img/transaksi/'.$item->bukti_transfer ) }}" alt="" width="50%" ></td>
                    <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalhps" data-id="{{$item->idtransaksi}}">Validasi Bukti TF</button></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card card-primary">

        <div class="card-header">
          <div class="col-9">
            <h4>Data Transaksi Sudah Proses</h4>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped text-center" id="table-2" style="width: 100%">
              <thead>
                <tr>
                  <th class="text-center" style="width: 5%">#</th>
                  <th style="width: 10%">Nota</th>
                  <th style="width: 10%">Nama</th>
                  <th style="width: 10%">Telepon</th>
                  <th style="width: 10%">Tanggal Transaksi</th>
                  <th style="width: 10%">Jam Transaksi</th>
                  <th style="width: 10%">Total Awal</th>
                  <th style="width: 10%">Total Akhir</th>
                  <th style="width: 10%">Status Mobil</th>
                  <th style="width: 35%">Bukti Transaksi</th>
                </tr>
              </thead>
              <tbody>
                @php $no =1; @endphp
                @foreach ($transaksisudah as $item)
                <tr>
                  <td>{{ $no++ }}</td>
                  <td><a href="#modalDetail" data-toggle="modal" onclick="DetailForm({{ $item->idtransaksi  }})">NOTA{{ $item->idtransaksi }}</a></td>
                  <td>{{ $item->nama }}</td>
                  <td>{{ $item->notelp }}</td>
                  <td>{{ $item->tanggal_transaksi }}</td>
                  <td>{{ substr($item->created_at, 11)}}</td>
                  <td>Rp. {{ number_format($item->total_awal) }}</td>
                  <td>Rp. {{ number_format($item->total_akhir) }}</td>
                  <td>{{ ucfirst($item->sts_mobil) }}</td>
                  <td><img src="{{ url('frontend/img/transaksi/'.$item->bukti_transfer ) }}" alt="" width="100%" ></td>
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
  <!-- DETAIL MODAL-->
  <div class="modal fade" id="modalDetail" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="modalContent">
        </div>
    </div>
  </div>

  <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Input Data Mobil</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="formakun" method="POST" action="{{ url('/rental/createmobil') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Rental</label>
              <div class="col-sm-9">
                  <select name="idrental" id="" class="form-control" style="width: 100%">
                    <option value="">Pilih Nama Rental</option>
                  </select>
              </div>
            </div>
            <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Mobil</label>
                <div class="col-sm-9">
                  <input type="text" name="nama_mobil" class="form-control" id="inputEmail3" placeholder="Nama Mobil">
                </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Type Mobil</label>
                <div class="col-sm-9">
                  <input type="text" name="type_mobil" class="form-control" id="inputEmail3" placeholder="Type Mobil">
                </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Tahun Mobil</label>
                <div class="col-sm-9">
                  <input type="text" name="tahun_mobil" class="form-control" id="inputEmail3" placeholder="Tahun Mobil" onkeypress="return hanyaAngka(event)">
                </div>
              </div>

              <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Harga / Jam</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                        Rp
                      </div>
                    </div>
                    <input id="rupiah" type="text" class="form-control" name="hargaperjam">
                  </div>
                </div>
              </div>
              <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Harga / Hari</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                        Rp
                      </div>
                    </div>
                    <input id="rupiah1" type="text" class="form-control" name="hargaperhari">
                  </div>
                </div>
              </div>

              <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Stok</label>
                <div class="col-sm-9">
                  <input type="text" name="stok" class="form-control" id="inputEmail3" placeholder="Stok" onkeypress="return hanyaAngka(event)">
                </div>
              </div>

              <div class="form-group row">
                <label for="inputEmail3" class="col-sm-3 col-form-label">Foto</label>
                <div class="col-sm-9">
                    <input type="file" id="fileInput" name="foto"> <br>
                <div id="output" class="section-wrapper"></div>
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

  <div id="modalhps" class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <form id="form-hps" action="" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="mySmallModalLabel">Konfirmasi</h5>
          </div>
          <div class="modal-body">
            <p>Validasi Bukti Transfer</p>
          </div>
          <div class="modal-footer bg-whitesmoke br">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
        </form>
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
      headers: {
      'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content')  }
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
            var idrental = $('#idrental').val();
            var id_account = $('#id_account').val();
            var namarental = $('#namarental').val();
            var namaowner = $('#namaowner').val();
            var address = $('#address').val();
            var phone_number = $('#phone_number').val();
            $.ajax({
              url : "{{ url('/rental/updaterental') }}" + "/" + idrental,
              type : "POST",
              data : {id_account:id_account,namarental:namarental,namaowner:namaowner,address:address,phone_number:phone_number},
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
  });

  function DetailForm(id) {
    $.ajax({
      type:'POST',
      url:'{{ url("rental/detailnota")}}',
      data:{
        '_token':'<?php echo csrf_token() ?>',
        'id':id
      },
      success: function(data){
        // alert('tes');
        console.log(data.status);
        console.log(data.msg);
        $('#modalContent').html(data.msg)
      }
    });
  }

  function hanyaAngka(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode
      if (charCode > 31 && (charCode < 48 || charCode > 57))
      return false;
    return true;
  }

  function deletex(id){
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
          // window.location.reload();
        }
      });
  }
</script>

<script>
  $('#modalhps').on('show.bs.modal', function(e) {
    var id = $(e.relatedTarget).data('id');
    $('#modalhps').val(id);
    $('#form-hps').attr('action', "{{url('/rental/updatetrans')}}" +"/"+id);
  });
</script>

<script>
var rupiah = document.getElementById("rupiah");
var rupiah1 = document.getElementById("rupiah1");
rupiah.addEventListener("keyup", function(e) {
  // tambahkan 'Rp.' pada saat form di ketik
  // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
  rupiah.value = formatRupiah(this.value, "");
});
rupiah1.addEventListener("keyup", function(e) {
  // tambahkan 'Rp.' pada saat form di ketik
  // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
  rupiah1.value = formatRupiah(this.value, "");
});

  function formatRupiah(angka, prefix) {
  var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  // tambahkan titik jika yang di input sudah menjadi angka ribuan
  if (ribuan) {
    separator = sisa ? "." : "";
    rupiah += separator + ribuan.join(".");
  }

  rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
  return prefix == undefined ? rupiah : rupiah ?  rupiah : "";
}
</script>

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
@endsection