@extends('layouts.app')

@section('content')

<div class="space-y-8">

    <!-- HERO -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-3xl p-8 text-white shadow-2xl">

        <h1 class="text-4xl font-bold mb-2">
            Selamat Datang, {{ auth()->user()->name }}
        </h1>

        <p class="text-lg opacity-90">
            Monitoring OCR, CER dan Accuracy dokumen administrasi santri.
        </p>

        @if(auth()->user()->role == 'admin')

        <div class="mt-4 inline-block px-4 py-2 bg-yellow-400 text-black rounded-xl font-bold">
             Admin
        </div>

        @endif

    </div>

    <!-- CARD -->
    <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-6">

        <div class="bg-white rounded-3xl shadow-xl p-6">
            <p class="text-slate-500">Total Santri</p>
            <h2 class="text-5xl font-bold text-blue-600 mt-3">
                {{ $totalSantri }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6">
            <p class="text-slate-500">Total OCR</p>
            <h2 class="text-5xl font-bold text-pink-600 mt-3">
                {{ $totalOCR }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6">
            <p class="text-slate-500">Akurasi OCR</p>
            <h2 class="text-5xl font-bold text-green-600 mt-3">
                {{ $accuracy ?? 0 }}%
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6">
            <p class="text-slate-500">CER</p>
            <h2 class="text-5xl font-bold text-purple-600 mt-3">
                {{ $cer ?? 0 }}
            </h2>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="grid lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-3xl shadow-xl p-6">

            <h3 class="text-xl font-bold mb-4">
                Grafik Akurasi OCR
            </h3>

            <canvas id="ocrChart"></canvas>

        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6">

            <h3 class="text-xl font-bold mb-4">
                Grafik Character Error Rate (CER)
            </h3>

            <canvas id="cerChart"></canvas>

        </div>

    </div>

    <!-- QUICK ACTION -->
    <div class="grid lg:grid-cols-3 gap-6">

        <a href="/santri"
           class="bg-blue-600 hover:scale-105 transition duration-300 text-white rounded-3xl p-8 shadow-xl">

            <h3 class="text-2xl font-bold">
                Data Santri
            </h3>

            <p class="mt-3">
                Kelola seluruh data santri
            </p>

        </a>

        <a href="/berkas/create"
           class="bg-green-600 hover:scale-105 transition duration-300 text-white rounded-3xl p-8 shadow-xl">

            <h3 class="text-2xl font-bold">
                📤 Upload OCR
            </h3>

            <p class="mt-3">
                Upload dokumen dan scan OCR
            </p>

        </a>

        <a href="/berkas"
           class="bg-purple-600 hover:scale-105 transition duration-300 text-white rounded-3xl p-8 shadow-xl">

            <h3 class="text-2xl font-bold">
                📄 Riwayat OCR
            </h3>

            <p class="mt-3">
                Lihat hasil OCR sebelumnya
            </p>

        </a>

    </div>

    @if(auth()->user()->role == 'admin')

    <!-- FITUR KHUSUS ADMIN -->

    <div class="border-t pt-8">

        <h2 class="text-3xl font-bold mb-6">
            Menu Administrator
        </h2>

        <div class="grid lg:grid-cols-2 gap-6">

            <a href="/laporan-ocr"
               class="bg-red-600 text-white rounded-3xl p-8 shadow-xl hover:scale-105 transition">

                <h3 class="text-2xl font-bold">
                    📑 Laporan OCR
                </h3>

                <p class="mt-3">
                    Lihat seluruh hasil OCR semua user
                </p>

            </a>

            <a href="/analisis-ocr"
               class="bg-yellow-500 text-black rounded-3xl p-8 shadow-xl hover:scale-105 transition">

                <h3 class="text-2xl font-bold">
                    📊 Analisis OCR
                </h3>

                <p class="mt-3">
                    Bandingkan Accuracy, CER dan Confidence seluruh user
                </p>

            </a>

        </div>

    </div>

    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('ocrChart'), {

    type:'bar',

    data:{
        labels:['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets:[{
            label:'OCR',
            data:[10,15,25,18,30,40]
        }]
    }

});

new Chart(document.getElementById('cerChart'), {

    type:'line',

    data:{
        labels:['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets:[{
            label:'CER',
            data:[5,4,3,2,2,1]
        }]
    }

});

</script>

@endsection
