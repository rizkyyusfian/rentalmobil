
@extends('rental.template')
@section('karyawan','active')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('isi')
<div class="section-body">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <form id="formakun" method="POST" action="{{ url('/rental/updatekaryawan/'.$data->idpegawai ) }}" enctype="multipart/form-data">
          @csrf
          <div class="card-header">
            <div class="col-9">
              <h4>Data Karyawan</h4>
            </div>
            <div class="col-3" style="text-align: right"></div>
          </div>

          <div class="card-body">
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Nama</label>
              <div class="col-sm-9">
                <input  type="text" name="name" class="form-control" id="inputEmail3" placeholder="nama" value="{{$data->nama}}">
              </div>
            </div>
  
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tempat Lahir</label>
              <div class="col-sm-9">
                <input  type="text" name="birth_place" class="form-control" id="inputEmail3" placeholder="tempat lahir" value="{{$data->tempat_lahir}}">
              </div>
            </div>
  
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal Lahir</label>
              <div class="col-sm-9">
                <input  type="date" name="birth_date" class="form-control" id="inputEmail3" placeholder="Username" value="{{$data->tanggal_lahir}}">
              </div>
            </div>
  
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Alamat</label>
              <div class="col-sm-9">
                <input  type="text" name="address" class="form-control" id="inputEmail3" placeholder="alamat" value="{{$data->alamat}}">
              </div>
            </div>
  
            <div class="form-group row" >
              <label class="col-sm-3 col-form-label">Nomor Telepon</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">
                      <i class="fas fa-phone"></i>
                    </div>
                  </div>
                  <input type="text" name="phone_number" class="form-control phone-number" onkeypress="return hanyaAngka(event)" value="{{$data->no_telp}}">
                </div>
              </div>
            </div>
  
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Email</label>
              <div class="col-sm-9">
                <input  type="email" name="email" class="form-control" id="inputEmail3" placeholder="Email" value="{{$data->email}}">
              </div>
            </div>
  
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Divisi</label>
              <div class="col-sm-9">
                Divisi Saat Ini : {{$data->divisi}}
                <select  name="divisi" id="divisi" class="form-control">
                  <option value="">Pilih Salah Satu divisi</option>
                  <option value="manajer">Manajer</option>
                  <option value="sopir">Sopir</option>
                </select>
              </div>
            </div>
  
            <div class="form-group row" id="sopir" hidden>
              <label for="inputEmail3" class="col-sm-3 col-form-label">Harga Sopir</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Rp</div>
                  </div>
                  <input type="text" name="hargasopir" class="form-control" id="rupiah" placeholder="Harga Sopir" value="{{$data->harga_sopir}}">
                </div>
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

  $('#divisi').on('change', function(){
    if (this.value == "manajer") {
      document.getElementById('sopir').hidden = true;
    } else {
      document.getElementById('sopir').hidden = false;
    }
  });

    $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') }
  });

  $("#formakun").one("submit", function(e){
    e.preventDefault();
    swal({
      title: 'KONFIRMASI',
      text: 'Apakah anda yakin ingin mengubah data ini?',
      icon: 'warning',
      buttons: true,
      cancelButtonText:'BATAL',
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        swal({title: "Sukses", text: "Data berhasil diubah", type: "success"}).then(function(){
          $('#formakun').submit();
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

    fileInput.addEventListener('change', function(e){
      var file = fileInput.files[0];
      var imageType = /image.*/;
      if (file.type.match(imageType)) {
        var reader = new FileReader();
        reader.onload = function(e) {
          output.innerHTML = "";
          var img = new Image();
          img.src = reader.result;
          img.height = 200;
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