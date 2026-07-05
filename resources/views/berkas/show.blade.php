@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="bg-white rounded-3xl shadow-xl p-8">

        <h1 class="text-3xl font-bold mb-6">
            📄 Detail Dokumen OCR
        </h1>

        <div class="grid md:grid-cols-2 gap-8">

            <!-- Preview File -->
            <div>

                <img
                    src="{{ asset('storage/' . $berkas->file_path) }}"
                    alt="Dokumen OCR"
                    class="w-full rounded-xl border shadow">

            </div>

            <!-- Informasi -->
            <div>

                <div class="space-y-5">

                    <div>
                        <span class="font-semibold text-slate-600">Nama File</span><br>
                        <span class="text-lg">{{ $berkas->nama_file }}</span>
                    </div>

                    <div>
                        <span class="font-semibold text-slate-600">Confidence</span><br>
                        <span class="text-lg">{{ number_format($berkas->confidence,2) }} %</span>
                    </div>

                    <div>
                        <span class="font-semibold text-slate-600">CER</span><br>
                        <span class="text-lg">{{ $berkas->cer }}</span>
                    </div>

                    <div>
                        <span class="font-semibold text-slate-600">Accuracy</span><br>
                        <span class="text-lg">{{ number_format($berkas->accuracy,2) }} %</span>
                    </div>

                </div>

            </div>

        </div>

        <hr class="my-8">

        <h2 class="text-2xl font-bold mb-4">
            📝 Hasil OCR
        </h2>

        <textarea
            readonly
            class="w-full h-96 border rounded-xl p-4 bg-slate-50">{{ $berkas->ocr_result }}</textarea>

        <div class="mt-8">

            <a
                href="{{ route('berkas.index') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                ← Kembali ke Riwayat OCR

            </a>

        </div>

    </div>

</div>

@endsection
