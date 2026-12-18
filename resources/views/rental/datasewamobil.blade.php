@extends('rental.template')
@section('datasewa', 'active')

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
              <h4>Data Mobil Yang Disewakan</h4>
            </div>
          </div>

          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped" id="table-1" style="width: 100%">
                <thead>
                  <tr>
                      <th class="text-center" style="width: 5%">#</th>
                      <th>Nama Mobil</th>
                      <th>Tanggal Booking</th>
                      <th>Sopir</th>
                  </tr>
                </thead>
                <tbody>
                  @php $no = 1; @endphp
                  @foreach ($mobil as $item)
                    <tr>
                      <td>{{ $no++ }}</td>
                      <td>{{ $item->nama_mobil }}</td>
                      <td>{{ $item->tanggal_booking }}</td>
                      <td>
                          @if ($item->idpegawai == 0)
                              Belum Ditentukan sopir
                          @elseif ($item->idpegawai == null)
                              Disopir Sendiri
                          @else
                              parno
                          @endif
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
                    <h5 class="modal-title" id="myLargeModalLabel">Input Data Mobil</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">


                    <form id="formakun" method="POST" action="{{ url('/rental/createmobil') }}"
                        enctype="multipart/form-data">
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
                                <input type="text" name="nama_mobil" class="form-control" id="inputEmail3"
                                    placeholder="Nama Mobil">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputEmail3" class="col-sm-3 col-form-label">Type Mobil</label>
                            <div class="col-sm-9">
                                <input type="text" name="type_mobil" class="form-control" id="inputEmail3"
                                    placeholder="Type Mobil">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="inputEmail3" class="col-sm-3 col-form-label">Tahun Mobil</label>
                            <div class="col-sm-9">
                                <input type="text" name="tahun_mobil" class="form-control" id="inputEmail3"
                                    placeholder="Tahun Mobil" onkeypress="return hanyaAngka(event)">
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
                                <input type="text" name="stok" class="form-control" id="inputEmail3"
                                    placeholder="Stok" onkeypress="return hanyaAngka(event)">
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
    <div id="modaledit" class="modal fade bd-edit-modal-lg" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="form-hps" action="" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="mySmallModalLabel">Jadwalkan Sopir</h5>
                    </div>
                    <div class="modal-body">
                        <input type="text" id="idtransaksi" hidden>
                        <div class="form-group row">
                            <label for="inputEmail3" class="col-sm-3 col-form-label">Nama Sopir</label>
                            <div class="col-sm-9">
                                <select name="idpegawai" id="idpegawai" class="form-control" style="width: 100%">

                                    <option value="">Pilih Nama Sopir</option>
                                    @foreach ($pegawai as $item)
                                        <option value="{{ $item->idpegawai }}"> {{ $item->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer  br">
                            <button type="button" id="btnjadwal" class="btn btn-primary">Jadwalkan</button>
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
<script src="{{ asset('assets/js/page/sweetalert.js') }}"></script>
<script src="{{ asset('assets/bundles/sweetalert/sweetalert.min.js') }}"></script>
<!-- Page Specific JS File -->
<script src="{{ asset('assets/js/page/datatables.js') }}"></script>

<script>
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content')
            }
        });
        $('#modaledit').on('show.bs.modal', function(e) {

            var id = $(e.relatedTarget).data('id');
            alert(id);
            tampildata(id);
        });

        $("#formakun").one("submit", function(e) {
            e.preventDefault();
            swal({
                    title: 'KONFIRMASI',
                    text: 'Apakah anda yakin ingin menginputkan data ini?',
                    icon: 'warning',
                    buttons: true,
                    cancelButtonText: 'BATAL',
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        swal({
                            title: "Sukses",
                            text: "Data Berhasil Dinput",
                            type: "success"
                        }).then(function() {
                            $('#formakun').submit();
                        });

                    }
                });
        });

        $('#btnjadwal').click(function() {

            swal({
                    title: 'KONFIRMASI',
                    text: 'Apakah anda yakin ingin Jadwalkan Sopir ini?',
                    icon: 'warning',
                    buttons: true,
                    cancelButtonText: 'BATAL',
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        swal({
                            title: "Sukses",
                            text: "Data Berhasil Diedit",
                            type: "success"
                        }).then(function() {

                            var idpegawai = $('#idpegawai').val();
                            var idtransaksi = $('#idtransaksi').val();


                            $.ajax({
                                url: "{{ url('/rental/jadwalkansopir') }}" + "/" +
                                    idtransaksi,
                                type: "POST",
                                data: {
                                    idpegawai: idpegawai
                                },
                                success: function(data) {
                                    console.log(data)
                                    location.reload();
                                },
                                error: function(data) {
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
                    function() {
                        $.ajax({
                            url: "{{ url('/hpsbukti') }}" + "/" + id,
                            type: "GET",
                            success: function(data) {
                                console.log(data)
                                window.location.reload();
                            },
                            error: function(data) {
                                console.log(data.responseText);
                            }


                        })
                    }
                );
            }
        });
    }

    function tampildata(id) {
        $.ajax({
            url: "{{ url('/rental/tampildata') }}" + "/" + id,
            type: "GET",
            success: function(data) {
                var data = JSON.parse(data);
                console.log(data);
                $('#idtransaksi').val(data['data']['Id']);


            },
            error: function(data) {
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
        return prefix == undefined ? rupiah : rupiah ? rupiah : "";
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
