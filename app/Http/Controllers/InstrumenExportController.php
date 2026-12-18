<?php

namespace App\Http\Controllers;

use App\Support\InstrumenExporter;
use App\Support\TableFile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InstrumenExportController extends Controller
{
    public function download(Request $request)
    {
        $data = $request->validate([
            'jenis'  => ['required', Rule::in(array_merge(['semua'], array_keys(InstrumenExporter::KATALOG)))],
            'format' => ['required', Rule::in(['xlsx', 'csv'])],
        ]);

        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $semua = $data['jenis'] === 'semua';
        $sheets = $semua
            ? InstrumenExporter::semua()
            : InstrumenExporter::sheets($data['jenis']);

        $label = $semua ? 'semua-instrumen' : Str::slug(InstrumenExporter::KATALOG[$data['jenis']]);
        $nama = $label . '-' . now('Asia/Makassar')->format('Ymd-His');

        if ($data['format'] === 'xlsx') {
            if ($semua) {
                $sheets = ['Ringkasan' => [
                    'headers' => ['Sheet', 'Jumlah Data', 'Diekspor Pada'],
                    'rows' => collect($sheets)->map(fn ($s, $n) => [
                        $n, count($s['rows']), now('Asia/Makassar')->format('Y-m-d H:i'),
                    ])->values()->all(),
                ]] + $sheets;
            }

            return $this->kirim(
                TableFile::xlsx($sheets),
                "{$nama}.xlsx",
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            );
        }

        // CSV: 1 tabel => 1 file CSV; lebih dari 1 tabel => ZIP berisi CSV per sheet.
        if (count($sheets) === 1) {
            $sheet = reset($sheets);

            return $this->kirim(
                TableFile::csv($sheet['headers'], $sheet['rows']),
                "{$nama}.csv",
                'text/csv; charset=UTF-8'
            );
        }

        $files = [];
        foreach ($sheets as $judul => $sheet) {
            $files[Str::slug($judul) . '.csv'] = TableFile::csv($sheet['headers'], $sheet['rows']);
        }

        return $this->kirim(TableFile::zip($files), "{$nama}.zip", 'application/zip');
    }

    private function kirim(string $isi, string $namaFile, string $tipe)
    {
        return response()->streamDownload(function () use ($isi) {
            echo $isi;
        }, $namaFile, ['Content-Type' => $tipe]);
    }
}