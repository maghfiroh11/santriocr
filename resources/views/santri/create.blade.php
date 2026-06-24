@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-slate-800 flex items-center gap-3">
            👨‍🎓 Tambah Data Santri
        </h1>

        <p class="text-slate-500 mt-2">
            Masukkan data santri baru ke dalam sistem OCR Santri.
        </p>

    </div>

    @if ($errors->any())

        <div class="bg-red-500 text-white p-4 rounded-2xl mb-6">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="bg-white rounded-3xl shadow-lg p-8">

        <form action="{{ route('santri.store') }}" method="POST">

            @csrf

            <div class="grid md:grid-cols-2 gap-6">

                <div>

                    <label class="block mb-2 font-semibold text-slate-700">
                        NIS
                    </label>

                    <input
                        type="text"
                        name="nis"
                        value="{{ old('nis') }}"
                        placeholder="Masukkan NIS"
                        class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                </div>

                <div>

                    <label class="block mb-2 font-semibold text-slate-700">
                        Nama Santri
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan Nama Santri"
                        class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                </div>

                <div>

                    <label class="block mb-2 font-semibold text-slate-700">
                        Kelas
                    </label>

                    <input
                        type="text"
                        name="kelas"
                        value="{{ old('kelas') }}"
                        placeholder="Contoh: XII RPL"
                        class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                </div>

                <div>

                    <label class="block mb-2 font-semibold text-slate-700">
                        Alamat
                    </label>

                    <input
                        type="text"
                        name="alamat"
                        value="{{ old('alamat') }}"
                        placeholder="Masukkan Alamat"
                        class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                </div>

            </div>

            <div class="mt-8 flex gap-4">

                <a href="{{ route('santri.index') }}"
                   class="px-6 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-xl font-semibold transition">

                    ← Kembali

                </a>

                <button
                    type="submit"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition">

                    💾 Simpan Data

                </button>

            </div>

        </form>

    </div>

</div>

@endsection