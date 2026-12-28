<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiwa</title>
</head>
<body>
    <h2>Data Akademik Mahasiswa</h2>
    <p>Total Mahasiswa: <strong>{{ $mahasiswa->count() }}</strong> orang</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Email</th>
            <th>Nomor KTM (One to One)</th>
            <th>Daftar Matakuliah (One to Many)</th>
            <th>Total SKS (Collection)</th>
        </tr>

        @foreach ($mahasiswa as $mhs)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->prodi }}</td>
                <td>{{ $mhs->email }}</td>
                <td>{{ $mhs->ktm->nomor_kartu ?? 'Belum memiliki KTM' }}</td>
                <td>
                    @if ($mhs->nilai->isNotEmpty())
                        <ul>
                            @foreach ($mhs->nilai as $n)
                                <li>{{ $n->nama_mk }} ({{ $n->sks }} SKS) - Grade: <strong>{{ $n->grade }}</strong></li>
                            @endforeach
                        </ul>
                    @else
                        <em>Belum ada nilai</em>
                    @endif
                </td>
                <td align="center">{{ $mhs->nilai->sum('sks') }} SKS</td>
            </tr>
        @endforeach
    </table>

    {{-- {{ $mahasiswa->links() }} --}}
</body>
</html>
