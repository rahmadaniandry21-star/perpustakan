<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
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

        .menu-item:hover::before {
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

                <!-- Logo -->
                <div
                    class="flex items-center gap-4 mb-12">

                    <div
                        class="w-14 h-14 rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 flex items-center justify-center shadow-lg">

                        <i class="ri-book-3-line text-2xl"></i>

                    </div>

                    <div>

                        <h2 class="text-2xl font-bold">
                            Perpustakaan
                        </h2>

                        <p class="text-slate-400 text-sm">
                            Admin Panel
                        </p>

                    </div>

                </div>

                <!-- MENU -->
                <div class="space-y-3">

                    <!-- Dashboard -->
                    <a href="/admin/dashboard"
                        class="menu-item flex items-center gap-4 bg-white/5 hover:bg-blue-600/20 border border-white/5 hover:border-blue-500/30 transition-all duration-300 px-5 py-4 rounded-2xl group">

                        <div
                            class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center text-xl group-hover:scale-110 transition">

                            <i class="ri-dashboard-3-line"></i>

                        </div>

                        <div>

                            <p class="font-semibold">
                                Dashboard
                            </p>

                            <p class="text-sm text-slate-400">
                                Overview sistem
                            </p>

                        </div>

                    </a>

                    <!-- Buku -->
                    <a href="/admin/buku"
                        class="menu-item flex items-center gap-4 bg-white/5 hover:bg-blue-600/20 border border-white/5 hover:border-blue-500/30 transition-all duration-300 px-5 py-4 rounded-2xl group">

                        <div
                            class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center text-xl group-hover:scale-110 transition">

                            <i class="ri-book-open-line"></i>

                        </div>

                        <div>

                            <p class="font-semibold">
                                Buku
                            </p>

                            <p class="text-sm text-slate-400">
                                Kelola data buku
                            </p>

                        </div>

                    </a>

                    <!-- Kategori -->
                    <a href="/admin/kategori"
                        class="menu-item flex items-center gap-4 bg-white/5 hover:bg-blue-600/20 border border-white/5 hover:border-blue-500/30 transition-all duration-300 px-5 py-4 rounded-2xl group">

                        <div
                            class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center text-xl group-hover:scale-110 transition">

                            <i class="ri-folder-2-line"></i>

                        </div>

                        <div>

                            <p class="font-semibold">
                                Kategori
                            </p>

                            <p class="text-sm text-slate-400">
                                Data kategori buku
                            </p>

                        </div>

                    </a>

                    <!-- Anggota -->
                    <a href="/admin/anggota"
                        class="menu-item flex items-center gap-4 bg-white/5 hover:bg-blue-600/20 border border-white/5 hover:border-blue-500/30 transition-all duration-300 px-5 py-4 rounded-2xl group">

                        <div
                            class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center text-xl group-hover:scale-110 transition">

                            <i class="ri-team-line"></i>

                        </div>

                        <div>

                            <p class="font-semibold">
                                Anggota
                            </p>

                            <p class="text-sm text-slate-400">
                                Kelola anggota
                            </p>

                        </div>

                    </a>

                </div>

            </div>

            <!-- Bottom -->
            <div>

                <!-- User -->
                <div
                    class="bg-white/5 border border-white/10 rounded-2xl p-4 mb-4 flex items-center gap-3">

                    <div
                        class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 flex items-center justify-center">

                        <i class="ri-user-3-line text-lg"></i>

                    </div>

                    <div>

                        <h4 class="font-semibold">
                            Admin
                        </h4>

                        <p class="text-sm text-slate-400">
                            Administrator
                        </p>

                    </div>

                </div>

                <!-- Logout -->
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

                <div>

                    <h1
                        class="text-3xl font-bold">
                        Dashboard
                    </h1>

                    <p
                        class="text-slate-400 mt-1">
                        Selamat datang di sistem perpustakaan digital
                    </p>

                </div>

                <!-- RIGHT -->
                <div
                    class="flex items-center gap-4">

                    <!-- Search -->
                    <div
                        class="hidden md:flex items-center bg-slate-900 border border-white/10 rounded-2xl px-4 py-3 w-[260px]">

                        <i
                            class="ri-search-2-line text-slate-500 mr-3">
                        </i>

                        <input type="text"
                            placeholder="Cari sesuatu..."
                            class="bg-transparent outline-none text-sm text-white w-full placeholder:text-slate-500">

                    </div>

                    <!-- Notification -->
                    <button
                        class="w-14 h-14 rounded-2xl bg-white/5 hover:bg-blue-500/20 border border-white/10 transition flex items-center justify-center text-xl">

                        <i class="ri-notification-3-line"></i>

                    </button>

                </div>

            </div>

            <!-- CONTENT -->
            <div
                class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-xl min-h-[500px]">

                @yield('content')

            </div>

        </main>

    </div>

</body>

</html>