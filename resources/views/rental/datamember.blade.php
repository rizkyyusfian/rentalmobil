@extends('rental.template')
@section('datamember','active')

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
            <h4>Data Member Pelanggan</h4>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped" id="table-1" style="width: 100%">
              <thead>
                <tr>
                  <th class="text-center" style="width: 5%">#</th>
                  <th style="text-align: center" style="width: 10%">Nama Pelanggan</th>
                  <th style="text-align: center" style="width: 20%">No Handphone</th>
                  <th style="text-align: center" style="width: 10%">Diskon yang Diberikan</th>
                  <th style="text-align: center" style="width: 30%">Kartu Identitas Pelanggan</th>
                  <th style="text-align: center" style="width: 20%">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @php $no =1; @endphp
                @foreach ($member as $item)
                  <tr>
                    <td style="text-align: center">{{ $no++ }}</td>
                    <td style="text-align: center">{{ $item->nama }}</td>
                    <td style="text-align: center">{{ $item->notelp }}</td>
                    <td style="text-align: center">{{ $item->diskon }} %</td>
                    <td style="text-align: center"><img src="{{ url('frontend/img/product/'.$item->kartu_identitas ) }}" alt="" width="50%" ></td>
                    <td>
                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modaledit"  data-id="{{$item->idpelanggan}}" ><i class="fa fa-edit"></i> Tentukan Diskon</button>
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
<div id="modaledit" class="modal fade bd-edit-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="form-hps" action="" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="mySmallModalLabel">Form Diskon Pelanggan</h5>
        </div>
        <div class="modal-body">
          <input type="text" id="idtransaksi" hidden>
          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Tentukan Diskon</label>
            <div class="col-sm-4">
              <div class="input-group colorpickerinput">
                <input type="number" class="form-control" value="0" id="discount">
                <div class="input-group-append">
                  <div class="input-group-text">%</div>
                </div>
              </div>
            </div>
          </div>
        <div class="modal-footer ">
          <button type="button" id="btnjadwal" class="btn btn-primary">Simpan</button>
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

    $('#btnjadwal').click(function() {
      swal({
        title: 'KONFIRMASI',
        text: 'Apakah anda yakin ingin menyimpan data ini?',
        icon: 'warning',
        buttons: true,
        cancelButtonText:'BATAL',
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal({title: "Sukses", text: "Data Berhasil Disimpan", type:
          "success"}).then(function(){
            var discount = $('#discount').val();
            var idtransaksi = $('#idtransaksi').val();
              $.ajax({
                url : "{{ url('/rental/tentukandiskon') }}" + "/" + idtransaksi,
                type : "POST",
                data : {discount:discount},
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

  function tampildata(id) {
    $.ajax({
        url : "{{ url('/rental/tampilmember') }}" + "/" + id,
        type:"GET",
        success:function(data) {
          var data = JSON.parse(data);
          console.log(data);
          $('#idtransaksi').val(data['data']['idpelanggan']);
        },
        error:function(data) {
          console.log(data);
        }
    });
  }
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

    fileInput.addEventListener('change', function(e)
    {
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