@extends('layouts.petugas')

@section('title', 'Data Buku')

@section('content')

<div class="card">

    <h1>Data Buku</h1>

    <br>

    <a href="/petugas/buku/create"
        style="
            background:#2563eb;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
       ">

        + Tambah Buku

    </a>

    <br><br>

    <table border="1"
        cellpadding="10"
        cellspacing="0"
        width="100%"
        style="border-collapse:collapse;">

        <tr style="
            background:#0f172a;
            color:white;
        ">

            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>

        </tr>

        @foreach($buku as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->judul_buku }}</td>

            <td>{{ $item->penulis }}</td>

            <td>{{ $item->penerbit }}</td>

            <td>{{ $item->stok }}</td>

            <td>

                @if($item->stok > 0)

                <span style="
                        background:green;
                        color:white;
                        padding:5px 10px;
                        border-radius:5px;
                    ">

                    Tersedia

                </span>

                @else

                <span style="
                        background:red;
                        color:white;
                        padding:5px 10px;
                        border-radius:5px;
                    ">

                    Habis

                </span>

                @endif

            </td>

            <td>

                <a href="/petugas/buku/{{ $item->id }}/edit"
                    style="
                        background:orange;
                        color:white;
                        padding:8px 12px;
                        border-radius:5px;
                        text-decoration:none;
                   ">

                    Edit

                </a>

            </td>

        </tr>

        @endforeach

    </table>

</div>

@endsection