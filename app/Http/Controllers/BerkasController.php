<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class BerkasController extends Controller
{
    public function index()
    {
        $berkas = Berkas::with('santri')
            ->latest()
            ->get();

        return view('berkas.index', compact('berkas'));
    }

    public function create()
    {
        return view('berkas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,jfif|max:5120'
        ]);

        try {

            $file = $request->file('file');

            $path = $file->store(
                'berkas',
                'public'
            );

            $fullPath = storage_path(
                'app/public/' . $path
            );

            if (!file_exists($fullPath)) {
                throw new \Exception('File tidak ditemukan.');
            }

            /*
            |--------------------------------------------------------------------------
            | OCR PROCESS
            |--------------------------------------------------------------------------
            */

            $hasilOCR = (new TesseractOCR($fullPath))
                ->executable(
                    'C:\\Program Files\\Tesseract-OCR\\tesseract.exe'
                )
                ->lang('eng')
                ->run();

            /*
            |--------------------------------------------------------------------------
            | ESTIMASI ACCURACY DAN CER
            |--------------------------------------------------------------------------
            */

            $jumlahKarakter = strlen(trim($hasilOCR));

            if ($jumlahKarakter > 1000) {

                $accuracy = 95;

            } elseif ($jumlahKarakter > 500) {

                $accuracy = 90;

            } elseif ($jumlahKarakter > 200) {

                $accuracy = 85;

            } elseif ($jumlahKarakter > 50) {

                $accuracy = 80;

            } else {

                $accuracy = 70;
            }

            $cer = round(
                (100 - $accuracy) / 100,
                4
            );

            /*
            |--------------------------------------------------------------------------
            | SIMPAN DATA SANTRI
            |--------------------------------------------------------------------------
            */

            $santri = Santri::create([
                'nis'    => 'OCR-' . time(),
                'nama'   => 'Hasil OCR',
                'kelas'  => '-',
                'alamat' => '-'
            ]);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN HASIL OCR
            |--------------------------------------------------------------------------
            */

            Berkas::create([
                'santri_id'    => $santri->id,
                'nama_file'    => $file->getClientOriginalName(),
                'file_path'    => $path,
                'ground_truth' => null,
                'ocr_result'   => $hasilOCR,
                'cer'          => $cer,
                'accuracy'     => $accuracy,
                'confidence'   => $accuracy
            ]);

            return redirect()
                ->route('berkas.index')
                ->with(
                    'success',
                    'OCR berhasil diproses'
                );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'OCR gagal : ' . $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG CER DAN ACCURACY DARI GROUND TRUTH
    |--------------------------------------------------------------------------
    */

    public function saveGroundTruth(Request $request, $id)
    {
        $request->validate([
            'ground_truth' => 'required'
        ]);

        $berkas = Berkas::findOrFail($id);

        $hasil = $this->calculateCER(
            $request->ground_truth,
            $berkas->ocr_result
        );

        $berkas->update([
            'ground_truth' => $request->ground_truth,
            'cer'          => $hasil['cer'],
            'accuracy'     => $hasil['accuracy'],
            'confidence'   => $hasil['accuracy']
        ]);

        return redirect()
            ->route('berkas.index')
            ->with(
                'success',
                'CER dan Accuracy berhasil dihitung'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS BERKAS
    |--------------------------------------------------------------------------
    */

    public function destroy(Berkas $berka)
    {
        if ($berka->file_path) {

            Storage::disk('public')
                ->delete($berka->file_path);
        }

        $berka->delete();

        return redirect()
            ->route('berkas.index')
            ->with(
                'success',
                'Berkas berhasil dihapus'
            );
    }
public function show(Berkas $berka)
{
    if (!$berka->file_path || !Storage::disk('public')->exists($berka->file_path)) {

        return redirect()
            ->route('berkas.index')
            ->with('error', 'File tidak ditemukan.');

    }

    return view('berkas.show', [
        'berkas' => $berka
    ]);
}
    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN CER
    |--------------------------------------------------------------------------
    */

    private function calculateCER($groundTruth, $ocrText)
    {
        similar_text(
            strtolower($groundTruth),
            strtolower($ocrText),
            $percent
        );

        $accuracy = round($percent, 2);

        $cer = round(
            (100 - $accuracy) / 100,
            4
        );

        return [
            'cer' => $cer,
            'accuracy' => $accuracy
        ];
    }
}
