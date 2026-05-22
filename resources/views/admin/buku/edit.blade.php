@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')

<!-- HEADER -->
<div
    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    <div>

        <h1
            class="text-4xl font-bold text-white">
            Edit Buku
        </h1>

        <p
            class="text-slate-400 mt-2">
            Update informasi dan detail data buku
        </p>

    </div>

    <!-- Back -->
    <a href="/admin/buku"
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

    <form action="/admin/buku/{{ $buku->id }}"
        method="POST"
        class="space-y-7">

        @csrf
        @method('PUT')

        <!-- GRID -->
        <div
            class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Judul Buku -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Judul Buku

                </label>

                <div class="relative">

                    <i
                        class="ri-book-open-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="judul_buku"
                        value="{{ $buku->judul_buku }}"
                        placeholder="Masukkan judul buku"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- Penulis -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Penulis

                </label>

                <div class="relative">

                    <i
                        class="ri-user-3-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="penulis"
                        value="{{ $buku->penulis }}"
                        placeholder="Masukkan nama penulis"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- Penerbit -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Penerbit

                </label>

                <div class="relative">

                    <i
                        class="ri-building-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="penerbit"
                        value="{{ $buku->penerbit }}"
                        placeholder="Masukkan penerbit"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- Tahun -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Tahun Terbit

                </label>

                <div class="relative">

                    <i
                        class="ri-calendar-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="number"
                        name="tahun_terbit"
                        value="{{ $buku->tahun_terbit }}"
                        placeholder="Masukkan tahun"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- ISBN -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    ISBN

                </label>

                <div class="relative">

                    <i
                        class="ri-barcode-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="text"
                        name="isbn"
                        value="{{ $buku->isbn }}"
                        placeholder="Masukkan ISBN"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

            <!-- Stok -->
            <div>

                <label
                    class="block text-sm font-medium text-slate-300 mb-3">

                    Stok Buku

                </label>

                <div class="relative">

                    <i
                        class="ri-stack-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                    </i>

                    <input type="number"
                        name="stok"
                        value="{{ $buku->stok }}"
                        placeholder="Masukkan stok buku"
                        class="w-full bg-slate-900 border border-white/10 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition duration-300 text-white placeholder:text-slate-500 pl-12 pr-4 py-4 rounded-2xl">

                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <div
            class="flex flex-col sm:flex-row items-center gap-4 pt-4">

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

                    Update Buku

                </span>

            </button>

            <!-- Cancel -->
            <a href="/admin/buku"
                class="w-full sm:w-auto flex items-center justify-center gap-2 bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 hover:text-white px-8 py-4 rounded-2xl transition duration-300">

                <i class="ri-close-line"></i>

                Batal

            </a>

        </div>

    </form>

</div>

@endsection