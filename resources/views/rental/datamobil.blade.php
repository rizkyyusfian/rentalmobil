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
      <div class="card card-primary">
        <div class="card-header">
          <div class="col-9">
            <h4>Data Mobil</h4>
          </div>
          <div class="col-3" style="text-align: right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i class="fa fa-plus"></i> Tambah Data</button>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped text-center" id="table-1" style="width: 190%">
              <thead>
                <tr>
                  <th class="text-center" style="width: 5%">#</th>
                  <th style="width: 8%">Nama Mobil</th>
                  <th style="width: 10%">Type Mobil | Tahun </th>
                  <th style="width: 10%">harga / hari</th>
                  <th style="width: 10%">harga / jam</th>
                  <th style="width: 10%">Kelengkapan</th>
                  <th style="width: 10%">Kondisi</th>
                  <th style="width: 10%">Detail Kondisi</th>
                  <th style="width: 20%">Foto/Warna Mobil</th>
                  <th style="width: 15%">Plat Nomor</th>
                  <th style="width: 15%">Kapasitas</th>
                  <th style="width: 20%">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @php $no = 1; @endphp
                @foreach ($mobil as $item)
                  <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->nama_mobil }}</td>
                    <td>{{ $item->jenis_mobil }} | {{ $item->tahun_mobil }}</td>
                    <td>Rp. {{ number_format($item->harga_per_hari) }}</td>
                    <td>Rp. {{ number_format($item->harga_per_jam) }}</td>
                    <td>{{ $item->kelengkapan_mobil}}</td>
                    <td>{{ $item->kondisi_mobil }}</td>
                    <td>{{ $item->detail_kondisi }}</td>
                    <td><img src="{{ url('frontend/img/product/'.$item->foto ) }}" alt="" width="50%" ></td>
                    <td>{{ $item->plat_nomor }}</td>
                    <td>{{ $item->kapasitas }}</td>
                    <td>
                      <a href="{{ url('/rental/editmobil/'.$item->idmobils) }}" class="btn btn-primary"><i class="fa fa-edit"></i> Edit</a>&nbsp;&nbsp;&nbsp;
                      <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalhps" data-id="{{$item->idmobils}}"><i class="fa fa-trash"></i> Hapus</button>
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
      <form id="formakun" method="POST" action="{{ url('/rental/createmobil') }}" enctype="multipart/form-data">
        @csrf 
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Input Data Mobil</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
                
          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Mobil</label>
            <div class="col-sm-9">
              <input required type="text" name="nama_mobil" class="form-control" id="inputEmail3" placeholder="Nama Mobil">
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Tahun Mobil</label>
            <div class="col-sm-9">
              <input required type="text" name="tahun_mobil" class="form-control" id="inputEmail3" placeholder="Tahun Mobil" onkeypress="return hanyaAngka(event)">
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Merk Mobil</label>
            <div class="col-sm-9">
              <select required name="merk_mobil" id="" class="form-control">
                <option value=""> Pilih Merk Mobil </option>
                <option value="toyota"> Toyota </option>
                <option value="suzuki"> Suzuki </option>
                <option value="honda"> Honda </option>
                <option value="daihatsu"> Daihatsu </option>
                <option value="nissan"> Nissan </option>
                <option value="jeep"> Jeep </option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Jenis Mobil</label>
            <div class="col-sm-9">
              <select required name="jenis_mobil" id="" class="form-control">
                  <option value=""> Pilih Jenis Mobil </option>
                  <option value="automatic"> Automatic </option>
                  <option value="manual"> Manual </option>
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
                <input required id="rupiah" type="text" class="form-control" name="hargaperjam">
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
                <input required id="rupiah1" type="text" class="form-control" name="hargaperhari">
              </div>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Plat Nomor</label>
            <div class="col-sm-9">
              <input required type="text" name="stok" class="form-control" id="inputEmail3" placeholder="Plat nomor" >
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Kapasitas</label>
            <div class="col-sm-9">
              <input required type="number" name="kapasitas" class="form-control" id="inputEmail3" placeholder="Kapasitas" >
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Kondisi Mobil</label>
            <div class="col-sm-9">
              <select required name="kondisi_mobil" class="form-control">
                <option>Pilih Salah satu</option>
                <option value="baik">Baik</option>
                <option value="rusak">Rusak</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Detail Kondisi Mobil</label>
            <div class="col-sm-9">
              <textarea required name="detail_kondisi" id="" cols="30" rows="10" class="form-control" placeholder="Jika tidak ada kerusakan, isi dengan 'tidak ada kerusakan'."></textarea>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Kelengkapan Mobil</label>
            <div class="col-sm-9">
              <textarea required name="kelengkapan_mobil" id="" cols="30" rows="10" class="form-control" placeholder="Contoh pengisian: STNK/Ban Serep/Kunci Serep."></textarea>
            </div>
          </div>

          <div class="form-group row">
            <label for="inputEmail3" class="col-sm-3 col-form-label">Foto/Warna Mobil</label>
            <div class="col-sm-9">
              <input required type="file" id="fileInput" name="foto"> <br>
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
        </div>
        <div class="modal-footer bg-whitesmoke br">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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
      headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content')  }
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
            swal({title: "Sukses", text: "Data Berhasil Dinput", 
            type:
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
          swal({title: "Sukses", text: "Data Berhasil Diedit", 
            type:"success"}).then(function(){
              var idrental = $('#idrental').val();
              var id_account = $('#id_account').val();
              var namarental = $('#namarental').val();
              var namaowner = $('#namaowner').val();
              var address = $('#address').val();
              var phone_number = $('#phone_number').val();
              $.ajax({
                url : "{{ url('/rental/updaterental') }}" + "/" + idrental,
                type : "POST",
                data : { id_account:id_account,namarental:namarental,namaowner:namaowner,address:address,phone_number:phone_number},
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
      }
    });
  }
</script>

<script>
$('#modalhps').on('show.bs.modal', function(e) {
  var id = $(e.relatedTarget).data('id');

  $('#modalhps').val(id);
  $('#form-hps').attr('action', "{{url('/rental/deletemobil')}}" +"/"+id);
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
