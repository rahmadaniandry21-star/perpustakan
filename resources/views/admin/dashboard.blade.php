@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- HEADER -->
<div
    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    <div>

        <h1
            class="text-4xl font-bold text-white">
            Dashboard Admin
        </h1>

        <p
            class="text-slate-400 mt-2">
            Monitoring sistem perpustakaan digital secara realtime
        </p>

    </div>

    <!-- Date -->
    <div
        class="bg-white/5 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-xl">

        <p class="text-slate-400 text-sm">
            Hari Ini
        </p>

        <h3 class="font-semibold text-lg text-white">
            {{ date('d F Y') }}
        </h3>

    </div>

</div>

<!-- STATISTIK -->
<div
    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <!-- Buku -->
    <div
        class="group bg-gradient-to-br from-blue-600/20 to-blue-900/20 border border-blue-500/20 rounded-3xl p-6 hover:scale-[1.02] transition duration-300 shadow-lg">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-300 text-sm">
                    Total Buku
                </p>

                <h1
                    class="text-4xl font-bold text-white mt-3">

                    {{ \App\Models\Buku::count() }}

                </h1>

            </div>

            <div
                class="w-16 h-16 rounded-2xl bg-blue-500/20 flex items-center justify-center text-blue-400 text-3xl">

                <i class="ri-book-open-line"></i>

            </div>

        </div>

    </div>

    <!-- Anggota -->
    <div
        class="group bg-gradient-to-br from-emerald-600/20 to-emerald-900/20 border border-emerald-500/20 rounded-3xl p-6 hover:scale-[1.02] transition duration-300 shadow-lg">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-300 text-sm">
                    Total Anggota
                </p>

                <h1
                    class="text-4xl font-bold text-white mt-3">

                    {{ \App\Models\Anggota::count() }}

                </h1>

            </div>

            <div
                class="w-16 h-16 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-3xl">

                <i class="ri-team-line"></i>

            </div>

        </div>

    </div>

    <!-- Peminjaman -->
    <div
        class="group bg-gradient-to-br from-orange-600/20 to-orange-900/20 border border-orange-500/20 rounded-3xl p-6 hover:scale-[1.02] transition duration-300 shadow-lg">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-300 text-sm">
                    Total Peminjaman
                </p>

                <h1
                    class="text-4xl font-bold text-white mt-3">

                    {{ \App\Models\Peminjaman::count() }}

                </h1>

            </div>

            <div
                class="w-16 h-16 rounded-2xl bg-orange-500/20 flex items-center justify-center text-orange-400 text-3xl">

                <i class="ri-bookmark-3-line"></i>

            </div>

        </div>

    </div>

    <!-- Petugas -->
    <div
        class="group bg-gradient-to-br from-purple-600/20 to-purple-900/20 border border-purple-500/20 rounded-3xl p-6 hover:scale-[1.02] transition duration-300 shadow-lg">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-300 text-sm">
                    Total Petugas
                </p>

                <h1
                    class="text-4xl font-bold text-white mt-3">

                    {{ \App\Models\User::where('role', 'petugas')->count() }}

                </h1>

            </div>

            <div
                class="w-16 h-16 rounded-2xl bg-purple-500/20 flex items-center justify-center text-purple-400 text-3xl">

                <i class="ri-user-star-line"></i>

            </div>

        </div>

    </div>

</div>

<!-- STATUS -->
<div
    class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    <!-- Dipinjam -->
    <div
        class="bg-white/5 border border-white/10 rounded-3xl p-6 backdrop-blur-xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-400">
                    Buku Dipinjam
                </p>

                <h1
                    class="text-5xl font-bold text-orange-400 mt-3">

                    {{ \App\Models\Peminjaman::where('status', 'dipinjam')->count() }}

                </h1>

            </div>

            <i
                class="ri-time-line text-5xl text-orange-400/40">
            </i>

        </div>

    </div>

    <!-- Dikembalikan -->
    <div
        class="bg-white/5 border border-white/10 rounded-3xl p-6 backdrop-blur-xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-400">
                    Buku Dikembalikan
                </p>

                <h1
                    class="text-5xl font-bold text-emerald-400 mt-3">

                    {{ \App\Models\Peminjaman::where('status', 'dikembalikan')->count() }}

                </h1>

            </div>

            <i
                class="ri-checkbox-circle-line text-5xl text-emerald-400/40">
            </i>

        </div>

    </div>

    <!-- Stok -->
    <div
        class="bg-white/5 border border-white/10 rounded-3xl p-6 backdrop-blur-xl">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-slate-400">
                    Total Stok Buku
                </p>

                <h1
                    class="text-5xl font-bold text-cyan-400 mt-3">

                    {{ \App\Models\Buku::sum('stok') }}

                </h1>

            </div>

            <i
                class="ri-stack-line text-5xl text-cyan-400/40">
            </i>

        </div>

    </div>

</div>

<!-- TABEL -->
<div
    class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-xl mb-8">

    <div
        class="flex items-center justify-between mb-6">

        <div>

            <h2
                class="text-2xl font-bold text-white">
                Aktivitas Peminjaman
            </h2>

            <p
                class="text-slate-400 mt-1">
                Data transaksi terbaru
            </p>

        </div>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr
                    class="border-b border-white/10 text-slate-300">

                    <th class="text-left py-4">
                        No
                    </th>

                    <th class="text-left py-4">
                        Anggota
                    </th>

                    <th class="text-left py-4">
                        Buku
                    </th>

                    <th class="text-left py-4">
                        Tanggal
                    </th>

                    <th class="text-left py-4">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach(\App\Models\Peminjaman::latest()->take(5)->get() as $item)

                <tr
                    class="border-b border-white/5 hover:bg-white/5 transition duration-300">

                    <td class="py-5 text-slate-300">
                        {{ $loop->iteration }}
                    </td>

                    <td class="py-5 text-white font-medium">
                        {{ $item->anggota->nama_anggota }}
                    </td>

                    <td class="py-5 text-slate-300">
                        {{ $item->buku->judul_buku }}
                    </td>

                    <td class="py-5 text-slate-400">
                        {{ $item->tanggal_pinjam }}
                    </td>

                    <td class="py-5">

                        @if($item->status == 'dipinjam')

                        <span
                            class="bg-orange-500/20 text-orange-300 border border-orange-500/20 px-4 py-2 rounded-xl text-sm font-medium">

                            Dipinjam

                        </span>

                        @else

                        <span
                            class="bg-emerald-500/20 text-emerald-300 border border-emerald-500/20 px-4 py-2 rounded-xl text-sm font-medium">

                            Dikembalikan

                        </span>

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<!-- INFORMASI -->
<div
    class="bg-gradient-to-r from-blue-600/10 to-cyan-500/10 border border-blue-500/20 rounded-3xl p-8 backdrop-blur-xl">

    <div
        class="flex items-start gap-5">

        <div
            class="w-16 h-16 rounded-2xl bg-blue-500/20 flex items-center justify-center text-3xl text-blue-400">

            <i class="ri-information-line"></i>

        </div>

        <div>

            <h2
                class="text-2xl font-bold text-white mb-4">

                Informasi Sistem

            </h2>

            <p
                class="text-slate-300 leading-relaxed mb-5">

                Sistem Informasi Perpustakaan Digital
                digunakan untuk membantu pengelolaan data
                perpustakaan secara modern dan efisien.

            </p>

            <div
                class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div
                    class="bg-white/5 border border-white/10 rounded-2xl p-4 text-slate-300">

                    📘 Manajemen Buku

                </div>

                <div
                    class="bg-white/5 border border-white/10 rounded-2xl p-4 text-slate-300">

                    👥 Data Anggota

                </div>

                <div
                    class="bg-white/5 border border-white/10 rounded-2xl p-4 text-slate-300">

                    🔄 Peminjaman Buku

                </div>

                <div
                    class="bg-white/5 border border-white/10 rounded-2xl p-4 text-slate-300">

                    📊 Monitoring Transaksi

                </div>

            </div>

        </div>

    </div>

</div>

@endsection