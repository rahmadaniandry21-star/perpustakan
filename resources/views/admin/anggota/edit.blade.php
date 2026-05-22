@extends('layouts.admin')

@section('title', 'Edit Anggota')

@section('content')

<!-- HEADER -->
<div
    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    <div>

        <h1
            class="text-4xl font-bold text-white">
            Edit Anggota
        </h1>

        <p
            class="text-slate-400 mt-2">
            Update informasi data anggota perpustakaan
        </p>

    </div>

    <!-- Back -->
    <a href="/admin/anggota"
        class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 hover:text-white px-5 py-3 rounded-2xl transition duration-300 w-fit">

        <i class="ri-arrow-left-line"></i>

        Kembali

    </a>

</div>

<!-- ERROR -->
@if ($errors->any())

<div
    class="mb-6 bg-red-500/10 border border-red-500/20 rounded-3xl p-6 backdrop-blur-xl">

    <div class="flex items-center gap-3 mb-4">

        <div
            class="w-12 h-12 rounded-2xl bg-red-500/20 flex items-center justify-center text-red-400 text-2xl">

            <i class="ri-error-warning-line"></i>

        </div>

        <div>

            <h3
                class="text-lg font-semibold text-red-300">
                Validasi Error
            </h3>

            <p
                class="text-sm text-red-200/70">
                Periksa kembali data yang diinput
            </p>

        </div>

    </div>

    <ul class="space-y-3">

        @foreach ($errors->all() as $error)

        <li
            class="flex items-center gap-3 text-red-200 bg-red-500/5 border border-red-500/10 px-4 py-3 rounded-2xl">

            <i class="ri-close-circle-line"></i>

            {{ $error }}

        </li>

        @endforeach

    </ul>

</div>

@endif

<!-- FORM -->
<div
    class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-xl">

    <form action="/admin/anggota/{{ $anggota->id }}"
        method="POST"
        class="space-y-7">

        @csrf
        @method('PUT')

        <!-- GRID -->
        <div
            class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Nama -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Nama Anggota

                </label>

                <div class="relative">

                    <i
                        class="ri-user-3-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="nama_anggota"
                        value="{{ $anggota->nama_anggota }}"
                        placeholder="Masukkan nama anggota"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- NIM -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    NIM

                </label>

                <div class="relative">

                    <i
                        class="ri-id-card-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="nim"
                        value="{{ $anggota->nim }}"
                        placeholder="Masukkan NIM"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- Jurusan -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Jurusan

                </label>

                <div class="relative">

                    <i
                        class="ri-graduation-cap-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="jurusan"
                        value="{{ $anggota->jurusan }}"
                        placeholder="Masukkan jurusan"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- Nomor HP -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Nomor HP

                </label>

                <div class="relative">

                    <i
                        class="ri-smartphone-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="nomor_hp"
                        value="{{ $anggota->nomor_hp }}"
                        placeholder="Masukkan nomor HP"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

        </div>

        <!-- Alamat -->
        <div>

            <label
                class="block text-sm font-medium text-slate-300 mb-3">

                Alamat

            </label>

            <div class="relative">

                <i
                    class="ri-map-pin-line absolute left-4 top-5 text-slate-500">
                </i>

                <textarea name="alamat"
                    rows="5"
                    placeholder="Masukkan alamat lengkap"
                    class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl resize-none">{{ $anggota->alamat }}</textarea>

            </div>

        </div>

        <!-- BUTTON -->
        <div
            class="flex flex-col sm:flex-row items-center gap-4 pt-2">

            <!-- Submit -->
            <button type="submit"
                class="group relative overflow-hidden w-full sm:w-auto rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 p-[1px] transition-all duration-300 hover:scale-[1.02] hover:shadow-[0_10px_30px_rgba(59,130,246,0.35)] active:scale-[0.98]">

                <span
                    class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-blue-500 opacity-0 blur-xl transition duration-500 group-hover:opacity-40">
                </span>

                <span
                    class="relative flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-8 py-4 font-semibold text-white transition-all duration-300 group-hover:bg-transparent">

                    <i
                        class="ri-save-line transition-transform duration-300 group-hover:translate-x-1">
                    </i>

                    Update Anggota

                </span>

            </button>

            <!-- Cancel -->
            <a href="/admin/anggota"
                class="w-full sm:w-auto flex items-center justify-center gap-2 bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 hover:text-white px-8 py-4 rounded-2xl transition duration-300">

                <i class="ri-close-line"></i>

                Batal

            </a>

        </div>

    </form>

</div>

@endsection