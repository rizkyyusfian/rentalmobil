<div class="modal-header">
    <h4 class="modal-title">Detail Booking</h4>
    <button type="button" class="close" data-dismiss="modal" aria-hidden="false" aria-label="Close"></button>
</div>

<div class="modal-body">
    <div class="row">
        <div class="col-12">
            <div class="col-9">
                <h4>Detail Pelanggan</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="table-2" style="width: 100%;">
                    <thead>
                        <tr class="table-active">
                            <th style="width: 10%">Nama</th>
                            <th style="width: 10%">Telepon</th>
                            <th style="width: 15%">Alamat</th>
                            <th style="width: 10%">Diskon</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{$data->nama}}</td>
                            <td>{{$data->notelp}}</td>
                            <td>{{$data->alamat}}</td>
                            <td>{{$data->diskon}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-12">
            <div class="col-9">
                <h4>Detail Booking</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="table-2" style="width: 100%;">
                    <thead>
                        <tr class="table-active">
                            <th style="width: 10%">Mobil</th>
                            <th style="width: 10%">Tanggal Booking</th>
                            <th style="width: 10%">Berapa Lama</th>
                            <th style="width: 10%">Sopir</th>
                            <th style="width: 10%">Total harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ ucfirst($data->merk_mobil) }} {{$data->nama_mobil}}</td>
                            <td>{{$data->tanggal_transaksi}}</td>
                            <td>{{$data->jumlah_hari}} {{$data->kategori}}</td>
                            <td>
                                @if($data->divisi == "sopir")
                                    {{$data->nama_pegawai}}
                                @else
                                    Tidak Menggunakan Sopir 
                                @endif
                            </td>
                            <td>Rp. {{ number_format($data->total_awal)}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <a href="{{ url('/rental/cetaknota/'.$data->idtransaksi) }}" target="_blank" class="btn btn-danger"><i class="fa fa-print"></i> PDF</a>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>
