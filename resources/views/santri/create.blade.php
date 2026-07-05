@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-slate-800 flex items-center gap-3">
            👨‍🎓 Tambah Data Santri
        </h1>

        <p class="text-slate-500 mt-2">
            Tambahkan data santri secara manual atau lengkapi data hasil OCR.
        </p>

    </div>

    @if ($errors->any())

        <div class="bg-red-500 text-white rounded-2xl p-5 mb-6 shadow">

            <h3 class="font-bold mb-2">
                Terjadi Kesalahan
            </h3>

            <ul class="list-disc ml-6">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 p-8">

            <h2 class="text-3xl font-bold text-white">
                Form Data Santri
            </h2>

            <p class="text-blue-100 mt-2">
                Field bertanda (*) wajib diisi.
            </p>

        </div>

        <div class="p-8">

            <form action="{{ route('santri.store') }}" method="POST">

                @csrf

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-semibold mb-2">
                            NIS *
                        </label>

                        <input
                            type="text"
                            name="nis"
                            value="{{ old('nis') }}"
                            placeholder="Masukkan NIS"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500">

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">
                            Nama Santri *
                        </label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan Nama Santri"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500">

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">
                            Kelas
                        </label>

                        <input
                            type="text"
                            name="kelas"
                            value="{{ old('kelas') }}"
                            placeholder="Opsional (contoh: XII TKJ)"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500">

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            placeholder="Opsional"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500">{{ old('alamat') }}</textarea>

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">
                            Jenis Dokumen
                        </label>

                        <select
                            disabled
                            class="w-full border rounded-xl p-3 bg-slate-100">

                            <option>Kartu Santri</option>
                            <option>KTP</option>
                            <option>Kartu Pelajar</option>
                            <option>Ijazah</option>
                            <option>Rapor</option>
                            <option>Surat Keterangan</option>
                            <option>Lainnya</option>

                        </select>

                        <p class="text-xs text-slate-400 mt-2">
                            Akan aktif ketika fitur OCR otomatis selesai dikembangkan.
                        </p>

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">
                            Sumber Data
                        </label>

                        <input
                            type="text"
                            disabled
                            value="Input Manual"
                            class="w-full border rounded-xl p-3 bg-slate-100">

                        <p class="text-xs text-slate-400 mt-2">
                            Jika berasal dari OCR, sistem akan menampilkan "Hasil OCR".
                        </p>

                    </div>

                </div>

                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-2xl p-5">

                    <h3 class="font-bold text-blue-700 mb-2">
                        Informasi
                    </h3>

                    <ul class="text-blue-700 space-y-1 text-sm">

                        <li>• NIS dan Nama Santri merupakan data wajib.</li>

                        <li>• Kelas dan Alamat dapat dikosongkan apabila tidak tersedia pada dokumen.</li>

                        <li>• Pada versi OCR, data akan terisi otomatis sesuai hasil pembacaan dokumen.</li>

                    </ul>

                </div>

                <div class="flex gap-4 mt-8">

                    <a
                        href="{{ route('santri.index') }}"
                        class="px-8 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-semibold">

                        ← Kembali

                    </a>

                    <button
                        type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-semibold shadow">

                        💾 Simpan Data Santri

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
