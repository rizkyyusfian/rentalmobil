@extends('user.template')
@section('profil','active')
@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection
@section('isi')
<div class="section-body">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <form id="formakun" method="POST" action="{{ url('/user/updateuser') }}" enctype="multipart/form-data">
          @csrf
          <div class="card-header">
            <div class="col-9">
              <h4>Profil Diri</h4>
            </div>
            <div class="col-3" style="text-align: right"></div>
          </div>
        
          <div class="card-body">
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Pelanggan</label>
              <div class="col-sm-9">
                <input type="text" name="nama" class="form-control" id="namarental" placeholder="nama" value="{{ $profil->nama }}" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tempat Lahir</label>
              <div class="col-sm-9">
                <input type="text" name="tempat_lahir" class="form-control" id="namarental" placeholder="Tempat Lahir" value="{{ $profil->tempat_lahir }}" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal Lahir</label>
              <div class="col-sm-9">
                <input type="date" name="tanggal_lahir" class="form-control" id="namarental" placeholder="Tanggal Lahir" value="{{ $profil->tanggal_lahir }}" >
              </div>
            </div>
            
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Alamat</label>
              <div class="col-sm-9">
                <input type="text" name="alamat" class="form-control" id="namarental" placeholder="Alamat" value="{{ $profil->alamat }}" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Notelp</label>
              <div class="col-sm-9">
                <input type="text" name="notelp" class="form-control" id="namarental" placeholder="Notelp" value="{{ $profil->notelp }}" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Email</label>
              <div class="col-sm-9">
                <input type="email" name="username" class="form-control" id="namarental" placeholder="Username" value="{{ $profil->email }}" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Password</label>
              <div class="col-sm-9">
                <input type="password" name="password" class="form-control" id="namarental" placeholder="Password" autocomplete="new-password" >
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Diskon yang Didapatkan</label>
              <div class="col-sm-9">
                <input type="text" name="" class="form-control" id="namarental" placeholder="Username" value="{{ $profil->diskon }}%"  readonly>
              </div>
            </div>

            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Diskon yang Didapatkan</label>
              <div class="col-sm-9">
              <td style="text-align: center"><img src="{{ url('frontend/img/product/'.$profil->kartu_identitas ) }}" alt="" width="50%" ></td>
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

  $('#modaledit').on('show.bs.modal', function(e) {
    var id = $(e.relatedTarget).data('id');
    tampildata(id);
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
        swal({title: "Sukses", text: "Data berhasil diubah", type:
        "success"}).then(function(){
          $('#formakun').submit();
        }
        );
      }
    });
  });

  $('#simpanedt').click(function() {
    swal({
      title: 'KONFIRMASI',
      text: 'Apakah anda yakin ingin mengedit data ini ?',
      icon: 'warning',
      buttons: true,
      cancelButtonText:'BATAL',
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        swal({title: "Sukses", text: "Data Berhasil Diedit", type:
        "success"}).then(function(){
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