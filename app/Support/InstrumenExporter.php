<?php

namespace App\Support;

use App\Models\BcksJawaban;
use App\Models\BcksJawabanLama;
use App\Models\BcksPengisian;
use App\Models\BKQuestion;
use App\Models\BKSubmission;
use App\Models\GembiraPengisian;
use App\Models\PkgsdMbiPengisian;
use App\Models\PmKkaPengisian;
use App\Models\StemDiseminasiMonitoring;
use App\Models\StemDiseminasiReaction;
use App\Models\StemFasdaDampak;
use App\Models\StemFasdaEvaluasi;
use App\Models\Tendik;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class InstrumenExporter
{
    public const KATALOG = [
        'bcks'    => 'BCKS',
        'bk'      => 'BK',
        'tendik'  => 'TENDIK',
        'gembira' => 'Matematika GEMBIRA',
        'pkgsd'   => 'PKGSD MBI',
        'stem'    => 'STEM (4 form)',
        'pmkka'   => 'PM KKA',
    ];

    /** @return array<string, array{headers: array, rows: array}> */
    public static function sheets(string $key): array
    {
        return match ($key) {
            'bcks'    => ['BCKS' => self::bcks()],
            'bk'      => ['BK' => self::bk()],
            'tendik'  => ['TENDIK' => self::tendik()],
            'gembira' => ['GEMBIRA' => self::gembira()],
            'pkgsd'   => ['PKGSD MBI' => self::pkgsd()],
            'pmkka'   => ['PM KKA' => self::pmKka()],
            'stem'    => [
                'STEM Dampak'     => self::stemDampak(),
                'STEM Evaluasi'   => self::stemEvaluasi(),
                'STEM Monitoring' => self::stemMonitoring(),
                'STEM Reaction'   => self::stemReaction(),
            ],
        };
    }

    public static function semua(): array
    {
        $hasil = [];
        foreach (array_keys(self::KATALOG) as $key) {
            $hasil += self::sheets($key);
        }

        return $hasil;
    }

    // ------------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------------

    private static function tgl($v): string
    {
        return $v ? Carbon::parse($v)->format('Y-m-d') : '';
    }

    private static function skor($v)
    {
        return is_numeric($v) ? (int) $v : ($v ?? '');
    }

    private static function pad(array $arr, int $n): array
    {
        $arr = array_values($arr);

        return array_map(fn ($i) => self::skor($arr[$i] ?? ''), range(0, $n - 1));
    }

    private static function nomorHeader(string $prefix, int $n): array
    {
        return array_map(fn ($i) => "{$prefix} {$i}", range(1, $n));
    }

    private static function jsonArr($v): array
    {
        return is_array($v) ? $v : (json_decode($v ?? '[]', true) ?: []);
    }

    /**
     * Kolom dinamis untuk jawaban level JSON (skor + bukti bila ada).
     * @return array{0: array, 1: \Closure}
     */
    private static function levelKolom(Collection $data, array $levels): array
    {
        $spec = [];

        foreach ($levels as $lv) {
            $kunci = [];
            $adaBukti = false;

            foreach ($data as $m) {
                foreach ((array) ($m->{"level_{$lv}_jawaban"} ?? []) as $no => $item) {
                    $kunci[$no] = true;
                    if (is_array($item) && (filled($item['bukti'] ?? null) || filled($item['alasan_td'] ?? null))) {
                        $adaBukti = true;
                    }
                }
            }

            $nomor = array_keys($kunci);
            sort($nomor, SORT_NUMERIC);

            foreach ($nomor as $no) {
                $spec[] = [$lv, $no, 'skor'];
                if ($adaBukti) {
                    $spec[] = [$lv, $no, 'bukti'];
                }
            }
        }

        $headers = array_map(
            fn ($s) => "L{$s[0]} No{$s[1]}" . ($s[2] === 'bukti' ? ' Bukti' : ''),
            $spec
        );

        $extract = function ($m) use ($spec) {
            return array_map(function ($s) use ($m) {
                $item = ((array) ($m->{"level_{$s[0]}_jawaban"} ?? []))[$s[1]] ?? null;

                if ($s[2] === 'skor') {
                    return self::skor(is_array($item) ? ($item['skor'] ?? '') : $item);
                }

                return is_array($item)
                    ? trim((string) (($item['bukti'] ?? '') ?: ($item['alasan_td'] ?? '')))
                    : '';
            }, $spec);
        };

        return [$headers, $extract];
    }

    // ------------------------------------------------------------------
    // Instrumen
    // ------------------------------------------------------------------

    private static function bcks(): array
    {
        $data = BcksPengisian::with('sekolah')->orderBy('tanggal_evaluasi')->orderBy('id')->get();
        $baru = BcksJawaban::get()->groupBy('bcks_pengisian_id');
        $lama = BcksJawabanLama::get()->groupBy('bcks_pengisian_id');

        $maks = max(
            array_sum(BcksInstrumen::jumlahPerLevelAngka()),
            (int) BcksJawaban::max('nomor_indikator'),
            (int) BcksJawabanLama::max('nomor_indikator')
        );

        $headers = [
            'ID', 'Tanggal Evaluasi', 'Nama BCKS', 'Unit Kerja', 'Angkatan Pelatihan',
            'Nama Responden', 'Unit Kerja Responden', 'Status Responden', 'Sekolah Terhubung',
            'Petugas Monev', 'Unit Kerja Petugas', 'Total Skor', 'Nilai Akhir', 'Predikat', 'Status',
            'Dampak Implementasi RPTKS', 'Kendala & Strategi Mitigasi', 'Perubahan Pengambilan Keputusan',
            'Dukungan Lingkungan Sekolah', 'Keberlanjutan Program/Inovasi', 'Sumber Jawaban',
            ...self::nomorHeader('Indikator', $maks),
        ];

        $rows = [];
        foreach ($data as $m) {
            $pakaiBaru = ($baru[$m->id] ?? collect())->isNotEmpty();
            $jawaban = $pakaiBaru ? $baru[$m->id] : ($lama[$m->id] ?? collect());
            $peta = $jawaban->pluck('skor', 'nomor_indikator');

            $baris = [
                $m->id, self::tgl($m->tanggal_evaluasi), $m->nama_bcks, $m->unit_kerja, $m->angkatan_pelatihan,
                $m->nama_responden, $m->unit_kerja_responden, $m->status_responden, $m->sekolah?->nama_sekolah,
                $m->nama_petugas_monev, $m->unit_kerja_petugas, $m->total_skor, (float) $m->nilai_akhir,
                $m->predikat, $m->status_pengisian,
                $m->dampak_implementasi_rptks, $m->kendala_strategi_mitigasi, $m->perubahan_pengambilan_keputusan,
                $m->dukungan_lingkungan_sekolah, $m->keberlanjutan_program_inovasi,
                $pakaiBaru ? 'Format baru' : 'Arsip lama',
            ];

            for ($n = 1; $n <= $maks; $n++) {
                $baris[] = self::skor($peta[$n] ?? '');
            }
            $rows[] = $baris;
        }

        return compact('headers', 'rows');
    }

    private static function bk(): array
    {
        $pertanyaan = BKQuestion::orderBy('level')->orderBy('urutan')->get();
        $data = BKSubmission::with(['sekolah', 'answers', 'essayAnswers'])->orderBy('id')->get();

        $headers = [
            'ID', 'Tanggal Pengisian', 'Tanggal Pelaksanaan', 'Petugas Monev', 'Instansi Petugas', 'Lokasi Monev',
            'Nama Responden', 'Jabatan', 'Satuan Pendidikan', 'Sekolah Terhubung', 'Masa Kerja', 'Nama Pelatihan',
            'Jumlah Soal', 'Total Skor', 'Skor Maksimal', 'Persentase', 'Kategori', 'Status',
            ...$pertanyaan->map(fn ($q) => "L{$q->level} {$q->bagian}.{$q->nomor} [#{$q->id}]" . ($q->aktif ? '' : ' (lama)'))->all(),
            'Uraian 1', 'Uraian 2', 'Uraian 3',
        ];

        $rows = [];
        foreach ($data as $m) {
            $peta = $m->answers->mapWithKeys(fn ($a) => [
                $a->bk_question_id => $a->skor ?? ($a->jawaban === null ? '' : ($a->jawaban ? 'Ya' : 'Tidak')),
            ]);
            $uraian = $m->essayAnswers->pluck('jawaban', 'nomor');

            $rows[] = [
                $m->id, self::tgl($m->tanggal_pengisian), self::tgl($m->tanggal_pelaksanaan), $m->nama_petugas_monev,
                $m->instansi_petugas, $m->lokasi_monev, $m->nama_responden, $m->jabatan_responden,
                $m->satuan_pendidikan, $m->sekolah?->nama_sekolah, $m->masa_kerja, $m->nama_pelatihan,
                $m->jumlah_soal, $m->total_skor, $m->skor_maksimal, (float) $m->skor_persentase, $m->kategori, $m->status,
                ...$pertanyaan->map(fn ($q) => self::skor($peta[$q->id] ?? ''))->all(),
                $uraian[1] ?? '', $uraian[2] ?? '', $uraian[3] ?? '',
            ];
        }

        return compact('headers', 'rows');
    }

    private static function tendik(): array
    {
        $data = Tendik::with('sekolah')->orderBy('id')->get();

        $headers = [
            'ID', 'Tanggal Pengisian', 'Petugas Monev', 'Instansi Petugas', 'Lokasi Monev', 'Nama Responden',
            'Jabatan', 'Satuan Pendidikan', 'Sekolah Terhubung', 'Masa Kerja', 'Nama Pelatihan',
            'Skor Level 1', 'Skor Level 2', 'Skor Level 3', 'Skor Level 4', 'Skor Keseluruhan', 'Predikat',
            ...self::nomorHeader('Jawaban', 43),
        ];

        $rows = $data->map(function ($m) {
            $baris = [
                $m->id, self::tgl($m->tanggal_pengisian), $m->nama_petugas_monev, $m->instansi_petugas, $m->lokasi_monev,
                $m->nama_responden, $m->jabatan_responden, $m->satuan_pendidikan, $m->sekolah?->nama_sekolah,
                $m->masa_kerja, $m->nama_pelatihan,
                $m->skor_level_1 !== null ? (float) $m->skor_level_1 : '',
                $m->skor_level_2 !== null ? (float) $m->skor_level_2 : '',
                $m->skor_level_3 !== null ? (float) $m->skor_level_3 : '',
                $m->skor_level_4 !== null ? (float) $m->skor_level_4 : '',
                $m->skor_keseluruhan !== null ? (float) $m->skor_keseluruhan : '',
                $m->predikat,
            ];
            for ($i = 1; $i <= 43; $i++) {
                $baris[] = self::skor($m->{"jawaban_{$i}"});
            }

            return $baris;
        })->all();

        return compact('headers', 'rows');
    }

    private static function levelInstrumen(Collection $data, array $depan, \Closure $barisDepan, array $tengah = [], ?\Closure $barisTengah = null): array
    {
        [$hLevel, $ekstrak] = self::levelKolom($data, [1, 2, 3, 4]);

        $headers = [...$depan, ...$tengah, ...$hLevel];
        $rows = $data->map(fn ($m) => [
            ...$barisDepan($m),
            ...($barisTengah ? $barisTengah($m) : []),
            ...$ekstrak($m),
        ])->all();

        return compact('headers', 'rows');
    }

    private static function gembira(): array
    {
        $data = GembiraPengisian::with('sekolah')->orderBy('tanggal_monev')->orderBy('id')->get();

        return self::levelInstrumen(
            $data,
            ['ID', 'Tanggal Monev', 'Nama Guru', 'Nama Sekolah', 'Sekolah Terhubung', 'Kelas/Fase', 'Topik/Materi',
             'Petugas Monev', 'Jabatan Penilai', 'Sumber Data/Bukti', 'Tanggal Observasi', 'Durasi Pembelajaran',
             'Jumlah Murid Hadir', 'Observasi Ke', 'Status'],
            fn ($m) => [$m->id, self::tgl($m->tanggal_monev), $m->nama_guru, $m->nama_sekolah, $m->sekolah?->nama_sekolah,
                $m->kelas_fase, $m->topik_materi, $m->nama_petugas_monev, $m->jabatan_penilai, $m->sumber_data_bukti,
                self::tgl($m->tanggal_observasi), $m->durasi_pembelajaran, $m->jumlah_murid_hadir, $m->observasi_ke, $m->status]
        );
    }

    private static function pkgsd(): array
    {
        $data = PkgsdMbiPengisian::with('sekolah')->orderBy('tanggal_monev')->orderBy('id')->get();

        return self::levelInstrumen(
            $data,
            ['ID', 'Tanggal Monev', 'Nama Guru', 'Nama Sekolah', 'Sekolah Terhubung', 'Kelas/Fase', 'Topik/Materi',
             'Petugas Monev', 'Jabatan Penilai', 'Sumber Data/Bukti', 'Status'],
            fn ($m) => [$m->id, self::tgl($m->tanggal_monev), $m->nama_guru, $m->nama_sekolah, $m->sekolah?->nama_sekolah,
                $m->kelas_fase, $m->topik_materi, $m->nama_petugas_monev, $m->jabatan_penilai, $m->sumber_data_bukti, $m->status]
        );
    }

    private static function pmKka(): array
    {
        $data = PmKkaPengisian::with('sekolah')->orderBy('tanggal_monev')->orderBy('id')->get();
        $terbuka = PmKkaPengisian::strukturPertanyaanTerbuka();

        $hTerbuka = [];
        foreach ($terbuka as $t) {
            if (!empty($t['sub'])) {
                foreach (array_keys($t['sub']) as $sub) {
                    $hTerbuka[] = "Terbuka {$t['key']}{$sub}";
                }
            } else {
                $hTerbuka[] = "Terbuka {$t['key']}";
            }
        }

        $isiTerbuka = function ($m) use ($terbuka) {
            $out = [];
            $saved = is_array($m->pertanyaan_terbuka) ? $m->pertanyaan_terbuka : [];
            foreach ($terbuka as $t) {
                if (!empty($t['sub'])) {
                    foreach (array_keys($t['sub']) as $sub) {
                        $out[] = (string) data_get($saved, "{$t['key']}.{$sub}", '');
                    }
                } else {
                    $out[] = (string) data_get($saved, $t['key'], '');
                }
            }

            return $out;
        };

        $hasil = self::levelInstrumen(
            $data,
            ['ID', 'Tanggal Monev', 'Nama Guru', 'Nama Sekolah', 'Sekolah Terhubung', 'Kelas/Fase', 'Siklus',
             'Topik/Materi', 'Petugas Monev', 'Jabatan Penilai', 'Sumber Data/Bukti'],
            fn ($m) => [$m->id, self::tgl($m->tanggal_monev), $m->nama_guru, $m->nama_sekolah, $m->sekolah?->nama_sekolah,
                $m->kelas_fase, $m->siklus, $m->topik_materi, $m->nama_petugas_monev, $m->jabatan_penilai, $m->sumber_data_bukti]
        );

        // Tambahkan pertanyaan terbuka & catatan di bagian akhir.
        $hasil['headers'] = [...$hasil['headers'], ...$hTerbuka, 'Kekuatan', 'Perlu Ditingkatkan', 'Rekomendasi', 'Catatan Lainnya'];
        foreach ($hasil['rows'] as $i => $baris) {
            $m = $data[$i];
            $hasil['rows'][$i] = [...$baris, ...$isiTerbuka($m),
                $m->catatan_kekuatan, $m->catatan_pengembangan, $m->rekomendasi, $m->catatan_lainnya];
        }

        return $hasil;
    }

    // ------------------------------------------------------------------
    // STEM
    // ------------------------------------------------------------------

    private static function stemDampak(): array
    {
        $f = ['konteks_masalah', 'skenario_lkpd', 'integrasi_disiplin', 'instrumen_asesmen', 'prinsip_5m',
              'aksi_eksperimen', 'dinamika_kolaborasi', 'resiliensi', 'fungsionalitas'];

        $data = StemFasdaDampak::with('sekolah')->orderBy('tanggal_observasi')->orderBy('id')->get();

        $headers = ['ID', 'Tanggal Observasi', 'Nama Sekolah', 'Sekolah Terhubung', 'Nama Pendidik', 'Mata Pelajaran', 'Petugas Monev'];
        foreach ($f as $x) {
            $headers[] = "Skor {$x}";
            $headers[] = "Bukti {$x}";
        }
        foreach (range(1, 4) as $i) { $headers[] = "Wawancara Murid {$i}"; }
        foreach (range(1, 4) as $i) { $headers[] = "Wawancara Pendidik {$i}"; }

        $rows = $data->map(function ($m) use ($f) {
            $b = [$m->id, self::tgl($m->tanggal_observasi), $m->nama_sekolah, $m->sekolah?->nama_sekolah,
                  $m->nama_pendidik, $m->mata_pelajaran, $m->nama_petugas_monev];
            foreach ($f as $x) {
                $b[] = self::skor($m->{"skor_{$x}"});
                $b[] = $m->{"bukti_{$x}"};
            }
            foreach (range(1, 4) as $i) { $b[] = $m->{"wawancara_murid_{$i}"}; }
            foreach (range(1, 4) as $i) { $b[] = $m->{"wawancara_pendidik_{$i}"}; }

            return $b;
        })->all();

        return compact('headers', 'rows');
    }

    private static function stemEvaluasi(): array
    {
        $pk = ['pendidik_perencanaan', 'pendidik_pelaksanaan', 'pendidik_evaluasi_refleksi',
               'pendidik_dampak_kualitas', 'pendidik_pengembangan_profesional'];
        $mk = ['murid_iklim_kelas', 'murid_lingkungan_suportif', 'murid_kebebasan_eksplorasi',
               'murid_penghargaan_kolaboratif', 'murid_keingintahuan', 'murid_kepuasan',
               'murid_prinsip_mendalam', 'murid_perkembangan', 'murid_hasil_belajar'];

        $data = StemFasdaEvaluasi::with('sekolah')->orderBy('tanggal_pengisian')->orderBy('id')->get();

        $headers = ['ID', 'Tanggal Pengisian', 'Nama Responden', 'Peran', 'Asal Sekolah', 'Sekolah Terhubung',
                    'Kabupaten/Kota', 'Provinsi',
                    ...self::nomorHeader('Pendidik Skor', 22),
                    ...self::nomorHeader('Pendidik Bukti', 22),
                    ...self::nomorHeader('Murid Skor', 36)];

        $rata = fn ($m, $kolom) => collect($kolom)->flatMap(fn ($c) => (array) ($m->$c ?? []))->values()->all();

        $rows = $data->map(fn ($m) => [
            $m->id, self::tgl($m->tanggal_pengisian), $m->nama_responden, $m->peran_responden, $m->asal_sekolah,
            $m->sekolah?->nama_sekolah, $m->kabupaten_kota, $m->provinsi,
            ...self::pad($rata($m, $pk), 22),
            ...array_map(fn ($v) => (string) ($v ?? ''), array_pad(array_slice(array_values((array) $m->pendidik_catatan), 0, 22), 22, '')),
            ...self::pad($rata($m, $mk), 36),
        ])->all();

        return compact('headers', 'rows');
    }

    private static function stemMonitoring(): array
    {
        $aspek = ['persiapan_pelaksanaan', 'elaborasi_konsep', 'refleksi_evaluasi', 'ruang_karya', 'keterlaksanaan',
                  'kelengkapan_bukti', 'desain_aktivitas', 'implementasi_stem', 'tindak_lanjut', 'dampak_awal'];

        $data = StemDiseminasiMonitoring::with('sekolah')->orderBy('tanggal_supervisi')->orderBy('id')->get();

        $headers = ['ID', 'Tanggal Supervisi', 'Satuan Pendidikan', 'Sekolah Terhubung', 'Kab/Kota', 'Supervisor',
                    'Jabatan/Instansi', 'Fasilitator Daerah', 'Tahapan Disupervisi',
                    ...self::nomorHeader('Skor', 35),
                    ...self::nomorHeader('Bukti', 35),
                    ...self::nomorHeader('Wawancara Guru', 8)];

        $rows = $data->map(function ($m) use ($aspek) {
            $skor = collect($aspek)->flatMap(fn ($a) => (array) ($m->{"aspek_{$a}"} ?? []))->values()->all();
            $bukti = collect($aspek)->flatMap(fn ($a) => self::jsonArr($m->{"bukti_{$a}"}))->values()->all();

            return [
                $m->id, self::tgl($m->tanggal_supervisi), $m->nama_satuan_pendidikan, $m->sekolah?->nama_sekolah,
                $m->kab_kota, $m->nama_supervisor, $m->jabatan_instansi, $m->nama_fasilitator_daerah,
                is_array($m->tahapan_dsupervisi) ? implode(', ', $m->tahapan_dsupervisi) : '',
                ...self::pad($skor, 35),
                ...array_map(fn ($v) => (string) ($v ?? ''), array_pad(array_slice(array_values($bukti), 0, 35), 35, '')),
                ...array_map(fn ($i) => (string) ($m->{"wawancara_guru_{$i}"} ?? ''), range(1, 8)),
            ];
        })->all();

        return compact('headers', 'rows');
    }

    private static function stemReaction(): array
    {
        $kolom = ['evaluasi_program', 'sarana_prasarana', 'fasilitator', 'akses_lms', 'bahan_kegiatan', 'jangka_waktu', 'layanan_menu'];

        $data = StemDiseminasiReaction::with('sekolah')->orderBy('tanggal_pengisian')->orderBy('id')->get();

        $headers = ['ID', 'Tanggal Pengisian', 'Nama Responden', 'Asal Sekolah', 'Sekolah Terhubung', 'Petugas Monev',
                    ...self::nomorHeader('Skor', 29)];

        $rows = $data->map(fn ($m) => [
            $m->id, self::tgl($m->tanggal_pengisian), $m->nama_responden, $m->asal_sekolah, $m->sekolah?->nama_sekolah,
            $m->nama_petugas_monev ?? '',
            ...self::pad(collect($kolom)->flatMap(fn ($c) => (array) ($m->$c ?? []))->values()->all(), 29),
        ])->all();

        return compact('headers', 'rows');
    }
}