


<?php $__env->startSection('title', 'Hasil Pengisian PM KKA'); ?>
<?php $__env->startSection('page-title', 'Hasil Pengisian PM KKA'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $levelConfig = \App\Models\PmKkaPengisian::strukturLevel();
        $levelAktif = array_keys($levelConfig);
        $pertanyaanTerbukaList = \App\Models\PmKkaPengisian::strukturPertanyaanTerbuka();
        $savedTerbuka = is_array($pmKka->pertanyaan_terbuka) ? $pmKka->pertanyaan_terbuka : [];

        $jawabanLevel = [
            1 => is_array($pmKka->level_1_jawaban) ? $pmKka->level_1_jawaban : [],
            2 => is_array($pmKka->level_2_jawaban) ? $pmKka->level_2_jawaban : [],
            3 => is_array($pmKka->level_3_jawaban) ? $pmKka->level_3_jawaban : [],
            4 => is_array($pmKka->level_4_jawaban) ? $pmKka->level_4_jawaban : [],
        ];

        $kategoriDari = function ($rata) {
            return match (true) {
                $rata === null => 'Belum ada skor',
                $rata >= 3.50 => 'Sangat Baik',
                $rata >= 2.75 => 'Baik',
                $rata >= 2.00 => 'Cukup',
                default => 'Perlu pendampingan intensif',
            };
        };

        $kategoriStyle = function ($kategori) {
            return match ($kategori) {
                'Sangat Baik' => 'background:#d1fae5;color:#047857',
                'Baik' => 'background:#dbeafe;color:#1d4ed8',
                'Cukup' => 'background:#fef3c7;color:#b45309',
                'Belum ada skor' => 'background:#f1f5f9;color:#475569',
                default => 'background:#ffe4e6;color:#be123c',
            };
        };

        $samakanTeksIndikator = function (string $teks): string {
            $teks = strtr($teks, [
                '[' => '(',
                ']' => ')',
                'bahasa inggris' => 'bahasa Inggris',
            ]);

            return ucfirst($teks);
        };

        $rekap = [];
        $totalSemua = 0;
        $terisiSkorSemua = 0;
        $terisiTdSemua = 0;
        $jumlahIndikatorBerlaku = 0;

        foreach ($levelAktif as $level) {
            $total = 0;
            $terisiSkor = 0;
            $terisiTd = 0;

            foreach ((array) $jawabanLevel[$level] as $item) {
                $skor = is_array($item) ? ($item['skor'] ?? null) : $item;

                if (is_string($skor) && strtoupper(trim($skor)) === 'TD') {
                    $terisiTd++;
                } elseif (is_numeric($skor) && (int) $skor >= 1 && (int) $skor <= 4) {
                    $total += (int) $skor;
                    $terisiSkor++;
                }
            }

            $rata = $terisiSkor > 0 ? $total / $terisiSkor : null;

            $rekap[$level] = [
                'total' => $total,
                'terisi_skor' => $terisiSkor,
                'terisi_td' => $terisiTd,
                'terisi_total' => $terisiSkor + $terisiTd,
                'rata' => $rata,
                'persen' => $rata !== null ? ($rata / 4) * 100 : 0,
                'kategori' => $kategoriDari($rata),
            ];

            $totalSemua += $total;
            $terisiSkorSemua += $terisiSkor;
            $terisiTdSemua += $terisiTd;
            $jumlahIndikatorBerlaku += count($levelConfig[$level]['indikator'] ?? []);
        }

        $terisiSemua = $terisiSkorSemua + $terisiTdSemua;
        $rataSemua = $terisiSkorSemua > 0 ? $totalSemua / $terisiSkorSemua : null;
        $kategoriSemua = $kategoriDari($rataSemua);

        $rekapTambahan = [
            [
                'judul' => 'Kekuatan dalam proses Pelatihan PM KKA yang paling menonjol',
                'isi' => $pmKka->catatan_kekuatan,
                'warna' => 'background:#ecfdf5;border-color:#a7f3d0',
            ],
            [
                'judul' => 'Hal yang perlu ditingkatkan dalam proses Pelatihan PM KKA',
                'isi' => $pmKka->catatan_pengembangan,
                'warna' => 'background:#fffbeb;border-color:#fde68a',
            ],
            [
                'judul' => 'Rekomendasi perbaikan untuk pelatihan berikutnya',
                'isi' => $pmKka->rekomendasi,
                'warna' => 'background:#eff4ff;border-color:#bfd4fb',
            ],
            [
                'judul' => 'Catatan/bukti penting lainnya',
                'isi' => $pmKka->catatan_lainnya,
                'warna' => 'background:#f8fafc;border-color:#e2e8f0',
            ],
        ];
    ?>

    <style>
        :root {
            --p-50: #eff4ff; --p-100: #dbe7fe; --p-200: #bfd4fb;
            --p-500: #3b82f6; --p-600: #2563eb; --p-700: #1d4ed8; --p-800: #1e40af;
            --accent: #f5b82e; --ink: #0f1b3d; --muted: #64748b; --line: #e6ebf5;
        }

        .d-wrap { display: flex; flex-direction: column; gap: 22px; }
        .d-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; overflow: hidden; }
        .d-card-h { font-size: 16px; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
        .d-card-s { margin-top: 2px; font-size: 12.5px; color: var(--muted); }
        .d-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 20px 20px 14px; }
        .d-pill { display: inline-flex; align-items: center; padding: 5px 10px; border-radius: 9px; background: var(--p-50); color: var(--p-700); font-size: 11.5px; font-weight: 600; white-space: nowrap; }

        .d-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        @media (max-width: 1023px) { .d-title-row { flex-direction: column; } }
        .d-h1 { font-size: 28px; font-weight: 400; letter-spacing: -.02em; color: var(--ink); line-height: 1.2; }
        .d-h1 b { font-weight: 700; }
        .d-crumb { margin-top: 4px; font-size: 12.5px; color: var(--muted); }
        .d-crumb a { color: inherit; transition: color .2s; text-decoration: none; }
        .d-crumb a:hover { color: var(--p-600); }
        .d-desc { margin-top: 10px; max-width: 640px; font-size: 13px; line-height: 1.7; color: #475569; }

        .d-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .d-pbtn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            flex-shrink: 0; height: 46px; padding: 0 18px; border-radius: 14px;
            background: var(--b-bg); border: 1px solid var(--b-line); color: var(--b-ink);
            font-family: inherit; font-size: 13.5px; font-weight: 700; cursor: pointer;
            white-space: nowrap; text-decoration: none; transition: transform .25s ease, box-shadow .25s ease, filter .25s ease;
        }
        .d-pbtn:hover { transform: translateY(-1px); filter: brightness(.97); box-shadow: 0 12px 22px -14px var(--b-glow); }
        .d-pbtn svg { flex-shrink: 0; transition: transform .3s ease; }
        .d-pbtn.back:hover svg { transform: translateX(-3px); }
        .b-blue { --b-bg: linear-gradient(160deg, #eaf0ff 0%, #d3e1ff 100%); --b-line: #c6d8fb; --b-ink: #1d4ed8; --b-glow: rgba(37, 99, 235, .7); }
        .b-mint { --b-bg: linear-gradient(160deg, #e9faf2 0%, #cdf0e0 100%); --b-line: #bfe8d4; --b-ink: #047857; --b-glow: rgba(5, 150, 105, .7); }
        .b-violet { --b-bg: linear-gradient(160deg, #f2edff 0%, #e0d6ff 100%); --b-line: #d6caf9; --b-ink: #6d28d9; --b-glow: rgba(124, 58, 237, .7); }
        .b-amber { --b-bg: linear-gradient(160deg, #fff7de 0%, #fde8ac 100%); --b-line: #f6dd9b; --b-ink: #b45309; --b-glow: rgba(217, 154, 11, .7); }

        .d-tiles { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        @media (max-width: 767px) { .d-tiles { grid-template-columns: 1fr; } }
        .d-tile { position: relative; text-align: center; padding: 22px 16px 18px; overflow: hidden; background: var(--t-bg, var(--p-50)); border: 1px solid var(--t-line, #dfe8fb); border-radius: 18px; transition: transform .3s cubic-bezier(.22, 1, .36, 1), box-shadow .3s cubic-bezier(.22, 1, .36, 1); }
        .d-tile:hover { transform: translateY(-3px); box-shadow: 0 18px 30px -20px var(--t-glow, rgba(37, 99, 235, .6)); }
        .d-tile-dot { position: absolute; right: 14px; top: 14px; width: 7px; height: 7px; border-radius: 9999px; background: var(--p-600); z-index: 1; box-shadow: 0 0 0 3px rgba(255, 255, 255, .65); }
        .d-tile-ico { display: flex; align-items: center; justify-content: center; width: 58px; height: 58px; margin: 0 auto 10px; background: #fff; border-radius: 18px; box-shadow: 0 8px 18px -10px var(--t-glow, rgba(37, 99, 235, .55)); }
        .d-tile-label { font-size: 13.5px; font-weight: 600; color: var(--ink); }
        .d-tile-val { margin-top: 4px; font-size: 26px; font-weight: 800; letter-spacing: -.02em; color: var(--ink); }
        .d-tile-val small { font-size: 15px; font-weight: 600; color: #7f8cab; }
        .d-tile-note { margin-top: 6px; font-size: 11.5px; color: #55637f; }
        .t-blue { --t-bg: linear-gradient(160deg, #eaf0ff 0%, #d3e1ff 100%); --t-line: #c6d8fb; --t-glow: rgba(37, 99, 235, .55); }
        .t-mint { --t-bg: linear-gradient(160deg, #e9faf2 0%, #cdf0e0 100%); --t-line: #bfe8d4; --t-glow: rgba(5, 150, 105, .5); }
        .t-amber { --t-bg: linear-gradient(160deg, #fff7de 0%, #fde8ac 100%); --t-line: #f6dd9b; --t-glow: rgba(217, 154, 11, .5); }
        .d-tile::before, .d-tile::after { content: ''; position: absolute; z-index: 0; border-radius: 9999px; pointer-events: none; }
        .d-tile::before { right: -30px; bottom: -42px; width: 124px; height: 124px; background: rgba(255, 255, 255, .38); }
        .d-tile::after { left: -26px; bottom: -46px; width: 92px; height: 92px; background: rgba(255, 255, 255, .24); }
        .d-tile > p, .d-tile > div, .d-tile > .d-tile-ico { position: relative; z-index: 1; }

        .d-alert { display: flex; align-items: flex-start; gap: 12px; padding: 14px 18px; border-radius: 16px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 13px; font-weight: 600; line-height: 1.7; }

        .d-info { display: grid; gap: 18px 32px; padding: 6px 20px 22px; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 768px) { .d-info.c2, .d-info.c3 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .d-info.c3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .d-info-label { font-size: 12px; font-weight: 600; color: var(--muted); }
        .d-info-val { margin-top: 4px; font-size: 13.5px; font-weight: 600; color: var(--ink); line-height: 1.5; }

        .d-badge { display: inline-flex; align-items: center; padding: 5px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 700; text-align: center; white-space: nowrap; }
        .d-badge.lg { padding: 7px 16px; border-radius: 10px; font-size: 14px; white-space: normal; }

        .d-levels { display: grid; gap: 16px; padding: 6px 20px 22px; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 768px) { .d-levels { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .d-level { display: flex; flex-direction: column; padding: 16px; border: 1px solid var(--line); border-radius: 16px; background: #f9fbff; transition: transform .25s ease, box-shadow .25s ease; }
        .d-level:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -18px rgba(37, 99, 235, .5); }
        .d-level-desc { flex: 1; margin-top: 8px; min-height: 38px; font-size: 12px; line-height: 1.6; color: var(--muted); }
        .d-level-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; margin-top: 14px; }
        .d-level-score { font-size: 24px; font-weight: 800; letter-spacing: -.02em; color: var(--ink); }
        .d-level-score small { font-size: 12px; font-weight: 600; color: #7f8cab; }
        .d-level-pct { font-size: 12px; font-weight: 600; color: #475569; }
        .d-bar { height: 8px; margin-top: 10px; overflow: hidden; border-radius: 9999px; background: #e6ebf5; }
        .d-bar > span { display: block; height: 100%; border-radius: 9999px; }
        .d-level-foot { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 12px; font-size: 11.5px; color: var(--muted); }

        .d-table { width: 100%; border-collapse: collapse; }
        .d-table th { padding: 12px 16px; font-size: 12px; font-weight: 600; color: var(--muted); text-align: left; white-space: nowrap; border-bottom: 1px solid var(--line); }
        .d-table th.center { text-align: center; }
        .d-table td { padding: 14px 16px; border-bottom: 1px solid var(--line); vertical-align: top; }
        .d-table tbody tr.d-data { transition: background .2s; }
        .d-table tbody tr.d-data:hover { background: #f7f9ff; }
        .d-table tbody tr:last-child td { border-bottom: 0; }
        .d-table .txt { font-size: 12.5px; font-weight: 600; color: #475569; white-space: nowrap; }
        .d-table .q { font-size: 13px; line-height: 1.7; color: #334155; }
        .d-table .rubrik { margin-top: 6px; font-size: 12px; line-height: 1.6; color: var(--muted); }
        .d-table .rubrik b { font-weight: 700; color: #475569; }
        .d-table .bukti-box { margin-top: 8px; padding: 8px 12px; border-left: 3px solid var(--p-500); border-radius: 8px; background: #f8fafc; font-size: 12px; line-height: 1.55; color: #334155; }
        .d-table .bukti-warn { margin-top: 6px; font-size: 11.5px; font-weight: 600; color: #b45309; }
        .d-table .faint { font-size: 12px; color: #94a3b8; }
        .d-table td.d-group-cell { padding: 11px 16px; }
        .d-group-t { font-size: 12.5px; font-weight: 700; color: var(--ink); }

        .d-score { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; border-radius: 11px; background: var(--p-600); color: #fff; font-size: 13px; font-weight: 700; }
        .d-score.td { background: #e2e8f0; color: #334155; }

        .d-rekap { display: grid; gap: 14px; padding: 6px 20px 22px; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 768px) { .d-rekap { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .d-rekap-item { padding: 16px; border: 1px solid; border-radius: 14px; break-inside: avoid; }
        .d-rekap-q { font-size: 12.5px; font-weight: 700; line-height: 1.6; color: var(--ink); }
        .d-rekap-a { margin-top: 8px; font-size: 13px; line-height: 1.7; color: #334155; white-space: pre-line; overflow-wrap: anywhere; }
        .d-rekap-a.empty { color: #94a3b8; font-style: italic; }
        .d-sub-grid { display: grid; gap: 10px; margin-top: 10px; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 768px) { .d-sub-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .d-sub-box { padding: 10px 12px; border-radius: 10px; background: rgba(255, 255, 255, .75); border: 1px solid rgba(148, 163, 184, .25); }

        @media print {
            body { background: white !important; }
            aside, nav, header, .no-print { display: none !important; }
            .d-wrap { gap: 16px !important; }
            .d-card, .d-tile { break-inside: avoid; box-shadow: none !important; }
            .d-tile:hover, .d-level:hover { transform: none !important; box-shadow: none !important; }
            .d-table { min-width: 0 !important; font-size: 10px !important; }
            .d-table th, .d-table td { padding: 6px !important; }
            .d-rekap-item { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { size: A4; margin: 12mm; }
        }
    </style>

    <div class="d-wrap">

        
        <section>
            <div class="d-title-row">
                <div>
                    <h1 class="d-h1">Hasil Pengisian <b>PM KKA</b></h1>
                    <p class="d-crumb">
                        Dashboard  › 
                        <a href="<?php echo e(route('pm-kka.index')); ?>">PM KKA</a>
                         ›  Hasil Pengisian
                    </p>
                    <p class="d-desc">
                        Detail hasil pengisian instrumen monitoring dan evaluasi PM KKA dengan Model Kirkpatrick (Level 1–4 & Pertanyaan Terbuka).
                    </p>
                </div>

                <div class="no-print d-actions">
                    <a href="<?php echo e(route('instrumen.index')); ?>" class="d-pbtn b-blue back">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        Kembali
                    </a>

                    <a href="<?php echo e(route('pm-kka.cetak', $pmKka)); ?>" target="_blank" class="d-pbtn b-mint">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9V3h12v6M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                            <path d="M6 14h12v7H6z" />
                        </svg>
                        Cetak Hasil
                    </a>

                    <a href="<?php echo e(route('cetak-gabungan.index', ['pilih' => ['pm-kka-' . $pmKka->id]])); ?>" class="d-pbtn b-violet">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 3h7l5 5v9a2 2 0 01-2 2H9a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            <path d="M16 3v5h5" />
                            <path d="M17 21H6a2 2 0 01-2-2V9" />
                        </svg>
                        Gabung PDF
                    </a>

                    <a href="<?php echo e(route('pm-kka.edit', $pmKka)); ?>" class="d-pbtn b-amber">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Data
                    </a>
                </div>
            </div>
        </section>

        <?php if(session('success')): ?>
            <div class="d-alert">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:3px">
                    <path d="M5 13l4 4L19 7" />
                </svg>
                <p><?php echo e(session('success')); ?></p>
            </div>
        <?php endif; ?>

        
        <div class="d-tiles">
            <div class="d-tile t-blue">
                <span class="d-tile-dot"></span>
                <span class="d-tile-ico" style="color:var(--p-600)">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11" />
                    </svg>
                </span>
                <p class="d-tile-label">Indikator Dinilai</p>
                <p class="d-tile-val"><?php echo e($terisiSemua); ?><small> / <?php echo e($jumlahIndikatorBerlaku); ?></small></p>
                <p class="d-tile-note">Skor 1–4: <?php echo e($terisiSkorSemua); ?> butir (total <?php echo e($totalSemua); ?> poin) • TD: <?php echo e($terisiTdSemua); ?> butir</p>
            </div>

            <div class="d-tile t-mint">
                <span class="d-tile-dot" style="background:#10b981"></span>
                <span class="d-tile-ico" style="color:#059669">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18" />
                        <path d="M7 15l4-4 3 3 5-6" />
                    </svg>
                </span>
                <p class="d-tile-label">Rerata Keseluruhan</p>
                <p class="d-tile-val">
                    <?php echo e($rataSemua !== null ? number_format($rataSemua, 2, ',', '.') : '-'); ?><small> / 4</small>
                </p>
                <p class="d-tile-note">Kode TD dan indikator kosong tidak dihitung dalam rerata</p>
            </div>

            <div class="d-tile t-amber">
                <span class="d-tile-dot" style="background:var(--accent)"></span>
                <span class="d-tile-ico" style="color:#d99a0b">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="6" />
                        <path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11" />
                    </svg>
                </span>
                <p class="d-tile-label">Kategori</p>
                <div style="margin-top:8px">
                    <span class="d-badge lg" style="<?php echo e($kategoriStyle($kategoriSemua)); ?>"><?php echo e($kategoriSemua); ?></span>
                </div>
                <p class="d-tile-note">Berdasarkan rerata keseluruhan indikator berskor</p>
            </div>
        </div>

        
        <section class="d-card">
            <div class="d-card-top">
                <div>
                    <h2 class="d-card-h">A. Biodata</h2>
                    <p class="d-card-s">Informasi guru, siklus, dan konteks pembelajaran yang dinilai.</p>
                </div>
            </div>

            <div class="d-info c3">
                <div>
                    <p class="d-info-label">Nama Guru</p>
                    <p class="d-info-val"><?php echo e($pmKka->nama_guru ?: '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Nama Sekolah</p>
                    <p class="d-info-val"><?php echo e($pmKka->nama_sekolah ?: '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Kelas / Fase</p>
                    <p class="d-info-val"><?php echo e($pmKka->kelas_fase ?: '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Siklus</p>
                    <p class="d-info-val"><?php echo e($pmKka->siklus ?: '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Topik / Materi</p>
                    <p class="d-info-val"><?php echo e($pmKka->topik_materi ?: '-'); ?></p>
                </div>
            </div>
        </section>

        
        <section class="d-card">
            <div class="d-card-top">
                <div>
                    <h2 class="d-card-h">B. Identitas Pemonev</h2>
                    <p class="d-card-s">Identitas petugas, jabatan, dan tanggal monitoring.</p>
                </div>
            </div>

            <div class="d-info c3">
                <div>
                    <p class="d-info-label">Nama Petugas Monev</p>
                    <p class="d-info-val"><?php echo e($pmKka->nama_petugas_monev ?: '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Jabatan Penilai</p>
                    <p class="d-info-val"><?php echo e($pmKka->jabatan_penilai ?: '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Tanggal Monev</p>
                    <p class="d-info-val"><?php echo e($pmKka->tanggal_monev?->format('d/m/Y') ?? '-'); ?></p>
                </div>
                <div>
                    <p class="d-info-label">Status Pengisian</p>
                    <div style="margin-top:6px">
                        <span class="d-badge" style="background:#d1fae5;color:#047857"><?php echo e($pmKka->status ?? 'Selesai'); ?></span>
                    </div>
                </div>
                <div>
                    <p class="d-info-label">Sumber Data / Bukti</p>
                    <p class="d-info-val" style="white-space:pre-line"><?php echo e($pmKka->sumber_data_bukti ?: '-'); ?></p>
                </div>
            </div>
        </section>

        
        <section class="d-card">
            <div class="d-card-top">
                <div>
                    <h2 class="d-card-h">Rekapitulasi Berdasarkan Level</h2>
                    <p class="d-card-s">Ringkasan skor untuk Level 1 sampai Level 4 Model Kirkpatrick.</p>
                </div>
                <span class="d-pill"><?php echo e(count($levelAktif)); ?> level</span>
            </div>

            <div class="d-levels">
                <?php $__currentLoopData = $levelAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $config = $levelConfig[$level];
                        $r = $rekap[$level];
                        $jumlahButirLevel = count($config['indikator'] ?? []);
                    ?>

                    <div class="d-level">
                        <div>
                            <span class="d-badge" style="<?php echo e($config['badge']); ?>"><?php echo e($config['label']); ?></span>
                        </div>
                        <p class="d-level-desc"><?php echo e($config['deskripsi']); ?></p>
                        <div class="d-level-row">
                            <div class="d-level-score">
                                <?php echo e($r['rata'] !== null ? number_format($r['rata'], 2, ',', '.') : '-'); ?><small> / 4</small>
                            </div>
                            <span class="d-level-pct"><?php echo e($r['terisi_total']); ?> / <?php echo e($jumlahButirLevel); ?> butir</span>
                        </div>
                        <div class="d-bar">
                            <span style="width: <?php echo e(min($r['persen'], 100)); ?>%;background: <?php echo e($config['bar']); ?>"></span>
                        </div>
                        <div class="d-level-foot">
                            <span class="d-badge" style="<?php echo e($kategoriStyle($r['kategori'])); ?>"><?php echo e($r['kategori']); ?></span>
                            <?php if($r['terisi_td'] > 0): ?>
                                <span>(<?php echo e($r['terisi_td']); ?> indikator TD)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        
        <?php $__currentLoopData = $levelAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $config = $levelConfig[$level];
                $kelompok = $config['kelompok'] ?? [];
                $jawaban = (array) $jawabanLevel[$level];
                $jumlahButirLevel = count($config['indikator'] ?? []);
            ?>

            <section class="d-card">
                <div class="d-card-top">
                    <div>
                        <h2 class="d-card-h">Detail Penilaian <?php echo e($config['label']); ?></h2>
                        <p class="d-card-s"><?php echo e($jumlahButirLevel); ?> indikator: skor, deskripsi rubrik terpilih, dan bukti/catatan.</p>
                    </div>
                    <span class="d-pill"><?php echo e($rekap[$level]['terisi_total']); ?> dari <?php echo e($jumlahButirLevel); ?> terisi</span>
                </div>

                <div style="overflow-x:auto">
                    <table class="d-table" style="min-width:700px">
                        <thead>
                            <tr>
                                <th style="width:70px">No</th>
                                <th>Indikator</th>
                                <th class="center" style="width:110px">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $config['indikator']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indikator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $nomor = $indikator['no'];
                                    $item = $jawaban[$nomor] ?? ($jawaban[(string) $nomor] ?? []);
                                    $item = is_array($item) ? $item : ['skor' => $item];

                                    $skor = $item['skor'] ?? null;
                                    $bukti = trim((string) ($item['bukti'] ?? ''));
                                    $isTd = is_string($skor) && strtoupper(trim($skor)) === 'TD';
                                    $skorAda = $skor !== null && $skor !== '';

                                    $teksIndikator = $samakanTeksIndikator($indikator['indikator'] ?? 'Indikator ' . $nomor);

                                    $deskripsiSkor = null;
                                    if (!$isTd && $skorAda && is_numeric($skor)) {
                                        $deskripsiSkor = $indikator['rubrik'][(int) $skor - 1] ?? null;
                                    }

                                    $perluBukti = !empty($config['pakai_bukti']);
                                    $tanpaBuktiSkorTinggi = $perluBukti && is_numeric($skor) && (int) $skor >= 3 && $bukti === '';
                                    $headerKelompok = $kelompok[$nomor] ?? ($kelompok[(string) $nomor] ?? null);
                                ?>

                                <?php if($headerKelompok): ?>
                                    <tr>
                                        <td colspan="3" class="d-group-cell" style="background: <?php echo e($config['row']); ?>">
                                            <p class="d-group-t"><?php echo e($headerKelompok); ?></p>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <tr class="d-data">
                                    <td class="txt"><?php echo e($nomor); ?></td>
                                    <td class="q">
                                        <?php echo e($teksIndikator); ?>

                                        <?php if($deskripsiSkor): ?>
                                            <p class="rubrik">
                                                <b>Skor <?php echo e($skor); ?>:</b> <?php echo e($deskripsiSkor); ?>

                                            </p>
                                        <?php elseif($isTd): ?>
                                            <p class="rubrik">
                                                <b>TD:</b> Tidak ada kesempatan diamati (tidak diperhitungkan dalam rerata).
                                            </p>
                                        <?php endif; ?>

                                        <?php if($bukti !== ''): ?>
                                            <div class="bukti-box">
                                                <b>Bukti / Catatan:</b> <?php echo e($bukti); ?>

                                            </div>
                                        <?php elseif($tanpaBuktiSkorTinggi): ?>
                                            <p class="bukti-warn">
                                                Catatan: Skor <?php echo e($skor); ?> belum disertai catatan bukti pada kolom Bukti.
                                            </p>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center">
                                        <?php if($isTd): ?>
                                            <span class="d-score td">TD</span>
                                        <?php elseif($skorAda): ?>
                                            <span class="d-score"><?php echo e(strtoupper((string) $skor)); ?></span>
                                        <?php else: ?>
                                            <span class="faint">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <section class="d-card">
            <div class="d-card-top">
                <div>
                    <h2 class="d-card-h">Pertanyaan Terbuka</h2>
                    <p class="d-card-s">Responden: Peserta Pelatihan (Guru).</p>
                </div>
                <span class="d-pill"><?php echo e(count($pertanyaanTerbukaList)); ?> butir</span>
            </div>

            <div class="d-rekap" style="grid-template-columns: minmax(0, 1fr)">
                <?php $__currentLoopData = $pertanyaanTerbukaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $key = $pt['key']; ?>
                    <div class="d-rekap-item" style="background:#f8fafc;border-color:#e2e8f0">
                        <p class="d-rekap-q"><?php echo e($pt['no']); ?> <?php echo e($pt['pertanyaan']); ?></p>

                        <?php if(!empty($pt['sub'])): ?>
                            <div class="d-sub-grid">
                                <?php $__currentLoopData = $pt['sub']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subKey => $subLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $subVal = data_get($savedTerbuka, "{$key}.{$subKey}"); ?>
                                    <div class="d-sub-box">
                                        <p class="d-rekap-q" style="font-size:12px"><?php echo e($subLabel); ?></p>
                                        <?php if(filled($subVal)): ?>
                                            <p class="d-rekap-a"><?php echo e(trim((string) $subVal)); ?></p>
                                        <?php else: ?>
                                            <p class="d-rekap-a empty">Belum diisi</p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <?php $val = data_get($savedTerbuka, $key); ?>
                            <?php if(filled($val)): ?>
                                <p class="d-rekap-a"><?php echo e(trim((string) $val)); ?></p>
                            <?php else: ?>
                                <p class="d-rekap-a empty">Belum diisi</p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        
        <section class="d-card">
            <div class="d-card-top">
                <div>
                    <h2 class="d-card-h">Rekapitulasi & Catatan Tambahan</h2>
                    <p class="d-card-s">Kekuatan, area pengembangan, dan rekomendasi.</p>
                </div>
            </div>

            <div class="d-rekap">
                <?php $__currentLoopData = $rekapTambahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-rekap-item" style="<?php echo e($r['warna']); ?>">
                        <p class="d-rekap-q"><?php echo e($r['judul']); ?></p>

                        <?php if(filled($r['isi'])): ?>
                            <p class="d-rekap-a"><?php echo e(trim($r['isi'])); ?></p>
                        <?php else: ?>
                            <p class="d-rekap-a empty">Belum diisi</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\admin\Herd\bgtk-monev\resources\views/instrumen/pm-kka/show.blade.php ENDPATH**/ ?>