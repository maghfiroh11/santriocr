@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-slate-800">
            📊 Analisis OCR
        </h1>

        <p class="text-slate-500 mt-2">
            Analisis Accuracy, CER dan Confidence seluruh hasil OCR
        </p>

    </div>

    <!-- STATISTIK -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

        <div class="bg-blue-600 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Total OCR
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $berkas->count() }}
            </p>

        </div>

        <div class="bg-green-600 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Accuracy Tertinggi
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $berkas->max('accuracy') }}%
            </p>

        </div>

        <div class="bg-purple-600 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                CER Terendah
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ $berkas->min('cer') }}
            </p>

        </div>

        <div class="bg-orange-500 text-white rounded-3xl p-6 shadow-xl">

            <h3 class="text-lg opacity-80">
                Confidence Rata-rata
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ round($berkas->avg('confidence'),2) }}%
            </p>

        </div>

    </div>

    <!-- OCR TERBAIK -->

    <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">

        <h2 class="text-2xl font-bold mb-6 text-green-600">
            🏆 Ranking OCR Terbaik
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-green-100">

                    <tr>

                        <th class="p-4 text-left">Peringkat</th>
                        <th class="p-4 text-left">Nama File</th>
                        <th class="p-4 text-left">Santri</th>
                        <th class="p-4 text-center">Accuracy</th>
                        <th class="p-4 text-center">CER</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($berkas->sortByDesc('accuracy')->take(10) as $item)

                    <tr class="border-b">

                        <td class="p-4">
                            #{{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ $item->nama_file }}
                        </td>

                        <td class="p-4">
                            {{ $item->santri->nama ?? '-' }}
                        </td>

                        <td class="p-4 text-center text-green-600 font-bold">
                            {{ $item->accuracy }}%
                        </td>

                        <td class="p-4 text-center">
                            {{ $item->cer }}
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <!-- OCR TERBURUK -->

    <div class="bg-white rounded-3xl shadow-xl p-6">

        <h2 class="text-2xl font-bold mb-6 text-red-600">
            ⚠️ OCR Paling Sulit Dibaca
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-red-100">

                    <tr>

                        <th class="p-4 text-left">Peringkat</th>
                        <th class="p-4 text-left">Nama File</th>
                        <th class="p-4 text-left">Santri</th>
                        <th class="p-4 text-center">Accuracy</th>
                        <th class="p-4 text-center">CER</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($berkas->sortBy('accuracy')->take(10) as $item)

                    <tr class="border-b">

                        <td class="p-4">
                            #{{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ $item->nama_file }}
                        </td>

                        <td class="p-4">
                            {{ $item->santri->nama ?? '-' }}
                        </td>

                        <td class="p-4 text-center text-red-600 font-bold">
                            {{ $item->accuracy }}%
                        </td>

                        <td class="p-4 text-center">
                            {{ $item->cer }}
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection