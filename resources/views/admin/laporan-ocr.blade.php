@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-slate-800">
            📑 Laporan OCR
        </h1>

        <p class="text-slate-500 mt-2">
            Seluruh hasil OCR dari semua pengguna sistem
        </p>

    </div>

    <!-- CARD STATISTIK -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

        <div class="bg-blue-600 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Total Dokumen
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $berkas->count() }}
            </p>

        </div>

        <div class="bg-green-600 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Rata-rata Accuracy
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ round($berkas->avg('accuracy'),2) }}%
            </p>

        </div>

        <div class="bg-purple-600 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Rata-rata CER
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ round($berkas->avg('cer'),4) }}
            </p>

        </div>

        <div class="bg-orange-500 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Confidence OCR
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ round($berkas->avg('confidence'),2) }}%
            </p>

        </div>

    </div>

    <!-- TABEL -->

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">No</th>

                        <th class="p-4 text-left">
                            Nama File
                        </th>

                        <th class="p-4 text-left">
                            Santri
                        </th>

                        <th class="p-4 text-center">
                            Accuracy
                        </th>

                        <th class="p-4 text-center">
                            CER
                        </th>

                        <th class="p-4 text-center">
                            Confidence
                        </th>

                        <th class="p-4 text-center">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($berkas as $item)

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ $item->nama_file }}
                        </td>

                        <td class="p-4">
                            {{ $item->santri->nama ?? '-' }}
                        </td>

                        <td class="p-4 text-center">

                            <span class="bg-green-100 text-green-700 px-3 py-2 rounded-xl font-semibold">

                                {{ $item->accuracy }}%

                            </span>

                        </td>

                        <td class="p-4 text-center">

                            <span class="bg-purple-100 text-purple-700 px-3 py-2 rounded-xl font-semibold">

                                {{ $item->cer }}

                            </span>

                        </td>

                        <td class="p-4 text-center">

                            <span class="bg-blue-100 text-blue-700 px-3 py-2 rounded-xl font-semibold">

                                {{ $item->confidence }}%

                            </span>

                        </td>

                        <td class="p-4 text-center">

                            @if($item->accuracy >= 90)

                                <span class="bg-green-500 text-white px-3 py-2 rounded-xl">
                                    Sangat Baik
                                </span>

                            @elseif($item->accuracy >= 75)

                                <span class="bg-yellow-500 text-white px-3 py-2 rounded-xl">
                                    Baik
                                </span>

                            @else

                                <span class="bg-red-500 text-white px-3 py-2 rounded-xl">
                                    Buruk
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center p-10 text-slate-500">

                            Belum ada data OCR

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
