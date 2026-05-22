@extends('layouts.petugas')

@section('title', 'Data Peminjaman')

@section('content')

<!-- HEADER -->
<div
    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    <div>

        <h1
            class="text-4xl font-bold text-white">
            Data Peminjaman
        </h1>

        <p
            class="text-slate-400 mt-2">
            Kelola transaksi peminjaman buku perpustakaan
        </p>

    </div>

    <!-- BUTTON -->
    <a href="/admin/peminjaman/create"
        class="group relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 p-[1px] transition-all duration-300 hover:scale-[1.02] hover:shadow-[0_10px_30px_rgba(59,130,246,0.35)] w-fit">

        <span
            class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-blue-500 opacity-0 blur-xl transition duration-500 group-hover:opacity-40">
        </span>

        <span
            class="relative flex items-center gap-2 rounded-2xl bg-slate-950 px-6 py-4 text-white font-semibold transition-all duration-300 group-hover:bg-transparent">

            <i
                class="ri-add-line text-lg transition-transform duration-300 group-hover:rotate-90">
            </i>

            Tambah Peminjaman

        </span>

    </a>

</div>

<!-- ALERT -->
@if(session('sukses'))

<div
    class="mb-6 bg-emerald-500/10 border border-emerald-500/20 rounded-3xl p-5 backdrop-blur-xl">

    <div class="flex items-center gap-4">

        <div
            class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-2xl">

            <i class="ri-checkbox-circle-line"></i>

        </div>

        <div>

            <h3
                class="text-emerald-300 font-semibold text-lg">
                Berhasil
            </h3>

            <p
                class="text-emerald-200/80 text-sm">
                {{ session('sukses') }}
            </p>

        </div>

    </div>

</div>

@endif

<!-- TABLE -->
<div
    class="bg-white/5 border border-white/10 rounded-3xl overflow-hidden backdrop-blur-xl">

    <!-- TOP -->
    <div
        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-white/10">

        <div>

            <h2
                class="text-2xl font-bold text-white">
                List Peminjaman
            </h2>

            <p
                class="text-slate-400 mt-1">
                Data transaksi peminjaman buku
            </p>

        </div>

        <!-- SEARCH -->
        <div
            class="flex items-center bg-slate-900 border border-white/10 rounded-2xl px-4 py-3 w-full lg:w-[320px]">

            <i
                class="ri-search-2-line text-slate-500 mr-3">
            </i>

            <input type="text"
                placeholder="Cari transaksi..."
                class="bg-transparent outline-none text-white placeholder:text-slate-500 w-full">

        </div>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr
                    class="border-b border-white/10 bg-white/[0.03] text-slate-300">

                    <th class="text-left py-5 px-6">
                        No
                    </th>

                    <th class="text-left py-5 px-6">
                        Anggota
                    </th>

                    <th class="text-left py-5 px-6">
                        Buku
                    </th>

                    <th class="text-left py-5 px-6">
                        Tanggal Pinjam
                    </th>

                    <th class="text-left py-5 px-6">
                        Tanggal Kembali
                    </th>

                    <th class="text-left py-5 px-6">
                        Status
                    </th>

                    <th class="text-center py-5 px-6">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($peminjaman as $item)

                <tr
                    class="border-b border-white/5 hover:bg-white/[0.03] transition duration-300">

                    <!-- NO -->
                    <td
                        class="py-5 px-6 text-slate-300">

                        {{ $loop->iteration }}

                    </td>

                    <!-- ANGGOTA -->
                    <td
                        class="py-5 px-6">

                        <div
                            class="flex items-center gap-4">

                            <div
                                class="w-12 h-12 rounded-2xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-xl">

                                <i class="ri-user-3-line"></i>

                            </div>

                            <div>

                                <h3
                                    class="font-semibold text-white">

                                    {{ $item->anggota->nama_anggota }}

                                </h3>

                                <p
                                    class="text-sm text-slate-400">

                                    Anggota Perpustakaan

                                </p>

                            </div>

                        </div>

                    </td>

                    <!-- BUKU -->
                    <td
                        class="py-5 px-6 text-slate-300">

                        {{ $item->buku->judul_buku }}

                    </td>

                    <!-- TANGGAL PINJAM -->
                    <td
                        class="py-5 px-6 text-slate-400">

                        {{ $item->tanggal_pinjam }}

                    </td>

                    <!-- TANGGAL KEMBALI -->
                    <td
                        class="py-5 px-6 text-slate-400">

                        {{ $item->tanggal_kembali }}

                    </td>

                    <!-- STATUS -->
                    <td
                        class="py-5 px-6">

                        @if($item->status == 'dipinjam')

                        <span
                            class="bg-orange-500/10 text-orange-300 border border-orange-500/20 px-4 py-2 rounded-xl text-sm font-medium">

                            Dipinjam

                        </span>

                        @else

                        <span
                            class="bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 px-4 py-2 rounded-xl text-sm font-medium">

                            Dikembalikan

                        </span>

                        @endif

                    </td>

                    <!-- ACTION -->
                    <td
                        class="py-5 px-6">

                        <div
                            class="flex flex-wrap items-center justify-center gap-3">

                            <!-- EDIT -->
                            <a href="/admin/peminjaman/{{ $item->id }}/edit"
                                class="flex items-center gap-2 bg-orange-500/10 hover:bg-orange-500 text-orange-300 hover:text-white border border-orange-500/20 px-4 py-3 rounded-2xl transition duration-300 text-sm font-medium">

                                <i class="ri-edit-line"></i>

                                Edit

                            </a>

                            <!-- KEMBALIKAN -->
                            @if($item->status == 'dipinjam')

                            <a href="/petugas/pengembalian/{{ $item->id }}"
                                onclick="return confirm('Buku sudah dikembalikan?')"
                                class="flex items-center gap-2 bg-emerald-500/10 hover:bg-emerald-500 text-emerald-300 hover:text-white border border-emerald-500/20 px-4 py-3 rounded-2xl transition duration-300 text-sm font-medium">

                                <i class="ri-arrow-go-back-line"></i>

                                Kembalikan

                            </a>

                            @endif

                            <!-- DELETE -->
                            <form action="/admin/peminjaman/{{ $item->id }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Yakin hapus data?')"
                                    class="flex items-center gap-2 bg-red-500/10 hover:bg-red-500 text-red-300 hover:text-white border border-red-500/20 px-4 py-3 rounded-2xl transition duration-300 text-sm font-medium">

                                    <i class="ri-delete-bin-6-line"></i>

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <!-- EMPTY -->
                <tr>

                    <td colspan="7"
                        class="py-16 text-center">

                        <div
                            class="flex flex-col items-center">

                            <div
                                class="w-24 h-24 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-5xl text-slate-500 mb-5">

                                <i class="ri-bookmark-line"></i>

                            </div>

                            <h3
                                class="text-2xl font-bold text-white mb-2">

                                Data Peminjaman Kosong

                            </h3>

                            <p
                                class="text-slate-400">

                                Belum ada transaksi peminjaman buku

                            </p>

                        </div>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection