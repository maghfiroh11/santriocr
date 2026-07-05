@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-5 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">👨‍🎓 Data Santri</h1>
            <p class="text-slate-500 mt-1">Manajemen Data Santri dan Hasil OCR</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('santri.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold shadow">
                ➕ Tambah Santri
            </a>

            <a href="{{ route('berkas.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold shadow">
                📷 Scan OCR
            </a>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-blue-600 rounded-2xl p-6 shadow-lg text-white">
            <p class="text-blue-100">Total Santri</p>
            <h2 class="text-4xl font-bold mt-2">{{ $santris->count() }}</h2>
        </div>

    </div>

    @if(session('success'))
    <div class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-700 px-5 py-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

        <div class="px-6 py-5 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-700">Daftar Data Santri</h2>
            <span class="text-sm text-slate-500">Total {{ $santris->count() }} Santri</span>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-[1100px] w-full">

                <thead class="bg-slate-800 text-white">

                    <tr>
                        <th class="px-5 py-4 text-left">No</th>
                        <th class="px-5 py-4 text-left">Jenis</th>
                        <th class="px-5 py-4 text-left">NIS</th>
                        <th class="px-5 py-4 text-left">Nama Santri</th>
                        <th class="px-5 py-4 text-left">Dokumen OCR</th>
                        <th class="px-5 py-4 text-left">Tanggal</th>
                        <th class="px-5 py-4 text-center w-72">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($santris as $santri)

                <tr class="border-b hover:bg-slate-50">

                    <td class="px-5 py-4">{{ $loop->iteration }}</td>

                    <td class="px-5 py-4">
                        @if(str_starts_with($santri->nis,'OCR-'))
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">OCR</span>
                        @else
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Manual</span>
                        @endif
                    </td>

                    <td class="px-5 py-4">{{ $santri->nis }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $santri->nama }}</td>

                    <td class="px-5 py-4">
                        @if($santri->berkas->count())
                        <span class="text-blue-600">{{ $santri->berkas->first()->nama_file }}</span>
                        @else
                        <span class="text-slate-400">Tidak Ada</span>
                        @endif
                    </td>

                    <td class="px-5 py-4">{{ $santri->created_at->format('d M Y') }}</td>

                    <td class="px-5 py-4 whitespace-nowrap">

                        <div class="flex items-center justify-center gap-2">

                            @if($santri->berkas->count())
                            <a href="{{ route('berkas.index') }}"
                               class="inline-flex items-center bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-2 rounded-lg text-sm">
                                OCR
                            </a>
                            @endif

                            <a href="{{ route('santri.edit',$santri->id) }}"
                               class="inline-flex items-center bg-yellow-400 hover:bg-yellow-500 text-black px-3 py-2 rounded-lg text-sm">
                                ✏ Edit
                            </a>

                            <form action="{{ route('santri.destroy',$santri->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">
                                    🗑 Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center py-12 text-slate-500">
                        Belum ada data santri.
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
