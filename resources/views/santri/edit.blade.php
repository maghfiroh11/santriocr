<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Santri</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-slate-950 text-white">

<div class="min-h-screen p-8">

    <div class="max-w-3xl mx-auto">

        <div class="mb-8">

            <h1 class="text-4xl font-bold">
                ✏️ Edit Data Santri
            </h1>

            <p class="text-slate-400 mt-2">
                Perbarui informasi santri yang sudah tersimpan.
            </p>

        </div>

        <div class="bg-slate-900 rounded-2xl shadow-xl p-8">

            @if ($errors->any())

                <div class="bg-red-600 text-white p-4 rounded-xl mb-6">

                    <ul class="list-disc ml-5">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                action="{{ route('santri.update', $santri->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-5">

                    <label class="block mb-2 font-semibold">
                        NIS
                    </label>

                    <input
                        type="text"
                        name="nis"
                        value="{{ old('nis', $santri->nis) }}"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <div class="mb-5">

                    <label class="block mb-2 font-semibold">
                        Nama Santri
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $santri->nama) }}"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <div class="mb-5">

                    <label class="block mb-2 font-semibold">
                        Kelas
                    </label>

                    <input
                        type="text"
                        name="kelas"
                        value="{{ old('kelas', $santri->kelas) }}"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-green-500">

                </div>

                <div class="mb-6">

                    <label class="block mb-2 font-semibold">
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        rows="5"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('alamat', $santri->alamat) }}</textarea>

                </div>

                <div class="flex flex-col md:flex-row gap-3">

                    <a
                        href="{{ route('santri.index') }}"
                        class="bg-slate-700 hover:bg-slate-600 text-center px-5 py-3 rounded-xl">

                        ← Kembali

                    </a>

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 px-5 py-3 rounded-xl font-semibold">

                        💾 Update Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>

