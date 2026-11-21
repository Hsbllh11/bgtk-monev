
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Monev PM KKA - <?php echo e($pmKka->nama_guru); ?></title>

    <?php
        $levelConfig = \App\Models\PmKkaPengisian::strukturLevel();
        $pertanyaanTerbukaList = \App\Models\PmKkaPengisian::strukturPertanyaanTerbuka();
        $savedTerbuka = is_array($pmKka->pertanyaan_terbuka) ? $pmKka->pertanyaan_terbuka : [];

        $jawabanPerLevel = [
            1 => is_array($pmKka->level_1_jawaban)
                ? $pmKka->level_1_jawaban
                : (json_decode($pmKka->level_1_jawaban ?? '[]', true) ?: []),
            2 => is_array($pmKka->level_2_jawaban)
                ? $pmKka->level_2_jawaban
                : (json_decode($pmKka->level_2_jawaban ?? '[]', true) ?: []),
            3 => is_array($pmKka->level_3_jawaban)
                ? $pmKka->level_3_jawaban
                : (json_decode($pmKka->level_3_jawaban ?? '[]', true) ?: []),
            4 => is_array($pmKka->level_4_jawaban)
                ? $pmKka->level_4_jawaban
                : (json_decode($pmKka->level_4_jawaban ?? '[]', true) ?: []),
        ];

        $totalIndikator = array_sum(array_map(fn ($lvl) => count($lvl['indikator'] ?? []), $levelConfig));
        $totalSkor = 0;
        $jumlahDinilaiSkor = 0;
        $jumlahTd = 0;

        foreach ($jawabanPerLevel as $kumpulanJawaban) {
            foreach ((array) $kumpulanJawaban as $item) {
                $skor = is_array($item) ? ($item['skor'] ?? null) : $item;

                if (is_string($skor) && strtoupper(trim($skor)) === 'TD') {
                    $jumlahTd++;
                } elseif (is_numeric($skor) && (int) $skor >= 1 && (int) $skor <= 4) {
                    $totalSkor += (int) $skor;
                    $jumlahDinilaiSkor++;
                }
            }
        }

        $jumlahTerisi = $jumlahDinilaiSkor + $jumlahTd;
        $skorMaksimal = $jumlahDinilaiSkor * 4;
        $nilai = $skorMaksimal > 0 ? ($totalSkor / $skorMaksimal) * 100 : 0;

        $predikat = match (true) {
            $jumlahDinilaiSkor === 0 => 'Belum Dinilai',
            $nilai >= 85 => 'Sangat Baik',
            $nilai >= 70 => 'Baik',
            $nilai >= 55 => 'Cukup',
            default => 'Kurang',
        };

        $tanggalMonev = $pmKka->tanggal_monev
            ? \Illuminate\Support\Carbon::parse($pmKka->tanggal_monev)->format('d/m/Y')
            : '-';

        $abjadBagian = [1 => 'C', 2 => 'D', 3 => 'E', 4 => 'F'];
        $bagianTerbuka = $abjadBagian[count($levelConfig) + 1] ?? 'G';
        $bagianCatatan = $abjadBagian[count($levelConfig) + 2] ?? 'H';
    ?>

    <style>
        :root {
            --navy: #17365d;
            --blue: #245a91;
            --blue-light: #eaf2f8;
            --ink: #243447;
            --muted: #64748b;
            --line: #cbd5e1;
            --paper: #ffffff;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; background: #eef2f6; color: var(--ink); }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.45; }

        .print-toolbar {
            position: sticky; top: 0; z-index: 10; display: flex; justify-content: flex-end;
            gap: 10px; padding: 12px 20px; background: #fff; border-bottom: 1px solid var(--line);
        }
        .btn {
            display: inline-block; padding: 9px 15px; border: 0; border-radius: 6px;
            font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer;
        }
        .btn-back { color: #1e40af; background: #eaf0ff; }
        .btn-print { color: #fff; background: var(--blue); }

        .document {
            width: 210mm; min-height: 297mm; margin: 18px auto; padding: 17mm 16mm;
            background: var(--paper); box-shadow: 0 2px 14px rgba(15, 23, 42, .10);
        }
        .document-header {
            padding-bottom: 14px; margin-bottom: 20px; text-align: center;
            border-bottom: 3px double var(--navy);
        }
        .institution { color: var(--navy); font-size: 14pt; font-weight: 700; letter-spacing: .3px; }
        .document-title { margin: 12px 0 3px; color: var(--navy); font-size: 16pt; line-height: 1.3; }
        .document-subtitle { color: var(--muted); font-size: 10pt; }

        .section { margin-top: 18px; page-break-inside: auto; }
        .section-title {
            margin: 0 0 10px; padding: 7px 10px; color: var(--navy);
            background: var(--blue-light); border-left: 4px solid var(--blue);
            font-size: 11pt; font-weight: 700;
        }
        table { width: 100%; border-collapse: collapse; }
        .identity-table td { padding: 6px 7px; border: 1px solid var(--line); vertical-align: top; }
        .identity-table .label { width: 17%; background: #f8fafc; font-weight: 700; }
        .identity-table .value { width: 33%; overflow-wrap: anywhere; }

        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 9px; }
        .summary-card { padding: 12px 8px; text-align: center; border: 1px solid var(--line); border-radius: 6px; }
        .summary-label { color: var(--muted); font-size: 8.5pt; }
        .summary-value { margin-top: 5px; color: var(--navy); font-size: 16pt; font-weight: 700; }
        .summary-predikat { font-size: 13pt; }
        .score-total { margin-top: 8px; color: var(--muted); text-align: right; font-size: 8.5pt; }

        .indicator-table { table-layout: fixed; }
        .indicator-table th, .indicator-table td {
            padding: 6px 7px; border: 1px solid var(--line); vertical-align: top;
        }
        .indicator-table thead th { color: #fff; background: var(--navy); font-size: 8.5pt; text-align: center; }
        .indicator-table .number { width: 7%; text-align: center; }
        .indicator-table .question { width: 45%; }
        .indicator-table .score { width: 9%; text-align: center; font-weight: 700; }
        .indicator-table .rubric { width: 21%; font-size: 8pt; }
        .indicator-table .evidence { width: 18%; font-size: 8pt; }
        .indicator-table tbody tr:nth-child(even):not(.group-row) { background: #fafcff; }
        .group-row td { padding: 7px 9px; color: var(--navy); background: #eaf2f8; font-weight: 700; }
        .rubric-text { color: #475569; }
        .qa-block { margin-bottom: 10px; border: 1px solid var(--line); page-break-inside: avoid; }
        .qa-question { padding: 6px 9px; color: var(--navy); background: #f1f5f9; font-weight: 700; }
        .qa-answer { min-height: 30px; padding: 7px 9px; white-space: pre-wrap; overflow-wrap: anywhere; }
        .qa-sub-item { padding: 6px 9px; border-top: 1px dashed var(--line); }
        .qa-sub-label { font-weight: 700; font-size: 9pt; color: var(--ink); }

        .signature-section { display: flex; justify-content: flex-end; margin-top: 35px; page-break-inside: avoid; }
        .signature-box { width: 230px; text-align: center; }
        .signature-title { font-weight: 700; }
        .signature-space { height: 65px; }
        .signature-name { padding-top: 5px; border-top: 1px solid #334155; font-weight: 700; }

        @page { size: A4 portrait; margin: 12mm; }
        @media print {
            html, body { background: #fff; }
            body { font-size: 9pt; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .document { width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
            .section { page-break-inside: auto; }
            .section-title, .group-row { page-break-after: avoid; }
            thead { display: table-header-group; }
            tr { page-break-inside: avoid; }
            .summary-card, .group-row td, .section-title { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="print-toolbar no-print">
        <a href="<?php echo e(route('pm-kka.show', $pmKka->id)); ?>" class="btn btn-back">Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
    </div>

    <main class="document">
        <header class="document-header">
            <div class="institution">Balai Guru dan Tenaga Kependidikan</div>
            <h1 class="document-title">HASIL MONITORING DAN EVALUASI PM KKA</h1>
            <div class="document-subtitle">Model Kirkpatrick</div>
        </header>

        <section class="section">
            <h2 class="section-title">A. Identitas</h2>
            <table class="identity-table">
                <tbody>
                    <tr>
                        <td class="label">Nama Guru</td><td class="value"><?php echo e($pmKka->nama_guru ?: '-'); ?></td>
                        <td class="label">Nama Sekolah</td><td class="value"><?php echo e($pmKka->nama_sekolah ?: '-'); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Kelas / Fase</td><td class="value"><?php echo e($pmKka->kelas_fase ?: '-'); ?></td>
                        <td class="label">Siklus</td><td class="value"><?php echo e($pmKka->siklus ?: '-'); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Topik / Materi</td><td class="value"><?php echo e($pmKka->topik_materi ?: '-'); ?></td>
                        <td class="label">Petugas Monev</td><td class="value"><?php echo e($pmKka->nama_petugas_monev ?: '-'); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Jabatan Penilai</td><td class="value"><?php echo e($pmKka->jabatan_penilai ?: '-'); ?></td>
                        <td class="label">Tanggal Monev</td><td class="value"><?php echo e($tanggalMonev); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Sumber Data</td><td class="value" colspan="3"><?php echo e($pmKka->sumber_data_bukti ?: '-'); ?></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="section">
            <h2 class="section-title">B. Ringkasan Hasil Evaluasi</h2>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-label">Indikator Dinilai</div>
                    <div class="summary-value"><?php echo e($jumlahTerisi); ?> / <?php echo e($totalIndikator); ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Nilai Akhir (100)</div>
                    <div class="summary-value"><?php echo e(number_format($nilai, 2, ',', '.')); ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Predikat</div>
                    <div class="summary-value summary-predikat"><?php echo e($predikat); ?></div>
                </div>
            </div>
            <div class="score-total">
                Total skor: <?php echo e($totalSkor); ?> dari <?php echo e($skorMaksimal); ?> poin maksimal (<?php echo e($jumlahDinilaiSkor); ?> indikator berskor 1–4, <?php echo e($jumlahTd); ?> indikator TD tidak dihitung dalam nilai).
            </div>
        </section>

        <?php $__currentLoopData = $levelConfig; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $levelKey => $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $hurufBagian = $abjadBagian[$levelKey] ?? (string) $levelKey;
                $kumpulanJawaban = $jawabanPerLevel[$levelKey] ?? [];
                $isTabel = ($level['tipe'] ?? 'tabel') === 'tabel';
            ?>

            <section class="section">
                <h2 class="section-title"><?php echo e($hurufBagian); ?>. <?php echo e($level['label']); ?></h2>
                <table class="indicator-table">
                    <thead>
                        <tr>
                            <th class="number">No</th>
                            <th class="question">Pernyataan / Indikator</th>
                            <th class="score">Skor</th>
                            <?php if(!$isTabel): ?>
                                <th class="rubric">Deskripsi Rubrik Terpilih</th>
                                <th class="evidence">Bukti / Catatan</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $level['indikator']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indikator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $no = $indikator['no'];
                                $jawaban = $kumpulanJawaban[$no] ?? ($kumpulanJawaban[(string) $no] ?? []);
                                $skor = is_array($jawaban) ? ($jawaban['skor'] ?? null) : $jawaban;
                                $bukti = is_array($jawaban) ? trim((string) ($jawaban['bukti'] ?? '')) : '';
                                $isTd = is_string($skor) && strtoupper(trim($skor)) === 'TD';
                                $skorTampil = $isTd ? 'TD' : (is_numeric($skor) ? (int) $skor : ($skor ?: '-'));
                                $rubrikTerpilih = (!$isTd && is_numeric($skor) && isset($indikator['rubrik'][(int) $skor - 1]))
                                    ? $indikator['rubrik'][(int) $skor - 1]
                                    : ($isTd ? 'Tidak ada kesempatan diamati' : '-');
                            ?>

                            <?php if(isset($level['kelompok'][(string) $no])): ?>
                                <tr class="group-row">
                                    <td colspan="<?php echo e($isTabel ? 3 : 5); ?>"><?php echo e($level['kelompok'][(string) $no]); ?></td>
                                </tr>
                            <?php endif; ?>

                            <tr>
                                <td class="number"><?php echo e($no); ?></td>
                                <td class="question"><?php echo e($indikator['indikator']); ?></td>
                                <td class="score"><?php echo e($skorTampil); ?></td>
                                <?php if(!$isTabel): ?>
                                    <td class="rubric"><span class="rubric-text"><?php echo e($rubrikTerpilih); ?></span></td>
                                    <td class="evidence"><?php echo e($bukti !== '' ? $bukti : '-'); ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <section class="section">
            <h2 class="section-title"><?php echo e($bagianTerbuka); ?>. Pertanyaan Terbuka (Responden: Peserta Pelatihan / Guru)</h2>
            <?php $__currentLoopData = $pertanyaanTerbukaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $key = $pt['key']; ?>
                <div class="qa-block">
                    <div class="qa-question"><?php echo e($pt['no']); ?> <?php echo e($pt['pertanyaan']); ?></div>
                    <?php if(!empty($pt['sub'])): ?>
                        <?php $__currentLoopData = $pt['sub']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subKey => $subLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $subVal = data_get($savedTerbuka, "{$key}.{$subKey}"); ?>
                            <div class="qa-sub-item">
                                <div class="qa-sub-label"><?php echo e($subLabel); ?></div>
                                <div class="qa-answer" style="min-height:20px;padding:4px 0 0"><?php echo e(filled($subVal) ? trim((string) $subVal) : '-'); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <?php $val = data_get($savedTerbuka, $key); ?>
                        <div class="qa-answer"><?php echo e(filled($val) ? trim((string) $val) : '-'); ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <section class="section">
            <h2 class="section-title"><?php echo e($bagianCatatan); ?>. Rekapitulasi & Catatan Tambahan</h2>
            <div class="qa-block">
                <div class="qa-question">Kekuatan dalam proses Pelatihan PM KKA yang paling menonjol?</div>
                <div class="qa-answer"><?php echo e($pmKka->catatan_kekuatan ?: '-'); ?></div>
            </div>
            <div class="qa-block">
                <div class="qa-question">Hal apa saja yang perlu ditingkatkan dalam proses Pelatihan PM KKA?</div>
                <div class="qa-answer"><?php echo e($pmKka->catatan_pengembangan ?: '-'); ?></div>
            </div>
            <div class="qa-block">
                <div class="qa-question">Apa Rekomendasi perbaikan untuk pelatihan berikutnya?</div>
                <div class="qa-answer"><?php echo e($pmKka->rekomendasi ?: '-'); ?></div>
            </div>
            <div class="qa-block">
                <div class="qa-question">Catatan / bukti penting lainnya</div>
                <div class="qa-answer"><?php echo e($pmKka->catatan_lainnya ?: '-'); ?></div>
            </div>
        </section>

        <section class="signature-section">
            <div class="signature-box">
                <div class="signature-title">Petugas Monev</div>
                <div class="signature-space"></div>
                <div class="signature-name"><?php echo e($pmKka->nama_petugas_monev ?: '........................................'); ?></div>
            </div>
        </section>
    </main>
</body>
</html><?php /**PATH C:\Users\admin\Herd\bgtk-monev\resources\views/instrumen/pm-kka/cetak.blade.php ENDPATH**/ ?>