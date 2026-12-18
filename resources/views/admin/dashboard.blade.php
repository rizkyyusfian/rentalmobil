@extends('admin.template')
@section('dashboard','active')
@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/prism/prism.css') }}">

@endsection
@section('konten')
<div class="section-body">
    <h1>Dashboard</h1>

</div>

@endsection
@section('modal')
    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
              aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">Input Data Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">


                   <form id="formbarang" method="POST" action="{{ url('/postbarang') }}" enctype="multipart/form-data">
                      @csrf
                            <div class="form-group row">
                              <label for="inputEmail3" class="col-sm-3 col-form-label">Kode Barang</label>
                              <div class="col-sm-9">
                                <input type="text" name="kodebarang" class="form-control" id="inputEmail3" placeholder="Kode Barang">
                              </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Barang</label>
                                <div class="col-sm-9">
                                  <input type="text" name="namabrg" class="form-control" id="inputEmail3" placeholder="Nama Barang">
                                </div>
                              </div>
                              <div class="form-group row">
                                  <label for="inputEmail3" class="col-sm-3 col-form-label">Harga Barang</label>
                                  <div class="col-sm-9">
                                    <div class="input-group">
                                      <div class="input-group-prepend">
                                        <div class="input-group-text">
                                          Rp
                                        </div>
                                      </div>
                                      <input type="text" class="form-control currency" name="harga">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group row" hidden>
                                  <label>Phone Number (US Format)</label>
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <div class="input-group-text">
                                        <i class="fas fa-phone"></i>
                                      </div>
                                    </div>
                                    <input type="text" class="form-control phone-number">
                                  </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Stok</label>
                                    <div class="col-sm-9">
                                      <input type="text" name="stok" class="form-control" id="inputEmail3" placeholder="Stok" onkeypress="return hanyaAngka(event)">
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Kategori</label>
                                    <div class="col-sm-9">
                                        <select name="kategori" id="" class="form-control">
                                          <option value=""> Pilih Salah Satu Kategori </option>
                                          <option value="Beras"> Beras </option>
                                          <option value="Gula"> Gula </option>
                                          <option value="Bihun"> Bihun </option>
                                          <option value="Tomat"> Tomat </option>
                                          <option value="Lombok"> Lombok </option>
                                        </select>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Diskon</label>
                                    <div class="col-sm-3">
                                      <div class="input-group">
                                        <input type="text" class="form-control currency" name="diskon" value="0">
                                        <div class="input-group-prepend">
                                          <div class="input-group-text">
                                            %
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Minimal Barang</label>
                                    <div class="col-sm-3">
                                      <div class="input-group">
                                        <input type="number" class="form-control currency" name="minjual" value="0">

                                      </div>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Alpha Barang</label>
                                    <div class="col-sm-3">
                                      <div class="input-group">
                                        <input type="number" class="form-control currency" step="any" name="alpha" value="0.0" >

                                      </div>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Deskripsi Produk</label>
                                    <div class="col-sm-9">
                                      <textarea name="deskripsi" id="" cols="75" rows="10">

                                      </textarea>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="inputEmail3" class="col-sm-3 col-form-label">Foto</label>
                                      <div class="col-sm-9">

                                          <input type="file" name="image" id="image-upload" />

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
                    <h5 class="modal-title" id="myLargeModalLabel">Edit Data Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">

                      <form id="form-edit">

                            <div class="form-group row">
                              <label for="inputEmail3" class="col-sm-3 col-form-label">Kode Barang</label>
                              <div class="col-sm-9">
                                <input type="text" id="id" hidden>
                                <input type="text" name="kodebarang" class="form-control" id="kodebrg" placeholder="Kode Barang">
                              </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Barang</label>
                                <div class="col-sm-9">
                                  <input type="text" name="namabrg" class="form-control" id="namabrg" placeholder="Nama Barang">
                                </div>
                              </div>
                              <div class="form-group row">
                                  <label for="inputEmail3" class="col-sm-3 col-form-label">Harga Barang</label>
                                  <div class="col-sm-9">
                                    <input type="text" name="harga" class="form-control" id="harga" placeholder="Harga Barang" onkeypress="return hanyaAngka(event)" >
                                  </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Stok</label>
                                    <div class="col-sm-9">
                                      <input type="text" name="stok" class="form-control" id="stok" placeholder="Stok" onkeypress="return hanyaAngka(event)" >
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputEmail3" class="col-sm-3 col-form-label">Foto</label>
                                    <div class="col-sm-9">
                                      <img src="" alt="" id="fotolama" style="width: 50%">
                                      <br>
                                      <div id="image-preview" class="image-preview" style="width: 100%">
                                        <label for="image-upload" id="image-label">Choose File</label>
                                        <input type="file" name="image" id="image-upload" />
                                      </div>
                                    </div>
                                  </div>


                          </div>
                          <div class="card-footer" style="text-align: center">
                            <button id="simpnedt" type="button" class="btn btn-block btn-primary">S I M P A N</button>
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
{{-- <script src="{{asset('assets/bundles/upload-preview/assets/js/jquery.uploadPreview.min.js')}}"></script>
<script src="{{asset('assets/js/page/create-post.js')}}"></script> --}}
<!-- Page Specific JS File -->
<script src="assets/js/page/datatables.js"></script>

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

   $("#formbarang").one("submit", function(e){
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
              $('#formbarang').submit();
            }
          );

            }
         });
  });

   $('#simpnedt').click(function() {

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

            var id = $('#id').val();
            var kodebarang = $('#kodebrg').val();
            var namabrg = $('#namabrg').val();
            var harga = $('#harga').val();
            var stok = $('#stok').val();

                $.ajax({
                  url : "{{ url('/updatebarang') }}" + "/" + kodebarang,
                  type : "POST",
                  data : {kodebarang:kodebarang,namabrg:namabrg,harga:harga,stok:stok},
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
            url : "{{ url('/detail-brg') }}" + "/" + id,
            type:"GET",
            success:function(data) {
              var data = JSON.parse(data);
              console.log(data);
              $('#id').val(data['data']['Id']);
              $('#kodebrg').val(data['data']['kodebarang']);
              $('#namabrg').val(data['data']['namabrg']);
              $('#harga').val(data['data']['harga']);
              $('#stok').val(data['data']['stok']);
              $('#fotolama').attr("src","{{ url('/images') }}" + "/" + data['data']['foto']);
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
    var kodebarang = $(e.relatedTarget).data('kode');
    alert(kodebarang);
    $('#modalhps').val(kodebarang);
    $('#form-hps').attr('action', "{{url('/hpsbrg')}}" +"/"+kodebarang);
  });

</script>


@endsection
