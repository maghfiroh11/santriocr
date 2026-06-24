@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-slate-800">
                📂 Riwayat OCR
            </h1>

            <p class="text-slate-500 mt-2">
                Daftar dokumen yang telah diproses OCR
            </p>

        </div>

        <a
            href="{{ route('berkas.create') }}"
            class="px-6 py-3 rounded-2xl bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold shadow-lg hover:scale-105 transition">

            ➕ Scan Dokumen Baru

        </a>

    </div>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">No</th>

                        <th class="p-4 text-left">Nama File</th>

                        <th class="p-4 text-left">Santri</th>

                        <th class="p-4 text-center">Status OCR</th>

                        <th class="p-4 text-center">Confidence</th>

                        <th class="p-4 text-center">CER</th>

                        <th class="p-4 text-center">Accuracy</th>

                        <th class="p-4 text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($berkas as $item)

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ $item->nama_file }}
                        </td>

                        <td class="p-4">
                            {{ $item->santri->nama ?? '-' }}
                        </td>

                        <td class="p-4 text-center">

                            @if($item->ocr_result)

                                <span class="bg-green-100 text-green-700 px-3 py-2 rounded-xl text-sm font-semibold">
                                    OCR Selesai
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-3 py-2 rounded-xl text-sm font-semibold">
                                    Gagal
                                </span>

                            @endif

                        </td>

                        <td class="p-4 text-center">
                            {{ number_format($item->confidence ?? 0, 2) }}%
                        </td>

                        <td class="p-4 text-center">
                            {{ $item->cer ?? 0 }}
                        </td>

                        <td class="p-4 text-center">
                            {{ $item->accuracy ?? 0 }}%
                        </td>

                        <td class="p-4">

                            <div class="flex flex-col gap-2">

                                <a
                                    href="{{ asset('storage/'.$item->file_path) }}"
                                    target="_blank"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-xl text-center">

                                    📄 Lihat File

                                </a>

                                @if($item->ocr_result)

                                <button
                                    onclick="showOCR(`{{ addslashes($item->ocr_result) }}`)"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-xl">

                                    🔍 Hasil OCR

                                </button>

                                <form
                                    action="{{ route('berkas.groundtruth',$item->id) }}"
                                    method="POST">

                                    @csrf

                                    <textarea
                                        name="ground_truth"
                                        rows="3"
                                        placeholder="Masukkan teks asli untuk menghitung CER..."
                                        class="w-full border rounded-xl p-2 text-sm"></textarea>

                                    <button
                                        type="submit"
                                        class="mt-2 w-full bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-xl">

                                        ✏ Hitung CER

                                    </button>

                                </form>

                                @endif

                                <form
                                    action="{{ route('berkas.destroy',$item->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-xl">

                                        🗑 Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="p-10 text-center text-slate-500">

                            Belum ada data OCR

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- MODAL OCR -->

<div
    id="ocrModal"
    class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">

    <div class="bg-white w-11/12 md:w-3/4 rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-5 flex justify-between items-center">

            <h2 class="text-white text-2xl font-bold">
                Hasil OCR
            </h2>

            <button
                onclick="closeOCR()"
                class="text-white text-3xl">
                ×
            </button>

        </div>

        <div class="p-6">

            <textarea
                id="ocrText"
                class="w-full h-[450px] border rounded-2xl p-4"
                readonly></textarea>

        </div>

    </div>

</div>

<script>

function showOCR(text)
{
    document.getElementById('ocrText').value = text;

    document.getElementById('ocrModal')
        .classList.remove('hidden');

    document.getElementById('ocrModal')
        .classList.add('flex');
}

function closeOCR()
{
    document.getElementById('ocrModal')
        .classList.remove('flex');

    document.getElementById('ocrModal')
        .classList.add('hidden');
}

</script>

@endsection