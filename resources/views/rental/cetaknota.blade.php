<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nota PDF</title>

    <style>
        table td {font-size: 14px;}
        table.data td,
        table.data th {border: 1px solid #ccc;padding: 5px;}
        table.data {border-collapse: collapse;}
        .text-center {text-align: center;}
        .text-right {text-align: right;}
    </style>
</head>
<body>
    
    <table width="100%">
        <tr>
            <td rowspan="4" width="0%"></td>
            <td class="text-center" colspan="3"><h1>{{ ucwords($rental->nama_rental) }}</h1></td>
        </tr>
        <tr>
            <td style="font-size: 18px;" class="text-left" colspan="3">Tanggal : {{ date('l, d F Y') }}</td>
        </tr>
        <tr>
            <td style="font-size: 18px;" class="text-left" colspan="3">Alamat : {{ $rental->alamat }}</td>
        </tr>
        <tr>
            <td style="font-size: 18px;" class="text-left" colspan="3">Kota : {{ $rental->kota }}</td>
        </tr>
    </table>
    <hr>

    <h4>Detail Pelanggan</h4>
    <table class="data" width="100%">
        <thead>
            <tr>
                <th width='25%'>Nama</th>
                <th width='15%'>Telepon</th>
                <th width='25%'>Alamat</th>
                <th width='15%'>Mobil</th>
                <th width='15%'>Plat Nomor</th>
                <th width='15%'>Diskon Yang Didapat</th>
            </tr>
        </thead>
        <tbody> 
            <tr>
                <td class="text-center">{{$data->nama}}</td>
                <td class="text-center">{{ $data->notelp }}</td>
                <td class="text-center">{{ $data->alamat }}</td>
                <td class="text-center">{{ ucfirst($data->merk_mobil) }} {{$data->nama_mobil}}</td>
                <td class="text-center">{{$data->plat_nomor}}</td>
                <td class="text-center">{{$data->diskon}}%</td>
            </tr>
        </tbody>
    </table>

    <h4>Detail Booking</h4>
    <table class="data" width="100%">
        <thead>
            <tr>
                <th width='15%'>Tanggal Booking</th>
                <th width='15%'>Berapa Lama</th>
                <th width='15%'>Sopir</th>
                <th width='15%'>Total Harga</th>
            </tr>
        </thead>
        <tbody> 
            <tr>
                <td class="text-center">{{$data->tanggal_transaksi}}</td>
                <td class="text-center">{{$data->jumlah_hari}} {{$data->kategori}}</td>
                <td class="text-center">
                    @if($data->divisi == "sopir")
                        {{$data->nama_pegawai}}
                    @else
                        Tidak Menggunakan Sopir 
                    @endif
                </td>
                <td class="text-center">Rp. {{ number_format($data->total_awal)}}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>