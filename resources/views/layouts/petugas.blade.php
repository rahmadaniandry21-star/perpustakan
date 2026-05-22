<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            overflow-x: hidden;
        }

        .menu-item {
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: #38bdf8;
            transform: scaleY(0);
            transition: 0.3s;
            border-radius: 20px;
        }

        .menu-item:hover::before,
        .menu-active::before {
            transform: scaleY(1);
        }
    </style>

</head>

<body
    class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 text-white">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside
            class="w-[280px] bg-slate-950/80 border-r border-white/10 backdrop-blur-xl p-6 flex flex-col justify-between">

            <div>

                <!-- LOGO -->
                <div
                    class="flex items-center gap-4 mb-12">

                    <div
                        class="w-14 h-14 rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg">

                        <i class="ri-user-star-line text-2xl"></i>

                    </div>

                    <div>

                        <h2 class="text-2xl font-bold">
                            Petugas
                        </h2>

                        <p class="text-slate-400 text-sm">
                            Library Panel
                        </p>

                    </div>

                </div>

                <!-- MENU -->
                <div class="space-y-3">

                    <!-- Dashboard -->
                    <a href="/petugas/dashboard"
                        class="menu-item {{ request()->is('petugas/dashboard') ? 'menu-active bg-cyan-500/10 border border-cyan-500/20' : 'bg-white/5 border border-white/5 hover:bg-cyan-500/10 hover:border-cyan-500/20' }} flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300 group">

                        <div
                            class="w-11 h-11 rounded-xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-xl group-hover:scale-110 transition">

                            <i class="ri-dashboard-3-line"></i>

                        </div>

                        <div>

                            <p class="font-semibold text-white">
                                Dashboard
                            </p>

                            <p class="text-sm text-slate-400">
                                Overview sistem
                            </p>

                        </div>

                    </a>

                    <!-- Peminjaman -->
                    <a href="/admin/peminjaman"
                        class="menu-item {{ request()->is('admin/peminjaman*') ? 'menu-active bg-orange-500/10 border border-orange-500/20' : 'bg-white/5 border border-white/5 hover:bg-orange-500/10 hover:border-orange-500/20' }} flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300 group">

                        <div
                            class="w-11 h-11 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 text-xl group-hover:scale-110 transition">

                            <i class="ri-bookmark-3-line"></i>

                        </div>

                        <div>

                            <p class="font-semibold text-white">
                                Peminjaman
                            </p>

                            <p class="text-sm text-slate-400">
                                Kelola transaksi
                            </p>

                        </div>

                    </a>

                </div>

            </div>

            <!-- BOTTOM -->
            <div>

                <!-- USER -->
                <div
                    class="bg-white/5 border border-white/10 rounded-2xl p-4 mb-4 flex items-center gap-3">

                    <div
                        class="w-12 h-12 rounded-full bg-gradient-to-r from-cyan-500 to-blue-500 flex items-center justify-center">

                        <i class="ri-user-3-line text-lg"></i>

                    </div>

                    <div>

                        <h4 class="font-semibold text-white">
                            {{ Auth::user()->name }}
                        </h4>

                        <p class="text-sm text-slate-400">
                            Petugas Perpustakaan
                        </p>

                    </div>

                </div>

                <!-- LOGOUT -->
                <a href="/logout"
                    class="flex items-center justify-center gap-3 bg-red-500/10 hover:bg-red-500 text-red-300 hover:text-white border border-red-500/20 transition-all duration-300 py-4 rounded-2xl font-semibold group">

                    <i
                        class="ri-logout-box-r-line text-lg group-hover:translate-x-1 transition">
                    </i>

                    Logout

                </a>

            </div>

        </aside>

        <!-- CONTENT -->
        <main
            class="flex-1 p-8 overflow-y-auto">

            <!-- TOPBAR -->
            <div
                class="bg-white/5 border border-white/10 backdrop-blur-xl rounded-3xl px-8 py-6 mb-8 flex items-center justify-between">

                <!-- LEFT -->
                <div>

                    <h1
                        class="text-3xl font-bold text-white">
                        Sistem Informasi Perpustakaan
                    </h1>

                    <p
                        class="text-slate-400 mt-1">
                        Panel Petugas Perpustakaan
                    </p>

                </div>

                <!-- RIGHT -->
                <div
                    class="flex items-center gap-4">

                    <!-- SEARCH -->
                    <div
                        class="hidden md:flex items-center bg-slate-900 border border-white/10 rounded-2xl px-4 py-3 w-[260px]">

                        <i
                            class="ri-search-2-line text-slate-500 mr-3">
                        </i>

                        <input type="text"
                            placeholder="Cari sesuatu..."
                            class="bg-transparent outline-none text-sm text-white w-full placeholder:text-slate-500">

                    </div>

                    <!-- NOTIF -->
                    <button
                        class="w-14 h-14 rounded-2xl bg-white/5 hover:bg-cyan-500/20 border border-white/10 transition flex items-center justify-center text-xl">

                        <i class="ri-notification-3-line"></i>

                    </button>

                </div>

            </div>

            <!-- STATISTIK -->
            <div
                class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">

                <!-- TOTAL -->
                <div
                    class="bg-gradient-to-br from-cyan-600/20 to-cyan-900/20 border border-cyan-500/20 rounded-3xl p-6">

                    <div
                        class="flex items-center justify-between">

                        <div>

                            <p class="text-slate-300 text-sm">
                                Total Peminjaman
                            </p>

                            <h1
                                class="text-5xl font-bold text-white mt-3">

                                {{ \App\Models\Peminjaman::count() }}

                            </h1>

                        </div>

                        <div
                            class="w-16 h-16 rounded-2xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-3xl">

                            <i class="ri-bookmark-3-line"></i>

                        </div>

                    </div>

                </div>

                <!-- DIPINJAM -->
                <div
                    class="bg-gradient-to-br from-orange-600/20 to-orange-900/20 border border-orange-500/20 rounded-3xl p-6">

                    <div
                        class="flex items-center justify-between">

                        <div>

                            <p class="text-slate-300 text-sm">
                                Buku Dipinjam
                            </p>

                            <h1
                                class="text-5xl font-bold text-white mt-3">

                                {{ \App\Models\Peminjaman::where('status', 'dipinjam')->count() }}

                            </h1>

                        </div>

                        <div
                            class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-400 text-3xl">

                            <i class="ri-time-line"></i>

                        </div>

                    </div>

                </div>

                <!-- DIKEMBALIKAN -->
                <div
                    class="bg-gradient-to-br from-emerald-600/20 to-emerald-900/20 border border-emerald-500/20 rounded-3xl p-6">

                    <div
                        class="flex items-center justify-between">

                        <div>

                            <p class="text-slate-300 text-sm">
                                Buku Dikembalikan
                            </p>

                            <h1
                                class="text-5xl font-bold text-white mt-3">

                                {{ \App\Models\Peminjaman::where('status', 'dikembalikan')->count() }}

                            </h1>

                        </div>

                        <div
                            class="w-16 h-16 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-3xl">

                            <i class="ri-checkbox-circle-line"></i>

                        </div>

                    </div>

                </div>

            </div>

            <!-- MAIN CONTENT -->
            <div
                class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-xl mb-8">

                @yield('content')

            </div>

            <!-- AKTIVITAS -->
            <div
                class="bg-white/5 border border-white/10 rounded-3xl overflow-hidden backdrop-blur-xl">

                <!-- HEADER -->
                <div
                    class="p-6 border-b border-white/10">

                    <h2
                        class="text-2xl font-bold text-white">
                        Aktivitas Terbaru
                    </h2>

                    <p
                        class="text-slate-400 mt-1">
                        Aktivitas peminjaman terbaru
                    </p>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead>

                            <tr
                                class="border-b border-white/10 bg-white/[0.03] text-slate-300">

                                <th class="text-left py-5 px-6">
                                    Nama Anggota
                                </th>

                                <th class="text-left py-5 px-6">
                                    Buku
                                </th>

                                <th class="text-left py-5 px-6">
                                    Status
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach(\App\Models\Peminjaman::latest()->take(5)->get() as $item)

                            <tr
                                class="border-b border-white/5 hover:bg-white/[0.03] transition duration-300">

                                <!-- Nama -->
                                <td
                                    class="py-5 px-6 text-white font-medium">

                                    {{ $item->anggota->nama_anggota }}

                                </td>

                                <!-- Buku -->
                                <td
                                    class="py-5 px-6 text-slate-300">

                                    {{ $item->buku->judul_buku }}

                                </td>

                                <!-- Status -->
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

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- FOOTER -->
            <div
                class="mt-8 text-center text-slate-500 text-sm">

                © 2026 Sistem Informasi Perpustakaan

            </div>

        </main>

    </div>

</body>

</html>