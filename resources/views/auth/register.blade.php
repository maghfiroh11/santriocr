<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - OCR Santri</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <div class="bg-slate-900/90 backdrop-blur rounded-3xl shadow-2xl p-8 border border-slate-700">

            <div class="text-center mb-8">

                <div class="w-24 h-24 mx-auto rounded-3xl bg-green-600 flex items-center justify-center shadow-lg mb-5">

                    <span class="text-4xl">
                        👤
                    </span>

                </div>

                <h1 class="text-4xl font-bold text-white">
                    Daftar Akun
                </h1>

                <p class="text-slate-400 mt-3">
                    Buat akun baru untuk mengakses OCR Santri
                </p>

            </div>

            @if ($errors->any())
                <div class="bg-red-600 text-white p-3 rounded-xl mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST">

                @csrf

                <div class="mb-4">

                    <label class="block text-slate-300 mb-2 font-medium">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full p-4 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <div class="mb-4">

                    <label class="block text-slate-300 mb-2 font-medium">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full p-4 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <div class="mb-4">

                    <label class="block text-slate-300 mb-2 font-medium">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full p-4 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <div class="mb-6">

                    <label class="block text-slate-300 mb-2 font-medium">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full p-4 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 transition duration-300 p-4 rounded-xl text-white font-bold text-lg shadow-lg">

                    Daftar Sekarang

                </button>

            </form>

            <div class="mt-8 text-center">

                <p class="text-slate-400">

                    Sudah memiliki akun?

                    <a
                        href="/login"
                        class="text-blue-400 hover:text-blue-300 font-semibold">

                        Login

                    </a>

                </p>

            </div>

        </div>

        <div class="text-center mt-6 text-slate-500 text-sm">

            © {{ date('Y') }} OCR Santri

        </div>

    </div>

</body>
</html>
