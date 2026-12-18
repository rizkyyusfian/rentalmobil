@extends('user.template')
@section('databooking','active')
@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endsection
@section('isi')
<form id="form-pengembalian" action="{{ url('/user/postpengembalian') }}" method="POST">
<div class="row">
   
        @csrf
    <div class="col-12 col-md-4 col-lg-4">
      <div class="card card-primary">
        <div class="card-header">
          <h4>Informasi no transaksi</h4>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label>No Transaksi</label>
          <input type="text" name="idtransaksi" class="form-control" readonly value="{{ $pengembalian->idtransaksi }}">
          </div>
          <div class="form-group">
            <label>Tanggal Transaksi</label>
          <input type="text" class="form-control" readonly value="{{ $pengembalian->tanggal_transaksi }}">
          <input type="text" hidden name="idmobil" class="form-control" readonly value="{{ $pengembalian->idmobils }}">
          <input type="text" hidden name="idpengembalian" class="form-control" readonly value="{{ $idpengembalian }}">
        </div>
         </div>
    </div>
 
  </div>
        <div class="col-12 col-md-8 col-lg-8">
            <div class="card card-primary">
            <div class="card-header">
                <h4>Mobil yang dipinjam</h4>
            </div>
            <div class="card-body">
                    <div class="table-responsive">
                            <table class="table table-striped" id="table-1" style="width: 100%">
                              <thead>
                                <tr>
                                  <th>Nama Mobil</th>
                                  <th>Tanggal Booking</th>
                                  <th>Tanggal Kembali</th>
                                  <th>Jumlah Mobil</th>
                               
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                    <td>{{ $pengembalian->nama_mobil }}</td>
                                    <td>{{ $pengembalian->tanggal_pinjam }}</td>
                                    <td>{{ $pengembalian->tanggal_kembali }}</td>
                                    <td>{{ $pengembalian->jumlah_mobil }}</td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
            </div>
        </div>

        </div>

        {{-- <div class="col-12 col-md-12 col-lg-12">
                <div class="card card-primary">
                  <div class="card-header">
                    <h4>Kelengkapan Mobil</h4>
                  </div>
                  <div class="card-body">
                        <div class="form-group row mb-4">
                                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Nama Barang</label>
                                <div class="col-sm-12 col-md-7">
                                  <input type="text" class="form-control" name="nama_barang">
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
                                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Biaya Tambahan</label>
                                <div class="col-sm-12 col-md-7">
                                  <input type="text" class="form-control" id="biayatambahan" name="biaya_tambahankelengkapan">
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
                            <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Keterangan</label>
                                    <div class="col-sm-12 col-md-7">
                                      <textarea class="form-control" name="keterangan" id="" cols="30" rows="10">

                                      </textarea>
                                    </div>
                             </div>
                             <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Biaya Tambahan</label>
                                    <div class="col-sm-12 col-md-7">
                                      <input type="text" class="form-control" name="biaya_tambahankondisi">
                                    </div>
                             </div>
                       </div>
                  </div>
               
                </div> --}}
                <div class="col-12 col-md-12 col-lg-12">
                    <button class="btn btn-primary btn-block">S I M P A N</button>
                </div>
        
            </div>
        </form>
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
                document.getElementById("biayatambahan").value = 0;
                document.getElementById("biayatambahan").readOnly = true;
            } else {
                document.getElementById("biayatambahan").value = null;
                document.getElementById("biayatambahan").readOnly = false;
            }
        });

        $("#form-pengembalian").one("submit", function(e){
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
              $('#form-pengembalian').submit();
            }
          );

            }
         });
  });
    });
</script>


@endsection
