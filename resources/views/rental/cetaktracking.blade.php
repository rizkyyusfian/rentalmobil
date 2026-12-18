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

    <table>
        <thead>
          <tr>
            <th colspan="2"><h3>Riwayat Mobil {{ ucfirst($data->merk_mobil) }} {{ucfirst($data->nama_mobil)}}</h3></th>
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
    </table>

    <h4>Tabel Peminjaman</h4>
    <table class="data" width="100%">
        <thead>
            <tr>
                <th>Nomor Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Pinjam</th>
                <th>Jam Pinjam</th>
                <th>Berapa Lama</th>
                <th>Sopir</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody> 
            @foreach ($mobil_dipinjam as $pinjam)
            @php $jam = substr($pinjam->created_at,11); @endphp
            <tr>
                <td class="text-center">NOTA{{$pinjam->idtransaksi}}</td>
                <td class="text-center">{{$pinjam->nama}}</td>
                <td class="text-center">{{$pinjam->tanggal_transaksi}}</td>
                <td class="text-center">{{$jam}}</td>
                <td class="text-center">{{$pinjam->jumlah_hari}} {{$pinjam->kategori}}</td>
                <td class="text-center">
                    @if($pinjam->divisi == "sopir")
                        {{$pinjam->nama_pegawai}}
                    @else
                        Tidak Menggunakan Sopir 
                    @endif
                </td>
                <td class="text-center">Rp. {{number_format($pinjam->total_awal + $pinjam->total_akhir)}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <br>
    <h4>Tabel Pengembalian</h4>
    <table class="data" width="100%">
        <thead>
            <tr>
                <th>Nomor Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Dikembalikan</th>
                <th>Jam Kembali</th>
                <th>Total Biaya Kelengkapan</th>
                <th>Total Biaya Kondisi</th>
            </tr>
        </thead>
        <tbody> 
            @foreach ($mobil_kembali as $kembali)
            @php $jamkem = substr($kembali->created_at,11); @endphp
            <tr>
                <td class="text-center">NOTA{{$kembali->idtransaksi}}</td>
                <td class="text-center">{{$kembali->nama}}</td>
                <td class="text-center">{{$kembali->tanggal_kembali}}</td>
                <td class="text-center">{{$jamkem}}</td>
                <td class="text-center">Rp. {{number_format($kembali->total_biaya_kelengkapan)}}</td>
                <td class="text-center">Rp. {{number_format($kembali->total_biaya_kondisi)}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <br>
    <h4>Tabel Perawatan</h4>
    <table class="data" width="100%">
        <thead>
            <tr>
                <th>Tanggal Perawatan</th>
                <th>Tanggal Perawatan Selesai</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody> 
            @foreach ($mobil_rawat as $rawat)
            <tr>
                <td class="text-center">{{$rawat->tanggal_perawatan}}</td>
                <td class="text-center">{{$rawat->tanggal_perawatan_selesai}}</td>
                <td class="text-center">{{$rawat->keterangan}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>