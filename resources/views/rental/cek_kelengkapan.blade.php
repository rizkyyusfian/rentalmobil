@extends('rental.template')
@section('pengembalian','active')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('isi')
<div class="section-body">
  <form id="formcekkelengkapan" action="{{ url('/rental/postcekkelengkapan/'.$pengembalian->idpengembalians )}}" method="POST">
    @csrf
    <div class="row">
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card card-primary">

          <div class="card-header">
            <h4>Kelengkapan Mobil</h4>
          </div>

          <div class="card-body">
            <div class="form-group row mb-4">
              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Nama Barang</label>
              <div class="col-sm-12 col-md-7">
                <input type="text" readonly class="form-control" name="nama_barang" value="{{ $pengembalian->kelengkapan_mobil }}">
                <input type="text" class="form-control" hidden name="idpengembalian" value=" {{ $pengembalian->idpengembalians }} ">
              </div>
            </div>

            <div class="form-group row mb-4">
              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status Barang</label>
              <div class="col-sm-12 col-md-7">
                  <select name="status" class="form-control" id="status">
                      <option value="">Pilih Status Kelengkapan</option>
                      <option value="ada">ada</option>
                      <option value="tidak">tidak</option>
                  </select>
              </div>
            </div>

            <div class="form-group row mb-4">
              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Keterangan</label>
              <div class="col-sm-12 col-md-7">
                <textarea class="form-control" name="keterangan_kelengkapan" id="keterangan_kelengkapan" cols="30" rows="10"></textarea>
              </div>
            </div>

            <div class="form-group row mb-4">
              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Biaya Tambahan</label>
              <div class="col-sm-12 col-md-7">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Rp</div>
                  </div>
                  <input type="text" class="form-control" id="rupiah1" name="biaya_tambahankelengkapan">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-12 col-lg-12">
        <div class="card card-primary">
          <div class="card-header">
            <h4>Kondisi Mobil</h4>
          </div>

          <div class="card-body">
              <div style="font-size: 12px;">
              <div class="form-group row mb-4">
              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status Kondisi</label>
              <div class="col-sm-12 col-md-7">
                  <select name="kondisi" class="form-control" id="kondisi">
                      <option value="">Pilih Status Kondisi</option>
                      <option value="baik">Baik</option>
                      <option value="rusak">Rusak/Tidak Tepat Waktu</option>
                  </select>
              </div>      
            </div>

            <div class="form-group row mb-4">
              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Keterangan</label>
              <div class="col-sm-12 col-md-7">
                <textarea class="form-control" name="keterangan_kondisi" id="keterangan_kondisi" cols="30" rows="10"></textarea>
                <div style="font-size: 12px;">
                  <span style="color:red;">*</span>Contoh Pengisian Keterangan :
                  <div style="font-size: 13px;">1. JIKA berkaitan dengan fisik mobil tersebut, maka diisi dengan detail rusak atau lecet dibagian mana. Contoh: lecet di bagian bemper kanan depan./div>
                  <div style="font-size: 13px;">2. JIKA berkaitan dengan terlambatnya pengembalian mobil, maka diisi dengan detail berapa hari keterlambatan dan tanggalnya. Contoh: Terlambat mengembalikan 2 hari. Seharusnya dikembalikan tanggal x, tetapi dikembalikan tanggal x.</div>
              </div>
            </div>
              </div>
            </div>

            <div class="form-group row mb-4">
              <label for="inputEmail3" class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Biaya Tambahan</label>
              <div class="col-sm-12 col-md-7">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">Rp</div>
                  </div>
                  <input id="rupiah" type="text" class="form-control" name="biaya_tambahankondisi">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> 
    </div>
  </div>
  <div class="col-12 col-md-12 col-lg-12">
    <button class="btn btn-primary btn-block" type="submit" >S I M P A N</button>
  </div>
</form>
@endsection

@section('modal')
    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
              aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Input Data Pegawai</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">


                   <form id="formakun" method="POST" action="{{ url('/rental/createkaryawan') }}" enctype="multipart/form-data">
                      @csrf
                            <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Nama</label>
                                <div class="col-sm-9">
                                  <input type="text" name="name" class="form-control" id="inputEmail3" placeholder="nama">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Tempat Lahir</label>
                                <div class="col-sm-9">
                                  <input type="text" name="birth_place" class="form-control" id="inputEmail3" placeholder="tempat lahir">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal Lahir</label>
                                <div class="col-sm-9">
                                  <input type="date" name="birth_date" class="form-control" id="inputEmail3" placeholder="Username">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Alamat</label>
                                <div class="col-sm-9">
                                  <input type="text" name="address" class="form-control" id="inputEmail3" placeholder="alamat">
                                </div>
                              </div>
                              <div class="form-group row" >
                                <label class="col-sm-3 col-form-label">Nomor Telephone</label>
                                <div class="col-sm-9">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <div class="input-group-text">
                                      <i class="fas fa-phone"></i>
                                    </div>
                                  </div>
                                  <input type="text" name="phone_number" class="form-control phone-number">
                                </div>
                                </div>
                              </div>
                              <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Email</label>
                                    <div class="col-sm-9">
                                      <input type="email" name="email" class="form-control" id="inputEmail3" placeholder="Email">
                                    </div>
                                  </div>
                                <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-3 col-form-label">Password</label>
                                        <div class="col-sm-9">
                                          <input type="password" name="password" class="form-control" id="inputEmail3" placeholder="Password">
                                        </div>
                                </div>
                                <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-3 col-form-label">Divisi</label>
                                        <div class="col-sm-9">
                                            <select name="divisi" id="" class="form-control">
                                                <option value="">Pilih Salah Satu divisi</option>
                                                <option value="manajer">Manajer</option>
                                                <option value="sopir">Sopir</option>
                                            </select>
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


            <div id="modaledit" class="modal fade bd-edit-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
              aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Edit Data Pegawai</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">

                      <form id="form-edit">

                            <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Nama</label>
                                <div class="col-sm-9">
                                  <input type="text" name="name" class="form-control" id="name" placeholder="nama">

                                </div>
                              </div>
                              <input type="text" id="id_dataEmployee" hidden>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Tempat Lahir</label>
                                <div class="col-sm-9">
                                  <input type="text" name="birth_place" class="form-control" id="birth_place" placeholder="tempat lahir">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal Lahir</label>
                                <div class="col-sm-9">
                                  <input type="date" name="birth_date" class="form-control" id="birth_date" placeholder="Username">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Alamat</label>
                                <div class="col-sm-9">
                                  <input type="text" name="address" class="form-control" id="address" placeholder="alamat">
                                </div>
                              </div>
                              <div class="form-group row" >
                                <label class="col-sm-3 col-form-label">Nomor Telephone</label>
                                <div class="col-sm-9">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <div class="input-group-text">
                                      <i class="fas fa-phone"></i>
                                    </div>
                                  </div>
                                  <input type="text" name="phone_number" class="form-control phone-number" id="phone_number">
                                </div>
                                </div>
                              </div>
                              <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Email</label>
                                    <div class="col-sm-9">
                                      <input type="email" name="email" class="form-control" id="email" placeholder="Email">
                                    </div>
                                  </div>
                                <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-3 col-form-label">Password</label>
                                        <div class="col-sm-9">
                                          <input type="password" name="password" class="form-control" id="password" placeholder="Password">
                                        </div>
                                </div>
                                <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-3 col-form-label">Divisi</label>
                                        <div class="col-sm-9">
                                            <select name="divisi" id="divisi" class="form-control">
                                                <option value="">Pilih Salah Satu divisi</option>
                                                <option value="manajer">Manajer</option>
                                                <option value="sopir">Sopir</option>
                                            </select>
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
              <div id="modalhps" class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
              aria-hidden="true">
              <div class="modal-dialog modal-sm">
                <div class="modal-content">
                  <form id="form-hps" action="" method="POST">
                    @csrf
                  <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Konfirmasi</h5>

                  </div>
                  <div class="modal-body">

                      <p>
                        Apakah data ini ingin dihapus?
                      </p>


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

    $('#status').on('change',function() {
        if (this.value == "ada") {
            document.getElementById("keterangan_kelengkapan").value = "Kelengkapan Mobil Lengkap";
            document.getElementById("keterangan_kelengkapan").readOnly = true;
            document.getElementById("rupiah1").value = 0;
            document.getElementById("rupiah1").readOnly = true;
        } else {
            document.getElementById("keterangan_kelengkapan").value = "";
            document.getElementById("keterangan_kelengkapan").readOnly = false;
            document.getElementById("rupiah1").value = null;
            document.getElementById("rupiah1").readOnly = false;
        }
    });

    $('#kondisi').on('change',function() {
        if (this.value == "baik") {
            document.getElementById("keterangan_kondisi").value = "Kondisi Mobil Baik & Dikembalikan Tepat Waktu";
            document.getElementById("keterangan_kondisi").readOnly = true;
            document.getElementById("rupiah").value = 0;
            document.getElementById("rupiah").readOnly = true;
        } else {
            document.getElementById("keterangan_kondisi").value = "";
            document.getElementById("keterangan_kondisi").readOnly = false;
            document.getElementById("rupiah").value = null;
            document.getElementById("rupiah").readOnly = false;
        }
    });

    $.ajaxSetup({
      headers: {
      'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content')  }
    });


    $('#modaledit').on('show.bs.modal', function(e) {
      var id = $(e.relatedTarget).data('id');
         tampildata(id);
    });

    $("#formcekkelengkapan").one("submit", function(e){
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
            $('#formcekkelengkapan').submit();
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
          swal({title: "Sukses", text: "Data Berhasil Diedit", type:"success"}).then(function(){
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
        swal('Sukses', 'Data berhasil Di hapus', 'success').then(function(){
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
@endsection