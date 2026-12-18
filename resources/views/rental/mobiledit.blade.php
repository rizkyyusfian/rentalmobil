
@extends('rental.template')
@section('mobil','active')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('isi')
<div class="section-body">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <form id="formakun" method="POST" action="{{ url('/rental/updatemobil/'.$data->idmobils) }}" enctype="multipart/form-data">
          @csrf
          <div class="card-header">
            <div class="col-9">
              <h4>Data Mobil</h4>
            </div>
            <div class="col-3" style="text-align: right"></div>
          </div>

          <div class="card-body">
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Mobil</label>
              <div class="col-sm-9">
                <input type="text" name="nama_mobil" class="form-control" id="inputEmail3" placeholder="Nama Mobil" value="{{ $data->nama_mobil }}">
              </div>
            </div>
              
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tahun Mobil</label>
              <div class="col-sm-9">
                <input type="text" name="tahun_mobil" class="form-control" id="inputEmail3" placeholder="Tahun Mobil"  value="{{ $data->tahun_mobil }}" onkeypress="return hanyaAngka(event)">
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Merk Mobil</label>
              <div class="col-sm-9">
                <select name="merk_mobil" id="" class="form-control">
                  <option value=""> Pilih Merk Mobil </option>
                  <option value="toyota" {{ $data->merk_mobil == "toyota" ? 'selected':'' }} > Toyota </option>
                  <option value="suzuki" {{ $data->merk_mobil == "suzuki" ? 'selected':'' }} > Suzuki </option>
                  <option value="honda" {{ $data->merk_mobil == "honda" ? 'selected':'' }} > Honda </option>
                  <option value="daihatsu" {{ $data->merk_mobil == "daihatsu" ? 'selected':'' }} > Daihatsu </option>
                  <option value="nissan" {{ $data->merk_mobil == "nissan" ? 'selected':'' }} > Nissan </option>
                  <option value="jeep" {{ $data->merk_mobil == "jeep" ? 'selected':'' }} > Jeep </option>
                </select>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Jenis Mobil</label>
              <div class="col-sm-9">
                <select name="jenis_mobil" id="" class="form-control">
                  <option value=""> Pilih Jenis Mobil </option>
                  <option value="automatic" {{ $data->jenis_mobil == "automatic" ? 'selected':'' }} > Automatic </option>
                  <option value="manual" {{ $data->jenis_mobil == "manual" ? 'selected':'' }} > Manual </option>
                </select>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Harga / Jam</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Rp</div>
                  </div>
                  <input id="rupiah" type="text" class="form-control" name="hargaperjam"  value="{{ $data->harga_per_jam }}">
                </div>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Harga / Hari</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Rp</div>
                  </div>
                  <input id="rupiah1" type="text" class="form-control" name="hargaperhari"  value="{{ $data->harga_per_hari }}">
                </div>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Plat Nomor</label>
              <div class="col-sm-9">
                <input type="text" name="stok" class="form-control" id="inputEmail3" placeholder="Stok"  value="{{ $data->plat_nomor }}" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Kapasitas</label>
              <div class="col-sm-9">
                <input required type="number" name="kapasitas" class="form-control" id="inputEmail3" placeholder="Kapasitas" >
              </div>
            </div>

            {{-- <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Kondisi Mobil</label>
              <div class="col-sm-9">
                <textarea name="kondisi_mobil" id="" cols="30" rows="10" class="form-control">{{ $data->kondisi_mobil }}</textarea>
              </div>
            </div> --}}

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Kondisi Mobil</label>
              <div class="col-sm-9">
                <select required name="kondisi_mobil" class="form-control">
                  <option value="{{ $data->kondisi_mobil }}"> {{ ucfirst($data->kondisi_mobil) }} </option>
                  <option>Pilih Salah satu</option>
                  <option value="baik">Baik</option>
                  <option value="rusak">Rusak</option>
                </select>
                {{-- <textarea required name="kondisi_mobil" id="" cols="30" rows="10" ></textarea> --}}
              </div>
            </div>
  
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Detail Kondisi Mobil</label>
              <div class="col-sm-9">
                <textarea required name="detail_kondisi" id="" cols="30" rows="10" class="form-control">{{ $data->detail_kondisi }}</textarea>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Kelengkapan Mobil</label>
              <div class="col-sm-9">
                <textarea name="kelengkapan_mobil" id="" cols="30" rows="10" class="form-control">{{ $data->kelengkapan_mobil }}</textarea>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Foto</label>
              <div class="col-sm-9">
                <img src="{{ url('frontend/img/product/'.$data->foto) }}" alt="" height="200px">
                <br>
                <input type="file" id="fileInput" name="foto">
                <div id="output" class="section-wrapper" style="width: 100px;"></div>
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

    $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') }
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
        swal({title: "Sukses", text: "Data Berhasil Dinput", type: "success"}).then(function(){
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