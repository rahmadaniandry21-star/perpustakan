@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')

<!-- HEADER -->
<div
    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    <div>

        <h1
            class="text-4xl font-bold text-white">
            Dashboard Petugas
        </h1>

        <p
            class="text-slate-400 mt-2">
            Selamat datang di sistem perpustakaan digital
        </p>

    </div>

    <!-- DATE -->
    <div
        class="bg-white/5 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-xl w-fit">

        <p
            class="text-slate-400 text-sm">
            Hari Ini
        </p>

        <h3
            class="text-white font-semibold text-lg mt-1">

            {{ date('d F Y') }}

        </h3>

    </div>

</div>

<!-- WELCOME CARD -->
<div
    class="relative overflow-hidden bg-gradient-to-r from-blue-600/20 to-cyan-500/10 border border-blue-500/20 rounded-3xl p-8 backdrop-blur-xl mb-8">

    <!-- Blur -->
    <div
        class="absolute top-0 right-0 w-64 h-64 bg-cyan-400/10 blur-3xl rounded-full">
    </div>

    <div
        class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

        <!-- LEFT -->
        <div>

            <div
                class="w-20 h-20 rounded-3xl bg-blue-500/20 flex items-center justify-center text-4xl text-blue-400 mb-6">

                <i class="ri-user-star-line"></i>

            </div>

            <h2
                class="text-3xl font-bold text-white mb-3">

                Selamat Datang Petugas 👋

            </h2>

            <p
                class="text-slate-300 leading-relaxed max-w-2xl">

                Anda berhasil login sebagai petugas perpustakaan.
                Kelola data buku, anggota, dan transaksi
                peminjaman dengan cepat dan efisien.

            </p>

        </div>

        <!-- RIGHT -->
        <div
            class="grid grid-cols-2 gap-4 w-full lg:w-auto">

            <!-- Card -->
            <div
                class="bg-white/5 border border-white/10 rounded-2xl p-5 min-w-[180px]">

                <div
                    class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-2xl mb-4">

                    <i class="ri-book-open-line"></i>

                </div>

                <h3
                    class="text-white font-semibold text-lg">
                    Buku
                </h3>

                <p
                    class="text-slate-400 text-sm mt-1">
                    Kelola data buku perpustakaan
                </p>

            </div>

            <!-- Card -->
            <div
                class="bg-white/5 border border-white/10 rounded-2xl p-5 min-w-[180px]">

                <div
                    class="w-14 h-14 rounded-2xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-2xl mb-4">

                    <i class="ri-team-line"></i>

                </div>

                <h3
                    class="text-white font-semibold text-lg">
                    Anggota
                </h3>

                <p
                    class="text-slate-400 text-sm mt-1">
                    Monitoring data anggota
                </p>

            </div>

        </div>

    </div>

</div>

<!-- QUICK MENU -->
<div
    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <!-- Buku -->
    <a href="/petugas/buku"
        class="group bg-white/5 hover:bg-blue-600/10 border border-white/10 hover:border-blue-500/20 rounded-3xl p-6 transition duration-300">

        <div
            class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-3xl mb-5 group-hover:scale-110 transition duration-300">

            <i class="ri-book-open-line"></i>

        </div>

        <h3
            class="text-2xl font-bold text-white mb-2">
            Data Buku
        </h3>

        <p
            class="text-slate-400 leading-relaxed">
            Kelola seluruh data buku perpustakaan digital.
        </p>

    </a>

    <!-- Anggota -->
    <a href="/petugas/anggota"
        class="group bg-white/5 hover:bg-cyan-600/10 border border-white/10 hover:border-cyan-500/20 rounded-3xl p-6 transition duration-300">

        <div
            class="w-16 h-16 rounded-2xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-3xl mb-5 group-hover:scale-110 transition duration-300">

            <i class="ri-team-line"></i>

        </div>

        <h3
            class="text-2xl font-bold text-white mb-2">
            Data Anggota
        </h3>

        <p
            class="text-slate-400 leading-relaxed">
            Monitoring dan pengelolaan data anggota perpustakaan.
        </p>

    </a>

    <!-- Peminjaman -->
    <a href="/petugas/peminjaman"
        class="group bg-white/5 hover:bg-orange-600/10 border border-white/10 hover:border-orange-500/20 rounded-3xl p-6 transition duration-300">

        <div
            class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-400 text-3xl mb-5 group-hover:scale-110 transition duration-300">

            <i class="ri-bookmark-3-line"></i>

        </div>

        <h3
            class="text-2xl font-bold text-white mb-2">
            Peminjaman
        </h3>

        <p
            class="text-slate-400 leading-relaxed">
            Kelola transaksi peminjaman dan pengembalian buku.
        </p>

    </a>

</div>

@endsection