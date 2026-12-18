@extends('admin.template')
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

            <div class="card-header">
                <div class="col-9">
                        <h4>Data Karyawan</h4>
                </div>
                <div class="col-3" style="text-align: right">

                  <button type="button" class="btn btn-primary" data-toggle="modal"
                  data-target=".bd-example-modal-lg"><i class="fa fa-plus"></i> Tambah Data</button>
                </div>


            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1" style="width: 140%">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 5%">
                        #
                      </th>
                      <th style="width: 15%">Nama</th>
                      <th style="width: 15%">Tempat Lahir</th>
                      <th style="width: 15%">Tanggal Lahir</th>
                      <th style="width: 15%">Alamat</th>
                      <th style="width: 15%">Nomer HP</th>
                      <th style="width: 15%">Email</th>
                      <th style="width: 15%">Password</th>
                      <th style="width: 25%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                     @php
                         $no = 1;
                     @endphp
                    @foreach ($employe as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->tempat_lahir }}</td>
                            <td>{{ $item->tanggal_lahir }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->nohp }}</td>
                            <td>{{ $item->email }}</td>
                            <td>—</td>
                            <td>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                data-target="#modaledit"  data-id="{{$item->idpegawai}}" ><i class="fa fa-edit"></i> Edit</button>
                                <button type="button" class="btn btn-danger" data-toggle="modal"
                                data-target="#modalhps" data-id="{{$item->idpegawai}}"><i class="fa fa-trash"></i> Hapus</button>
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


                   <form id="formakun" method="POST" action="{{ url('/admin/createkaryawan') }}" enctype="multipart/form-data">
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
                                <div class="form-group row">
                                  <label for="inputEmail3" class="col-sm-3 col-form-label">Harga Sopir</label>
                                  <div class="col-sm-9">
                                    <input type="number" name="password" class="form-control" id="password" placeholder="Password">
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
                        Apakah Data Ini Mau Dihapus ?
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
         text: 'Apakah anda yakin ingin menginputkan data ini ?',
         icon: 'warning',
         buttons: true,
         cancelButtonText:'BATAL',
         dangerMode: true,
      })
         .then((willDelete) => {
            if (willDelete) {
                        swal({title: "Sukses", text: "Data Berhasil Dinput", type:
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
      })
         .then((willDelete) => {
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
                  url : "{{ url('/admin/updatekaryawan') }}" + "/" + id_dataEmployee,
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



            }
          );

            }
         });




   });


    function tampildata(id)
    {
        $.ajax({
            url : "{{ url('/admin/editkaryawan') }}" + "/" + id,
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
    function deletex(id)
    {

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
             }
           );


              // window.location.reload();

            }
        });
    }

</script>
<script>
  $('#modalhps').on('show.bs.modal', function(e) {
    var id = $(e.relatedTarget).data('id');

    $('#modalhps').val(id);
    $('#form-hps').attr('action', "{{url('/admin/deletekaryawan')}}" +"/"+id);
  });

</script>


@endsection
