<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Riwayat Tracking PDF</title>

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
    <br>
    <table width="100%">
        <thead class="text-center;">
          <tr>
            <th class="text-center" colspan="3"><h1>{{ucwords($rental->nama_rental)}}</h1></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="font-size: 18px;" class="text-center" colspan="3">Alamat: {{$rental->alamat}}</td>
          </tr>
          <tr>
            <td style="font-size: 18px;" class="text-center" colspan="3">Telepon: {{$rental->nohp}}</td>
          </tr>
        </tbody>
    </table>
    <hr>

    {{-- <table>
        <thead>
          <tr>
            <th colspan="2"><h3>Laporan Bulanan{{ ucfirst($data->merk_mobil) }} {{ucfirst($data->nama_mobil)}}</h3></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="font-size: 16px;">Nomor Polisi&nbsp; :</td>
            <td style="font-size: 16px;"class="text-left">{{ $data->plat_nomor }}</td>
          </tr>
          <tr>
            <td style="font-size: 16px;">Jenis & Tahun :</td>
            <td style="font-size: 16px;" class="text-left">{{ ucfirst($data->jenis_mobil) }} ( {{ $data->tahun_mobil }})</td>
          </tr>
        </tbody>
    </table> --}}

    <div class="row">
        <div class="col-md-12 text-center">
            <h4>LAPORAN BULANAN</h4>
        </div>
    </div>
    
    <table class="data" width="100%">
        <thead>
            <tr>
                <th>Nomor Transaksi</th>
                <th>Nama Mobil</th>
                <th>Tanggal Pinjam</th>
                <th>Jam Pinjam</th>
                <th>Berapa Lama</th>
                <th>Total Awal</th>
                <th>Total Akhir</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $total = 0; 
                $total_mobil = 0; 
            @endphp
            @foreach ($mobil_dipinjam as $pinjam)
            @php 
                $jam = substr($pinjam->created_at,11); 
                $total += $pinjam->total_awal;
                $total_mobil += 1; 
            @endphp
            <tr>
                <td class="text-center">NOTA{{$pinjam->idtransaksi}}</td>
                <td class="text-center">{{ ucwords($pinjam->merk_mobil)}} {{$pinjam->nama_mobil}}<br>{{$pinjam->plat_nomor}}</td>
                <td class="text-center">{{$pinjam->tanggal_transaksi}}</td>
                <td class="text-center">{{$jam}}</td>
                <td class="text-center">{{$pinjam->jumlah_hari}} {{$pinjam->kategori}}</td>
                <td class="text-center">Rp. {{number_format($pinjam->total_awal)}}</td>
                <td class="text-center">Rp. {{number_format($pinjam->total_akhir)}}</td>
                <td class="text-center">Rp. {{number_format($pinjam->total_awal + $pinjam->total_akhir)}}</td>
            </tr>
            @endforeach
            <tr>
                <td class="text-center" colspan="7"><b>Total Pendapatan</b></td>
                <td class="text-center"><b>Rp. {{number_format($total)}}</b></td>
            </tr>
            <tr>
                <td class="text-center" colspan="7"><b>Total Mobil Disewakan</b></td>
                <td class="text-center"><b>{{$total_mobil}}x</b></td>
            </tr>
        </tbody>
    </table>
</body>
</html>