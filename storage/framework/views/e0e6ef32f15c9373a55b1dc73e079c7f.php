


<?php $__env->startSection('title', 'Edit Instrumen Monitoring PM KKA'); ?>
<?php $__env->startSection('page-title', 'Edit Instrumen Monitoring PM KKA'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $levelConfig = \App\Models\PmKkaPengisian::strukturLevel();
        $totalIndikator = collect($levelConfig)->sum(fn ($l) => count($l['indikator'] ?? []));

        $pertanyaanTerbukaList = \App\Models\PmKkaPengisian::strukturPertanyaanTerbuka();
        $savedTerbuka = is_array($pmKka->pertanyaan_terbuka) ? $pmKka->pertanyaan_terbuka : [];

        $jawabanLevel = [
            1 => is_array($pmKka->level_1_jawaban) ? $pmKka->level_1_jawaban : [],
            2 => is_array($pmKka->level_2_jawaban) ? $pmKka->level_2_jawaban : [],
            3 => is_array($pmKka->level_3_jawaban) ? $pmKka->level_3_jawaban : [],
            4 => is_array($pmKka->level_4_jawaban) ? $pmKka->level_4_jawaban : [],
        ];
    ?>

    <style>
        :root {
            --p-50: #eff4ff; --p-100: #dbe7fe; --p-200: #bfd4fb;
            --p-500: #3b82f6; --p-600: #2563eb; --p-700: #1d4ed8;
            --accent: #f5b82e; --ink: #0f1b3d; --muted: #64748b; --line: #e6ebf5;
        }

        .d-wrap { display: flex; flex-direction: column; gap: 22px; }
        .d-form { display: flex; flex-direction: column; gap: 22px; }
        .d-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; overflow: hidden; }
        .d-card-h { font-size: 16px; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
        .d-card-s { margin-top: 2px; font-size: 12.5px; color: var(--muted); }
        .d-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 20px 20px 14px; }

        .d-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        @media (max-width: 640px) { .d-title-row { flex-direction: column; } }
        .d-h1 { font-size: 28px; font-weight: 400; letter-spacing: -.02em; color: var(--ink); line-height: 1.2; }
        .d-h1 b { font-weight: 700; }
        .d-crumb { margin-top: 4px; font-size: 12.5px; color: var(--muted); }
        .d-crumb a { color: inherit; transition: color .2s; text-decoration: none; }
        .d-crumb a:hover { color: var(--p-600); }
        .d-desc { margin-top: 10px; max-width: 640px; font-size: 13px; line-height: 1.7; color: #475569; }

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

        .d-foot { display: flex; justify-content: flex-end; gap: 12px; flex-wrap: wrap; }

        .d-info-card { display: grid; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 1024px) { .d-info-card { grid-template-columns: minmax(0, 1fr) 290px; } }
        .d-info-main { padding: 22px; border-left: 4px solid var(--p-600); }
        .d-info-head { display: flex; align-items: flex-start; gap: 14px; }
        .d-info-ico { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 44px; height: 44px; border-radius: 14px; background: var(--p-50); color: var(--p-600); }

        .d-note { display: flex; align-items: flex-start; gap: 10px; margin-top: 18px; padding: 12px 14px; border: 1px dashed var(--p-200); border-radius: 14px; background: #f5f8ff; font-size: 12.5px; line-height: 1.7; color: #475569; }
        .d-note b.t { display: block; font-weight: 700; color: var(--p-700); }
        .d-note ul { margin: 6px 0 0 16px; list-style: disc; }
        .d-note li + li { margin-top: 3px; }

        .d-prog { padding: 22px; border-top: 1px solid var(--line); background: #f9fbff; }
        @media (min-width: 1024px) { .d-prog { border-top: 0; border-left: 1px solid var(--line); } }
        .d-prog-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .d-prog-label { font-size: 12px; font-weight: 600; color: var(--muted); }
        .d-prog-pct { font-size: 12px; font-weight: 800; color: var(--p-600); }
        .d-bar { height: 8px; margin-top: 10px; overflow: hidden; border-radius: 9999px; background: #e6ebf5; }
        .d-bar > div { height: 100%; border-radius: 9999px; background: var(--p-600); transition: width .3s ease; }
        .d-prog-val { font-size: 14px; font-weight: 800; color: var(--ink); }
        .d-prog-sep { margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--line); }

        .d-error { padding: 16px 20px; border-radius: 16px; background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; }
        .d-error b { font-size: 13px; font-weight: 700; }
        .d-error ul { margin: 8px 0 0 18px; list-style: disc; font-size: 12.5px; line-height: 1.8; }

        .d-form-grid { display: grid; gap: 18px; padding: 6px 20px 22px; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 768px) {
            .d-form-grid.c2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .d-form-grid .span2 { grid-column: 1 / -1; }
        }

        .d-label { display: block; margin-bottom: 8px; font-size: 12.5px; font-weight: 600; color: var(--ink); }
        .d-label i { color: #e11d48; font-style: normal; }
        .d-field { width: 100%; height: 44px; padding: 0 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; color: #334155; font-family: inherit; font-size: 13px; outline: none; transition: border-color .2s, box-shadow .2s; }
        textarea.d-field { height: auto; padding: 11px 14px; line-height: 1.6; resize: vertical; }
        .d-field::placeholder { color: #94a3b8; }
        .d-field:focus { border-color: var(--p-500); box-shadow: 0 0 0 4px var(--p-100); }
        .d-err { margin-top: 6px; font-size: 12px; color: #e11d48; }

        .d-badge { display: inline-flex; align-items: center; padding: 5px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 700; text-align: center; white-space: nowrap; }

        .d-table { width: 100%; border-collapse: collapse; }
        .d-table th { padding: 12px 16px; font-size: 12px; font-weight: 600; color: var(--muted); text-align: left; white-space: nowrap; border-bottom: 1px solid var(--line); }
        .d-table th.center { text-align: center; }
        .d-table td { padding: 14px 16px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        .d-table tbody tr.d-data { transition: background .2s; }
        .d-table tbody tr.d-data:hover { background: #f7f9ff; }
        .d-table tbody tr:last-child td { border-bottom: 0; }
        .d-table .txt { font-size: 12.5px; font-weight: 600; color: #475569; white-space: nowrap; text-align: center; }
        .d-table .q { font-size: 13px; line-height: 1.7; color: #334155; }
        .d-table td.d-group-cell { padding: 11px 16px; font-size: 12.5px; font-weight: 700; color: var(--ink); }
        .d-radio { width: 20px; height: 20px; margin: 0; cursor: pointer; accent-color: var(--p-600); }

        .d-group-bar { padding: 11px 20px; font-size: 12.5px; font-weight: 700; color: var(--ink); border-top: 1px solid var(--line); background: #f9fbff; }
        .d-item { padding: 20px; border-top: 1px solid var(--line); transition: background .2s; }
        .d-group-bar + .d-item { border-top: 0; }
        .d-item:first-child { border-top: 0; }
        .d-item-no { font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
        .d-item-q { margin-top: 4px; font-size: 13.5px; font-weight: 600; line-height: 1.7; color: #334155; }

        .d-opts { display: grid; gap: 10px; margin-top: 14px; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 768px) {
            .d-opts { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .d-opts .span2 { grid-column: 1 / -1; }
        }

        .d-opt { display: flex; align-items: flex-start; gap: 12px; padding: 12px 14px; border: 1px solid var(--line); border-radius: 14px; background: #fff; cursor: pointer; transition: border-color .2s, background .2s; }
        .d-opt:hover { border-color: var(--p-200); background: #f7f9ff; }
        .d-opt:has(input:checked) { border-color: var(--p-500); background: var(--p-50); box-shadow: 0 0 0 3px var(--p-100); }
        .d-opt input { margin-top: 3px; accent-color: var(--p-600); }
        .d-opt-skor { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; margin-bottom: 4px; border-radius: 8px; background: var(--p-50); color: var(--p-700); font-size: 11.5px; font-weight: 800; }
        .d-opt:has(input:checked) .d-opt-skor { background: var(--p-600); color: #fff; }
        .d-opt-txt { font-size: 12.5px; line-height: 1.7; color: #475569; }

        .d-warn-bukti { margin-top: 8px; padding: 8px 12px; border-radius: 10px; background: #fff7ed; border: 1px solid #fed7aa; font-size: 12px; color: #9a3412; display: none; }
        .d-item.bukti-kurang .d-warn-bukti { display: block; }

        .d-unanswered { background: #fff1f2 !important; }
        .d-item.d-unanswered { border-left: 4px solid #e11d48; }
    </style>

    <div class="d-wrap">

        
        <section>
            <div class="d-title-row">
                <div>
                    <h1 class="d-h1">Edit Instrumen Monev <b>PM KKA</b></h1>
                    <p class="d-crumb">
                        Dashboard &nbsp;›&nbsp;
                        <a href="<?php echo e(route('instrumen.index')); ?>">Instrumen</a>
                        &nbsp;›&nbsp; Edit Pengisian PM KKA
                    </p>
                    <p class="d-desc">
                        Perbarui biodata, identitas pemonev, penilaian Level 1–4, pertanyaan terbuka, dan catatan kualitatif.
                    </p>
                </div>

                <a href="<?php echo e(route('pm-kka.show', $pmKka)); ?>" class="d-pbtn b-blue back">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </section>

        
        <div class="d-card">
            <div class="d-info-card">
                <div class="d-info-main">
                    <div class="d-info-head">
                        <div class="d-info-ico">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>

                        <div style="min-width:0">
                            <h2 class="d-card-h">Instrumen Monitoring dan Evaluasi PM KKA</h2>
                            <p class="d-card-s" style="line-height:1.7">
                                Instrumen ini digunakan untuk mengevaluasi efektivitas pelatihan, perilaku fasilitator, penerapan di kelas, dan dampak pada guru/murid/sekolah.
                            </p>
                        </div>
                    </div>

                    <div class="d-note">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:3px;color:var(--p-600)">
                            <path d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>

                        <div>
                            <b class="t">Petunjuk pengisian</b>
                            <ul>
                                <li>Pilih skor yang deskripsinya paling sesuai dengan bukti, bukan kesan umum. Jika ragu antara dua skor, pilih yang lebih rendah.[cite: 1]</li>
                                <li>Skor 3 dan 4 sah hanya jika disertai bukti. Tanpa bukti, skor diturunkan menjadi paling tinggi 2.[cite: 1]</li>
                                <li>Setiap indikator dinilai berdasarkan deskripsinya sendiri.[cite: 1]</li>
                                <li>Kode TD (Level 2, 3, 4) dipakai bila indikator tidak ada kesempatan diamati; wajib disertai alasan pada kolom bukti.[cite: 1]</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="d-prog">
                    <div class="d-prog-row">
                        <span class="d-prog-label">Progres pengisian</span>
                        <span id="pmkka-progress-percent" class="d-prog-pct">0%</span>
                    </div>

                    <div class="d-bar">
                        <div id="pmkka-progress-bar" style="width: 0%"></div>
                    </div>

                    <div class="d-prog-row" style="margin-top:10px">
                        <span id="pmkka-progress-text" class="d-prog-val">0 / <?php echo e($totalIndikator); ?> butir</span>
                        <span class="d-prog-label" style="font-weight:500">Penilaian</span>
                    </div>

                    <div class="d-prog-sep">
                        <p class="d-prog-label">Skor sementara</p>
                        <p id="pmkka-score-text" class="d-prog-val" style="margin-top:4px">Belum ada penilaian</p>
                        <p id="pmkka-bukti-status" class="d-prog-label" style="margin-top:6px;color:#b45309;display:none"></p>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if($errors->any()): ?>
            <div class="d-error">
                <b>Terdapat kesalahan pada pengisian:</b>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        
        <form action="<?php echo e(route('pm-kka.update', $pmKka)); ?>" method="POST" class="d-form" id="pmkka-form" novalidate>
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <section class="d-card">
                <div class="d-card-top">
                    <div>
                        <h2 class="d-card-h">A. Identitas</h2>
                        <p class="d-card-s">Informasi guru dan konteks pembelajaran yang dinilai.</p>
                    </div>
                </div>
                <div class="d-form-grid c2">
                    <div>
                        <label class="d-label">Nama Guru <i>*</i></label>
                        <input type="text" name="nama_guru" value="<?php echo e(old('nama_guru', $pmKka->nama_guru)); ?>" required class="d-field">
                        <?php $__errorArgs = ['nama_guru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Nama Sekolah <i>*</i></label>
                        <input type="text" name="nama_sekolah" value="<?php echo e(old('nama_sekolah', $pmKka->nama_sekolah)); ?>" required class="d-field">
                        <?php $__errorArgs = ['nama_sekolah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Kelas / Fase</label>
                        <input type="text" name="kelas_fase" value="<?php echo e(old('kelas_fase', $pmKka->kelas_fase)); ?>" class="d-field">
                        <?php $__errorArgs = ['kelas_fase'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Siklus</label>
                        <input type="text" name="siklus" value="<?php echo e(old('siklus', $pmKka->siklus ?? '6')); ?>" placeholder="Contoh: 6" class="d-field">
                        <?php $__errorArgs = ['siklus'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Topik / Materi</label>
                        <input type="text" name="topik_materi" value="<?php echo e(old('topik_materi', $pmKka->topik_materi)); ?>" class="d-field">
                        <?php $__errorArgs = ['topik_materi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Nama Petugas Monev <i>*</i></label>
                        <input type="text" name="nama_petugas_monev" value="<?php echo e(old('nama_petugas_monev', $pmKka->nama_petugas_monev)); ?>" required class="d-field">
                        <?php $__errorArgs = ['nama_petugas_monev'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Jabatan Penilai <i>*</i></label>
                        <input type="text" name="jabatan_penilai" value="<?php echo e(old('jabatan_penilai', $pmKka->jabatan_penilai)); ?>" required class="d-field">
                        <?php $__errorArgs = ['jabatan_penilai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Tanggal Monev <i>*</i></label>
                        <input type="date" name="tanggal_monev" value="<?php echo e(old('tanggal_monev', $pmKka->tanggal_monev?->format('Y-m-d') ?? now()->format('Y-m-d'))); ?>" required class="d-field">
                        <?php $__errorArgs = ['tanggal_monev'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="span2">
                        <label class="d-label">Sumber Data / Bukti</label>
                        <input type="text" name="sumber_data_bukti" value="<?php echo e(old('sumber_data_bukti', $pmKka->sumber_data_bukti)); ?>" class="d-field">
                        <?php $__errorArgs = ['sumber_data_bukti'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </section>

            
            <?php $__currentLoopData = $levelConfig; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $levelKey => $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $jumlahIndikatorLevel = count($level['indikator'] ?? []);
                    $savedAnswers = $jawabanLevel[$levelKey] ?? [];
                ?>

                <section class="d-card">
                    <div class="d-card-top">
                        <div>
                            <h2 class="d-card-h"><?php echo e($level['label']); ?></h2>
                            <?php if(!empty($level['deskripsi'])): ?>
                                <p class="d-card-s" style="line-height:1.7"><?php echo e($level['deskripsi']); ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="d-badge" style="<?php echo e($level['badge']); ?>"><?php echo e($jumlahIndikatorLevel); ?> indikator</span>
                    </div>

                    <?php if(($level['tipe'] ?? 'tabel') === 'tabel'): ?>
                        
                        <div style="overflow-x:auto">
                            <table class="d-table" style="min-width:760px">
                                <thead>
                                    <tr>
                                        <th class="center" style="width:80px">No</th>
                                        <th>Pernyataan / Indikator</th>
                                        <?php $__currentLoopData = [1, 2, 3, 4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <th class="center" style="width:80px"><?php echo e($skor); ?></th>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $level['indikator']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indikator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $no = $indikator['no'];
                                            $itemSaved = data_get($savedAnswers, $no);
                                            $skorSaved = is_array($itemSaved) ? ($itemSaved['skor'] ?? null) : $itemSaved;
                                            $currentSkor = (string) old("level_{$levelKey}_jawaban.{$no}.skor", $skorSaved);
                                        ?>

                                        <?php if(isset($level['kelompok'][(string) $no])): ?>
                                            <tr>
                                                <td colspan="6" class="d-group-cell" style="background: <?php echo e($level['row']); ?>">
                                                    <?php echo e($level['kelompok'][(string) $no]); ?>

                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <tr class="d-data" data-pmkka-row data-radio-name="level_<?php echo e($levelKey); ?>_jawaban[<?php echo e($no); ?>][skor]">
                                            <td class="txt"><?php echo e($no); ?></td>
                                            <td class="q"><?php echo e($indikator['indikator']); ?></td>
                                            <?php $__currentLoopData = [1, 2, 3, 4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <td style="text-align:center">
                                                    <input type="radio" name="level_<?php echo e($levelKey); ?>_jawaban[<?php echo e($no); ?>][skor]" value="<?php echo e($skor); ?>" <?php if($currentSkor === (string) $skor): echo 'checked'; endif; ?> class="d-radio">
                                                </td>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        
                        <div>
                            <?php $__currentLoopData = $level['indikator']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indikator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $no = $indikator['no'];
                                    $itemSaved = data_get($savedAnswers, $no);
                                    $skorSaved = is_array($itemSaved) ? ($itemSaved['skor'] ?? null) : $itemSaved;
                                    $buktiSaved = is_array($itemSaved) ? ($itemSaved['bukti'] ?? '') : '';
                                    $currentSkor = (string) old("level_{$levelKey}_jawaban.{$no}.skor", $skorSaved);
                                    $currentBukti = old("level_{$levelKey}_jawaban.{$no}.bukti", $buktiSaved);
                                ?>

                                <?php if(isset($level['kelompok'][(string) $no])): ?>
                                    <div class="d-group-bar" style="background: <?php echo e($level['row']); ?>">
                                        <?php echo e($level['kelompok'][(string) $no]); ?>

                                    </div>
                                <?php endif; ?>
                                <div class="d-item" data-pmkka-item data-radio-name="level_<?php echo e($levelKey); ?>_jawaban[<?php echo e($no); ?>][skor]" data-level="<?php echo e($levelKey); ?>" data-no="<?php echo e($no); ?>">
                                    <div>
                                        <p class="d-item-no">Indikator <?php echo e($no); ?></p>
                                        <p class="d-item-q"><?php echo e($indikator['indikator']); ?></p>
                                    </div>

                                    <div class="d-opts">
                                        <?php $__currentLoopData = $indikator['rubrik']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $rubrik): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label class="d-opt">
                                                <input type="radio" name="level_<?php echo e($levelKey); ?>_jawaban[<?php echo e($no); ?>][skor]" value="<?php echo e($idx + 1); ?>" <?php if($currentSkor === (string) ($idx + 1)): echo 'checked'; endif; ?> class="d-radio">
                                                <span>
                                                    <span class="d-opt-skor"><?php echo e($idx + 1); ?></span>
                                                    <span class="d-opt-txt" style="display:block"><?php echo e($rubrik); ?></span>
                                                </span>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <?php if(!empty($level['pakai_td'])): ?>
                                            <label class="d-opt span2" style="background:#f8fafc">
                                                <input type="radio" name="level_<?php echo e($levelKey); ?>_jawaban[<?php echo e($no); ?>][skor]" value="TD" <?php if(strtoupper($currentSkor) === 'TD'): echo 'checked'; endif; ?> class="d-radio">
                                                <span>
                                                    <span class="d-opt-skor" style="width:auto;padding:0 8px;background:#e2e8f0;color:#334155">TD</span>
                                                    <span class="d-opt-txt" style="display:block">Tidak ada kesempatan diamati (wajib disertai penjelasan alasannya pada kolom Bukti/Catatan di bawah; tidak dihitung dalam rerata).[cite: 1]</span>
                                                </span>
                                            </label>
                                        <?php endif; ?>
                                    </div>

                                    <?php if(!empty($level['pakai_bukti'])): ?>
                                        <div style="margin-top:12px">
                                            <label class="d-label" style="font-size:12px;margin-bottom:6px">
                                                Bukti / Catatan Observasi <span style="font-weight:500;color:var(--muted)">(wajib diisi untuk Skor 3, Skor 4, atau kode TD)</span>[cite: 1]
                                            </label>
                                            <textarea name="level_<?php echo e($levelKey); ?>_jawaban[<?php echo e($no); ?>][bukti]" rows="2" placeholder="<?php echo e($level['placeholder_bukti'] ?? 'Tuliskan bukti pendukung...'); ?>" class="d-field" data-bukti><?php echo e($currentBukti); ?></textarea>
                                            <div class="d-warn-bukti">⚠️ Skor 3/4 atau TD dipilih tetapi bukti masih kosong — mohon lengkapi bukti/catatan.[cite: 1]</div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <section class="d-card">
                <div class="d-card-top">
                    <div>
                        <h2 class="d-card-h">Pertanyaan Terbuka</h2>
                        <p class="d-card-s">
                            Responden: Peserta Pelatihan (Guru) — Jawaban berdasarkan pengalaman selama mengikuti pelatihan dan penerapan hasil pelatihan di sekolah.[cite: 1]
                        </p>
                    </div>
                    <span class="d-badge" style="background:#f1f5f9;color:#334155"><?php echo e(count($pertanyaanTerbukaList)); ?> pertanyaan</span>
                </div>

                <div class="d-form-grid">
                    <?php $__currentLoopData = $pertanyaanTerbukaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $key = $item['key']; ?>

                        <?php if(!empty($item['sub'])): ?>
                            <div style="padding:16px;border:1px solid var(--line);border-radius:14px;background:#f9fbff">
                                <p class="d-label" style="margin-bottom:14px;font-size:13px;line-height:1.6">
                                    <?php echo e($item['no']); ?> <?php echo e($item['pertanyaan']); ?>

                                </p>

                                <div class="d-form-grid c2" style="padding:0">
                                    <?php $__currentLoopData = $item['sub']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subKey => $subLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div>
                                            <label class="d-label" style="font-weight:600;color:#334155"><?php echo e($subLabel); ?></label>
                                            <textarea
                                                name="pertanyaan_terbuka[<?php echo e($key); ?>][<?php echo e($subKey); ?>]"
                                                rows="2"
                                                placeholder="Tuliskan perubahan yang diamati..."
                                                class="d-field"
                                            ><?php echo e(old("pertanyaan_terbuka.{$key}.{$subKey}", data_get($savedTerbuka, "{$key}.{$subKey}"))); ?></textarea>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div>
                                <label class="d-label" style="font-size:13px;line-height:1.6">
                                    <?php echo e($item['no']); ?> <?php echo e($item['pertanyaan']); ?>

                                </label>
                                <textarea
                                    name="pertanyaan_terbuka[<?php echo e($key); ?>]"
                                    rows="3"
                                    placeholder="Tuliskan jawaban responden..."
                                    class="d-field"
                                ><?php echo e(old("pertanyaan_terbuka.{$key}", data_get($savedTerbuka, $key))); ?></textarea>
                            </div>
                        <?php endif; ?>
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
                <div class="d-form-grid">
                    <div>
                        <label class="d-label">Kekuatan dalam proses Pelatihan PM KKA yang paling menonjol?</label>
                        <textarea name="catatan_kekuatan" rows="3" class="d-field"><?php echo e(old('catatan_kekuatan', $pmKka->catatan_kekuatan)); ?></textarea>
                        <?php $__errorArgs = ['catatan_kekuatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Hal apa saja yang perlu ditingkatkan dalam proses Pelatihan PM KKA?</label>
                        <textarea name="catatan_pengembangan" rows="3" class="d-field"><?php echo e(old('catatan_pengembangan', $pmKka->catatan_pengembangan)); ?></textarea>
                        <?php $__errorArgs = ['catatan_pengembangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Apa Rekomendasi perbaikan untuk pelatihan berikutnya?</label>
                        <textarea name="rekomendasi" rows="3" class="d-field"><?php echo e(old('rekomendasi', $pmKka->rekomendasi)); ?></textarea>
                        <?php $__errorArgs = ['rekomendasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="d-label">Catatan/bukti penting lainnya:</label>
                        <textarea name="catatan_lainnya" rows="3" class="d-field"><?php echo e(old('catatan_lainnya', $pmKka->catatan_lainnya)); ?></textarea>
                        <?php $__errorArgs = ['catatan_lainnya'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="d-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </section>

            <div class="d-foot">
                <a href="<?php echo e(route('pm-kka.show', $pmKka)); ?>" class="d-pbtn b-blue back">Batal</a>
                <button type="submit" class="d-pbtn b-mint">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                        <path d="M17 21v-8H7v8M7 3v5h8" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('pmkka-form');
            if (!form) return;

            function getIndicatorNames() {
                const radios = [...form.querySelectorAll('input[type="radio"][name*="_jawaban"]')];
                return [...new Set(radios.map(el => el.name))];
            }

            function getBuktiMissingItems() {
                const missing = [];
                form.querySelectorAll('[data-pmkka-item]').forEach(item => {
                    const selectedRadio = item.querySelector('input[type="radio"]:checked');
                    const buktiField = item.querySelector('[data-bukti]');
                    if (!buktiField) return;

                    const val = selectedRadio ? selectedRadio.value : '';
                    const perluBukti = val === '3' || val === '4' || val === 'TD';
                    const buktiKosong = buktiField.value.trim() === '';

                    item.classList.toggle('bukti-kurang', perluBukti && buktiKosong);

                    if (perluBukti && buktiKosong) {
                        missing.push({ item, buktiField });
                    }
                });
                return missing;
            }

            function updateProgress() {
                const names = getIndicatorNames();
                const checkedNames = names.filter(name =>
                    form.querySelector(`input[type="radio"][name="${CSS.escape(name)}"]:checked`)
                );

                let totalScore = 0;
                let scoredCount = 0;

                checkedNames.forEach(name => {
                    const el = form.querySelector(`input[type="radio"][name="${CSS.escape(name)}"]:checked`);
                    if (el && el.value !== 'TD') {
                        totalScore += Number(el.value);
                        scoredCount++;
                    }
                });

                const percent = names.length ? Math.round((checkedNames.length / names.length) * 100) : 0;

                const pctEl = document.getElementById('pmkka-progress-percent');
                const barEl = document.getElementById('pmkka-progress-bar');
                const txtEl = document.getElementById('pmkka-progress-text');
                const scrEl = document.getElementById('pmkka-score-text');
                const buktiStatusEl = document.getElementById('pmkka-bukti-status');

                if (pctEl) pctEl.textContent = percent + '%';
                if (barEl) barEl.style.width = percent + '%';
                if (txtEl) txtEl.textContent = checkedNames.length + ' / ' + names.length + ' butir';
                if (scrEl) {
                    scrEl.textContent = scoredCount
                        ? totalScore + ' poin dari ' + scoredCount + ' indikator'
                        : 'Belum ada penilaian';
                }

                const missingBukti = getBuktiMissingItems();
                if (buktiStatusEl) {
                    if (missingBukti.length > 0) {
                        buktiStatusEl.style.display = 'block';
                        buktiStatusEl.textContent = missingBukti.length + ' bukti skor 3/4/TD belum diisi';
                    } else {
                        buktiStatusEl.style.display = 'none';
                        buktiStatusEl.textContent = '';
                    }
                }
            }

            form.addEventListener('change', function (e) {
                if (e.target && e.target.matches('input[type="radio"][name*="_jawaban"]')) {
                    const targetRowOrItem = e.target.closest('[data-pmkka-row], [data-pmkka-item]');
                    if (targetRowOrItem) {
                        targetRowOrItem.classList.remove('d-unanswered');
                    }
                }
                updateProgress();
            });

            form.addEventListener('input', function (e) {
                if (e.target && e.target.matches('[data-bukti]')) {
                    updateProgress();
                }
            });

            form.addEventListener('submit', function (e) {
                updateProgress();

                // 1. Cek kelengkapan field wajib HTML5 (Identitas dsb.)
                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.reportValidity();
                    return;
                }

                // 2. Cek pernyataan/indikator Level 1-4 yang belum dijawab
                const names = getIndicatorNames();
                const unanswered = [];

                form.querySelectorAll('[data-pmkka-row], [data-pmkka-item]').forEach(el => {
                    el.classList.remove('d-unanswered');
                });

                names.forEach(name => {
                    const checked = form.querySelector(`input[type="radio"][name="${CSS.escape(name)}"]:checked`);
                    if (!checked) {
                        unanswered.push(name);
                        const container = form.querySelector(`[data-radio-name="${CSS.escape(name)}"]`);
                        if (container) {
                            container.classList.add('d-unanswered');
                        }
                    }
                });

                if (unanswered.length > 0) {
                    e.preventDefault();
                    alert(`Masih ada ${unanswered.length} pernyataan yang belum dijawab.`);

                    const firstUnanswered = form.querySelector('.d-unanswered');
                    if (firstUnanswered) {
                        firstUnanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }

                // 3. Cek bukti wajib untuk skor 3, 4, atau TD
                const missingBukti = getBuktiMissingItems();
                if (missingBukti.length > 0) {
                    e.preventDefault();
                    alert(`Masih ada ${missingBukti.length} indikator dengan skor 3, 4, atau TD yang belum dilengkapi bukti/catatannya.`);

                    const firstBukti = missingBukti[0].buktiField;
                    firstBukti.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstBukti.focus();
                }
            });

            updateProgress();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\admin\Herd\bgtk-monev\resources\views/instrumen/pm-kka/edit.blade.php ENDPATH**/ ?>