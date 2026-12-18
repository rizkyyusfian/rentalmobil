@extends('rental.template')
@section('tracking','active')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<style>
  .ui-datepicker-calendar {
   display: none;
  }
  .ui-datepicker-month {
    display: none;
  }
  .ui-datepicker-next,.ui-datepicker-prev {
    display:none;
  }
</style>
@endsection

@section('isi')
<div class="section-body">
  <div class="row">
    <div class="col-12">

      <div class="card card-primary">
        <div class="card-header">
          <div class="col-9">
            <h4>Laporan Tracking Berdasarkan Tanggal</h4>
          </div>
          <div class="col-3" style="text-align: right"></div>
        </div>
        <div class="card-body">
          <form id="formakun" method="POST" action="{{ url('/rental/createkaryawan') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tanggal</label>
              <div class="col-sm-9">
                <input type="date" name="name" class="form-control" id="tanggal" placeholder="Tracking">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label"></label>
              <div class="col-sm-9">
                <button type="button" class="btn btn-primary btn-block" id="tracing" >Tracking</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="card card-primary">
        <div class="card-header">
          <div class="col-9">
            <h4>Laporan Tracking Berdasarkan Nomor Polisi</h4>
          </div>
          <div class="col-3" style="text-align: right"></div>
        </div>
        <div class="card-body">
          <form id="formakun" method="POST" action="{{ url('/rental/createkaryawan') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Nomor Polisi</label>
              <div class="col-sm-9">
                <select name="mobil" class="form-control" id="mobil">
                  <option value="">Pilih Kendaraan</option>
                  @foreach($mobil as $m)
                  <option value="{{ $m->idmobils }}">{{ $m->nama_mobil }} | No Plat : {{ $m->plat_nomor}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label"></label>
              <div class="col-sm-9">
                <button type="button" class="btn btn-primary btn-block" id="cekmobil" >Tracking</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="card card-primary">
        <div class="card-header">
          <div class="col-9">
            <h4>Laporan Tracking Bulanan</h4>
          </div>
          <div class="col-3" style="text-align: right"></div>
        </div>
        <div class="card-body">
          <form id="formakun" method="POST" action="{{ url('/rental/createkaryawan') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Bulan</label>
              <div class="col-sm-9">
                <select name="bulan" class="form-control" id="bulan">
                  <option selected>Pilih Bulan</option>
                  <option value="1">Januari</option>
                  <option value="2">Februari</option>
                  <option value="3">Maret</option>
                  <option value="4">April</option>
                  <option value="5">Mei</option>
                  <option value="6">Juni</option>
                  <option value="7">Juli</option>
                  <option value="8">Agustus</option>
                  <option value="9">September</option>
                  <option value="10">Oktober</option>
                  <option value="11">November</option>
                  <option value="12">Desember</option>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label">Tahun</label>
              <div class="col-sm-9">
                <input class="form-control" type="number" name="tahun" id="tahun" placeholder="Ketik Tahun" pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==4) return false;">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-3 col-form-label"></label>
              <div class="col-sm-9">
                <button type="button" class="btn btn-primary btn-block" id="ceklaporan" >Cari</button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>

  
  <div class="row" id="wdhcetak"></div>
  <br>
  <div class="row" id="wdhpinjam"></div>
  <div class="row" id="wdhkembali"></div>
  <div class="row" id="wdhrawat"></div>

</div>
@endsection

@section('js')
<script src="{{ asset('assets/bundles/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
{{-- <script src="{{ asset('frontend/js/jquery-3.3.1.min.js') }}"></script> --}}

<script src="{{asset('assets/js/page/sweetalert.js')}}"></script>
<script src="{{asset('assets/bundles/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{ asset('assets/bundles/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Page Specific JS File -->
<script src="{{asset('assets/js/page/datatables.js')}}"></script>

<script>
$(document).ready(function() {
  document.querySelector("input[type=number]").oninput = e => console.log(new Date(e.target.valueAsNumber, 0, 1))
  $.ajaxSetup({ 
    headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') }
  });

  $('#tracing').click(function() {
    var tanggal = $('#tanggal').val();
    $.ajax({
      url : "{{ url('/rental/cektracking') }}" + "/" + tanggal,
      type:"GET",
      success:function(data) {
        var data = JSON.parse(data);
        console.log(data);
        $('#wdhpinjam').html(data['data']);
        $('#wdhkembali').html(data['data1']);
        $('#wdhrawat').html(data['data2']);
        $('#wdhcetak').html(data['data3']);
      },
      error:function(data) {
        console.log(data);
      }
    });
  });
  
  $('#cekmobil').click(function() {
    var mobil = $('#mobil').val();
    $.ajax({
      url : "{{ url('/rental/cekmobil/') }}" + "/" + mobil,
      type:"GET",
      success:function(data) {
        var data = JSON.parse(data);
        console.log(data);
        $('#wdhpinjam').html(data['data']);
        $('#wdhkembali').html(data['data1']);
        $('#wdhrawat').html(data['data2']);
        $('#wdhcetak').html(data['data3']);
      },
      error:function(data) {
        console.log(data);
      }
    });
  });

  
  $('#ceklaporan').click(function() {
    var bulan = $('#bulan').val();
    var tahun = $('#tahun').val();
    $.ajax({
      url : "{{ url('/rental/ceklaporan') }}" + "/" + bulan + "/" + tahun,
      type:"GET",
      success:function(data) {
        var data = JSON.parse(data);
        console.log(data);
        $('#wdhpinjam').html(data['data']);
        $('#wdhkembali').html('');
        $('#wdhrawat').html('');
        $('#wdhcetak').html(data['data1']);
      },
      error:function(data) {
        console.log(data);
      }
    });
  });
  
});
</script>
@endsection