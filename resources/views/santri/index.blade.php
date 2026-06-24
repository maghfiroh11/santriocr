<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Santri</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-slate-950 text-white">

<div class="min-h-screen p-8">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">

        <div>

            <h1 class="text-4xl font-bold">
                 Data Santri
            </h1>

            <p class="text-slate-400 mt-2">
                Manajemen data santri pada sistem OCR Santri
            </p>

        </div>

        <a
            href="{{ route('santri.create') }}"
            class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-xl font-semibold transition">

            + Tambah Santri

        </a>

    </div>

    <!-- TOTAL SANTRI -->
    <div class="grid md:grid-cols-4 gap-6 mb-8">

        <div class="bg-blue-600 rounded-2xl p-6 shadow-lg">

            <h3 class="text-lg">
                Total Santri
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ count($santris) }}
            </p>

        </div>

    </div>

    <!-- ALERT -->
    @if(session('success'))

        <div class="bg-green-600 text-white p-4 rounded-xl mb-6 shadow">

            {{ session('success') }}

        </div>

    @endif

    <!-- TABLE -->
    <div class="bg-slate-900 rounded-2xl shadow-xl overflow-hidden">

        <div class="p-6 border-b border-slate-800">

            <h2 class="text-xl font-semibold">
                Daftar Santri
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-800">

                    <tr>

                        <th class="p-4 text-left">
                            No
                        </th>

                        <th class="p-4 text-left">
                            NIS
                        </th>

                        <th class="p-4 text-left">
                            Nama
                        </th>

                        <th class="p-4 text-left">
                            Kelas
                        </th>

                        <th class="p-4 text-left">
                            Alamat
                        </th>

                        <th class="p-4 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($santris as $santri)

                    <tr class="border-b border-slate-800 hover:bg-slate-800 transition">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ $santri->nis }}
                        </td>

                        <td class="p-4">
                            {{ $santri->nama }}
                        </td>

                        <td class="p-4">
                            {{ $santri->kelas }}
                        </td>

                        <td class="p-4">
                            {{ $santri->alamat }}
                        </td>

                        <td class="p-4">

                            <div class="flex flex-wrap justify-center gap-2">

                                <a
                                    href="{{ route('santri.edit',$santri->id) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-black px-3 py-2 rounded-lg text-sm font-semibold">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('santri.destroy',$santri->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded-lg text-sm">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center p-8 text-slate-400">

                            Belum ada data santri

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- KEMBALI DASHBOARD -->
    <div class="mt-8">

        <a
            href="/dashboard"
            class="bg-slate-700 hover:bg-slate-600 px-5 py-3 rounded-xl">

            ← Kembali ke Dashboard

        </a>

    </div>

</div>

</body>
</html>
