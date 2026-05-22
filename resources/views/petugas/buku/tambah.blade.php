@extends('layouts.petugas')

@section('title', 'Tambah Buku')

@section('content')

<div class="card">

    <h1>Tambah Buku</h1>

    <br>

    <form action="/petugas/buku"
        method="POST">

        @csrf

        <div>

            <label>Judul Buku</label>

            <br><br>

            <input type="text"
                name="judul_buku"
                style="
                        width:300px;
                        padding:10px;
                   ">

        </div>

        <br>

        <div>

            <label>Penulis</label>

            <br><br>

            <input type="text"
                name="penulis"
                style="
                        width:300px;
                        padding:10px;
                   ">

        </div>

        <br>

        <div>

            <label>Penerbit</label>

            <br><br>

            <input type="text"
                name="penerbit"
                style="
                        width:300px;
                        padding:10px;
                   ">

        </div>

        <br>

        <div>

            <label>Stok</label>

            <br><br>

            <input type="number"
                name="stok"
                style="
                        width:300px;
                        padding:10px;
                   ">

        </div>

        <br>

        <button type="submit"
            style="
                    background:#2563eb;
                    color:white;
                    border:none;
                    padding:10px 15px;
                    border-radius:5px;
                    cursor:pointer;
                ">

            Simpan

        </button>

    </form>

</div>

@endsection