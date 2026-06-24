<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCR Santri</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-80 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-800 text-white flex flex-col shadow-2xl">

        <!-- LOGO -->
        <div class="p-8 border-b border-slate-700">

            <div class="flex items-center gap-4">

                <div class="w-16 h-16 rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-2xl font-bold shadow-lg">
                    O
                </div>

                <div>
                    <h1 class="text-3xl font-bold">
                        OCR Santri
                    </h1>

                    <p class="text-slate-400">
                        Sistem Administrasi Digital
                    </p>
                </div>

            </div>

        </div>

        <!-- MENU -->
        <div class="flex-1 p-6">

            <p class="text-xs uppercase tracking-widest text-slate-500 mb-4">
                Menu Utama
            </p>

            <nav class="space-y-3">

                <a href="/dashboard"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-800 hover:bg-blue-600 transition-all duration-300 hover:translate-x-2">

                    <span class="text-xl">📊</span>
                    <span class="font-medium">Dashboard</span>

                </a>

                <a href="/santri"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-800 hover:bg-green-600 transition-all duration-300 hover:translate-x-2">

                    <span class="text-xl">👨‍🎓</span>
                    <span class="font-medium">Data Santri</span>

                </a>

                <a href="/santri/create"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-800 hover:bg-cyan-600 transition-all duration-300 hover:translate-x-2">

                    <span class="text-xl">📝</span>
                    <span class="font-medium">Input Manual</span>

                </a>

                <a href="/berkas/create"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-800 hover:bg-purple-600 transition-all duration-300 hover:translate-x-2">

                    <span class="text-xl">📷</span>
                    <span class="font-medium">Scan OCR</span>

                </a>

                <a href="/berkas"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-800 hover:bg-pink-600 transition-all duration-300 hover:translate-x-2">

                    <span class="text-xl">📄</span>
                    <span class="font-medium">Riwayat OCR</span>

                </a>

            </nav>

        </div>

        <!-- USER CARD -->
        @auth

        <div class="p-6 border-t border-slate-700">

            <div class="bg-slate-800 rounded-3xl p-5 shadow-xl">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-xl font-bold shadow-lg">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>

                    <div>

                        <h3 class="font-bold text-lg">
                            {{ auth()->user()->name }}
                        </h3>

                        <p class="text-slate-400 text-sm">
                            Administrator
                        </p>

                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST" class="mt-5">

                    @csrf

                    <button
                        type="submit"
                        class="w-full py-3 rounded-2xl font-bold
                               bg-gradient-to-r from-red-500 to-red-700
                               hover:from-red-600 hover:to-red-800
                               hover:scale-105
                               active:scale-95
                               transition-all duration-300
                               shadow-lg">

                        🚪 Logout

                    </button>

                </form>

            </div>

        </div>

        @endauth

    </aside>

    <!-- MAIN -->
    <main class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white shadow-sm px-10 py-6">

            <div class="flex justify-between items-center">

                <div>

                    <h2 class="text-3xl font-bold text-slate-800">
                        OCR Santri
                    </h2>

                    <p class="text-slate-500">
                        Sistem Pengelolaan Dokumen dan OCR
                    </p>

                </div>

                <div class="flex items-center gap-3 bg-green-50 px-5 py-3 rounded-2xl">

                    <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>

                    <span class="font-semibold text-green-700">
                        Sistem Online
                    </span>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <section class="flex-1 p-8 bg-gradient-to-br from-slate-100 via-slate-50 to-white">

            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-2xl mb-6 shadow-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white p-4 rounded-2xl mb-6 shadow-lg">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </section>

    </main>

</div>

</body>
</html>
