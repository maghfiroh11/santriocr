@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

```
<!-- HEADER -->
<div class="mb-8">

    <h1 class="text-4xl font-bold text-slate-800 flex items-center gap-3">
        📷 Scan OCR Dokumen
    </h1>

    <p class="text-slate-500 mt-3 text-lg">
        Upload gambar dokumen dan sistem akan membaca isi teks secara otomatis menggunakan Tesseract OCR.
    </p>

</div>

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

@if ($errors->any())

    <div class="bg-red-500 text-white p-4 rounded-2xl mb-6">

        <ul class="list-disc ml-5">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="grid lg:grid-cols-3 gap-8">

    <!-- FORM OCR -->
    <div class="lg:col-span-2">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 p-8">

                <h2 class="text-3xl font-bold text-white">
                    Upload Dokumen OCR
                </h2>

                <p class="text-blue-100 mt-2">
                    Format JPG, JPEG, PNG • Maksimal 5 MB
                </p>

            </div>

            <div class="p-8">

                <form
                    action="{{ route('berkas.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-6">

                        <label class="block font-semibold text-slate-700 mb-3">

                            Pilih Gambar Dokumen

                        </label>

                        <input
                            id="fileInput"
                            type="file"
                            name="file"
                            accept=".jpg,.jpeg,.png"
                            required
                            class="w-full border-2 border-dashed border-slate-300 rounded-2xl p-4">

                    </div>

                    <div class="mb-6">

                        <img
                            id="preview"
                            class="hidden w-full max-h-[500px] object-contain rounded-2xl border border-slate-300">

                    </div>

                    <button
                        type="submit"
                        class="w-full py-4 rounded-2xl text-lg font-bold
                        bg-gradient-to-r from-green-500 to-emerald-600
                        hover:from-green-600 hover:to-emerald-700
                        text-white shadow-lg transition">

                        🔍 Scan OCR Sekarang

                    </button>

                </form>

            </div>

        </div>

    </div>

    <!-- INFO -->
    <div>

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-6">

            <h3 class="font-bold text-xl mb-4">
                ⚡ Fitur OCR
            </h3>

            <ul class="space-y-3 text-slate-600">

                <li>✅ Scan otomatis</li>
                <li>✅ Simpan ke database</li>
                <li>✅ Riwayat OCR</li>
                <li>✅ Tesseract OCR</li>

            </ul>

        </div>

        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl p-6 text-white shadow-xl">

            <h3 class="font-bold text-2xl mb-2">
                OCR Engine
            </h3>

            <p>
                Sistem akan membaca teks dari gambar dan menyimpannya secara otomatis ke Riwayat OCR.
            </p>

        </div>

    </div>

</div>
```

</div>

<script>

document.getElementById('fileInput').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            const preview = document.getElementById('preview');

            preview.src = event.target.result;

            preview.classList.remove('hidden');

        }

        reader.readAsDataURL(file);

    }

});

</script>

@endsection
