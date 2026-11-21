<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PmKkaPengisian extends Model
{
    use HasFactory;

    protected $table = 'pm_kka_pengisians';

    protected $fillable = [
        'sekolah_id', 'nama_guru', 'nama_sekolah', 'kelas_fase', 'siklus', 'topik_materi',
        'nama_petugas_monev', 'jabatan_penilai', 'tanggal_monev', 'sumber_data_bukti',
        'level_1_jawaban', 'level_2_jawaban', 'level_3_jawaban', 'level_4_jawaban',
        'catatan_kekuatan', 'catatan_pengembangan', 'rekomendasi', 'catatan_lainnya',
        'pertanyaan_terbuka',
    ];

    protected $casts = [
        'tanggal_monev' => 'date',
        'level_1_jawaban' => 'array',
        'level_2_jawaban' => 'array',
        'level_3_jawaban' => 'array',
        'level_4_jawaban' => 'array',
        'pertanyaan_terbuka' => 'array',
    ];

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public static function strukturLevel(): array
    {
        return [
            1 => [
                'label' => 'LEVEL 1 – REACTION',
                'deskripsi' => 'Respons peserta terhadap program dan pelaksanaan pelatihan.',
                'tipe' => 'tabel',
                'pakai_td' => false,
                'pakai_bukti' => false,
                'badge' => 'background:#dbeafe;color:#1d4ed8',
                'bar' => '#2563eb',
                'row' => '#eff4ff',
                'kelompok' => [
                    '1' => 'Program dan Materi',
                    '6' => 'Sarana dan Prasarana Penunjang Kegiatan',
                    '11' => 'Fasilitator',
                    '15' => 'Akses LMS',
                    '21' => 'Bahan Kegiatan',
                    '25' => 'Jangka Waktu Pelaksanaan Kegiatan',
                    '27' => 'Layanan Menu',
                ],
                'indikator' => [
                    ['no' => 1, 'indikator' => 'Kesesuaian program kegiatan dengan tujuan pelatihan'],
                    ['no' => 2, 'indikator' => 'Kesesuaian bahan ajar dengan struktur program'],
                    ['no' => 3, 'indikator' => 'Kesesuaian alokasi materi dengan bobot materi'],
                    ['no' => 4, 'indikator' => 'Relevansi materi dengan kebutuhan peserta pelatihan dalam mendukung pelaksanaan tugas pendidik'],
                    ['no' => 5, 'indikator' => 'Manfaat materi pelatihan dalam meningkatkan kompetensi peserta'],
                    ['no' => 6, 'indikator' => 'Kesiapan dan ketersediaan sarana kegiatan [audio visual, LCD/laptop, papan putih, pelantang, spidol, penghapus].'],
                    ['no' => 7, 'indikator' => 'Kenyamanan ruang kegiatan [ventilasi udara/AC, pencahayaan].'],
                    ['no' => 8, 'indikator' => 'Kebersihan ruang kelas.'],
                    ['no' => 9, 'indikator' => 'Ketersediaan sarana ibadah.'],
                    ['no' => 10, 'indikator' => 'Ketersediaan akses internet'],
                    ['no' => 11, 'indikator' => 'Fasilitator memfasilitasi dan mendampingi proses pembelajaran peserta.'],
                    ['no' => 12, 'indikator' => 'Fasilitator menggunakan bahasa yang menghargai dan menghormati di dalam berkomunikasi dengan peserta.'],
                    ['no' => 13, 'indikator' => 'Fasilitator memulai dan mengakhiri pembelajaran tepat waktu.'],
                    ['no' => 14, 'indikator' => 'Fasilitator mampu menyampaikan materi dengan jelas dan tepat, sehingga peserta dapat memahami pembelajaran dengan baik.'],
                    ['no' => 15, 'indikator' => 'Kemudahan dalam mengakses LMS Pembelajaran'],
                    ['no' => 16, 'indikator' => 'Kemudahan dalam membaca materi/video yang ada di LMS'],
                    ['no' => 17, 'indikator' => 'Kemudahan dalam mengikuti alur LMS'],
                    ['no' => 18, 'indikator' => 'Kemudahan dalam pembelajaran di LMS'],
                    ['no' => 19, 'indikator' => 'Kemudahan dalam berdiskusi di LMS'],
                    ['no' => 20, 'indikator' => 'Kemudahan dalam mengumpulkan tugas di LMS'],
                    ['no' => 21, 'indikator' => 'Kelengkapan dokumen/kit bahan kegiatan [materi, LMS, ATK]'],
                    ['no' => 22, 'indikator' => 'Kualitas tampilan bahan tayang kegiatan.'],
                    ['no' => 23, 'indikator' => 'Keterbacaan materi dan bahan tayang kegiatan.'],
                    ['no' => 24, 'indikator' => 'Ketersediaan ilustrasi dan contoh pada bahan pembelajaran kegiatan.'],
                    ['no' => 25, 'indikator' => 'Kesesuaian alokasi waktu pelaksanaan kegiatan dengan tujuan dan sasaran program kegiatan.'],
                    ['no' => 26, 'indikator' => 'Ketepatan alokasi waktu untuk menyelesaikan setiap tagihan pembelajaran.'],
                    ['no' => 27, 'indikator' => 'Kecukupan menu yang mendukung pemenuhan gizi.'],
                    ['no' => 28, 'indikator' => 'Variasi hidangan/konsumsi.'],
                    ['no' => 29, 'indikator' => 'Ketepatan waktu penyediaan konsumsi.'],
                ],
            ],
            2 => [
                'label' => 'LEVEL 2 – LEARNING',
                'deskripsi' => 'Perilaku fasilitator dalam melatih guru: Pembelajaran Mendalam, Koding, dan Kecerdasan Artifisial.',
                'tipe' => 'rubrik',
                'pakai_td' => true,
                'pakai_bukti' => true,
                'placeholder_bukti' => 'Tuliskan bukti ucapan/tindakan fasilitator, aktivitas peserta, waktu kejadian, atau nomor halaman/kutipan...',
                'badge' => 'background:#ede9fe;color:#6d28d9',
                'bar' => '#7c3aed',
                'row' => '#f5f1ff',
                'kelompok' => [
                    '1' => 'TAHAP 1. MEMBANGUN KESIAPAN DAN MENGGALI PENGALAMAN GURU',
                    '5' => 'TAHAP 2. MEMODELKAN DAN MEMBANGUN PEMAHAMAN KONSEP',
                    '11' => 'TAHAP 3. MEMFASILITASI PRAKTIK AKTIF DAN KOLABORASI GURU',
                    '16' => 'TAHAP 4. MENDAMPINGI PROSES BERPIKIR DAN MEMBERI UMPAN BALIK',
                    '21' => 'TAHAP 5. MENGUATKAN TRANSFER, REFLEKSI, DAN TINDAK LANJUT',
                ],
                'indikator' => [
                    ['no' => 1, 'indikator' => 'Fasilitator membangun suasana belajar yang aman, inklusif, dan menghargai pengalaman guru.', 'rubrik' => ['Tidak membangun kesepakatan atau suasana aman; respons peserta diabaikan atau dinilai secara menghakimi.', 'Menyapa peserta dan menyampaikan aturan, tetapi belum memastikan semua merasa dilibatkan.', 'Membangun kesepakatan, menggunakan bahasa yang menghargai, dan membuka ruang bagi semua guru untuk berpartisipasi.', 'Secara konsisten menciptakan suasana aman; merespons perbedaan pendapat dengan hormat dan secara aktif mengundang suara peserta yang belum terlibat.']],
                    ['no' => 2, 'indikator' => 'Fasilitator menggali pengetahuan awal dan pengalaman mengajar peserta terkait pembelajaran mendalam, koding, dan kecerdasan artifisial.', 'rubrik' => ['Langsung menyampaikan materi tanpa menggali pemahaman atau pengalaman peserta.', 'Mengajukan pertanyaan umum, tetapi jawaban peserta tidak ditindaklanjuti.', 'Menggunakan pertanyaan/aktivitas awal yang relevan dan mengaitkan jawaban dengan materi pelatihan.', 'Menggali pengalaman dengan beberapa cara, memetakan variasi pemahaman/kebutuhan, lalu menyesuaikan titik awal pelatihan.']],
                    ['no' => 3, 'indikator' => 'Fasilitator menjelaskan tujuan, alur, dan hasil belajar pelatihan secara jelas.', 'rubrik' => ['Tujuan dan hasil yang diharapkan tidak disampaikan.', 'Tujuan disampaikan secara umum dan tidak dijelaskan kaitannya dengan praktik guru.', 'Tujuan, alur, dan hasil belajar dijelaskan serta dikaitkan dengan tugas peserta.', 'Tujuan dibuat terukur dan dipahami peserta; fasilitator mengajak peserta mengidentifikasi relevansinya dengan kebutuhan pembelajaran di kelas.']],
                    ['no' => 4, 'indikator' => 'Fasilitator mengaitkan materi dengan tantangan nyata yang dihadapi guru dan konteks sekolah.', 'rubrik' => ['Materi disampaikan abstrak tanpa contoh konteks pembelajaran/sekolah.', 'Memberi contoh, tetapi kurang sesuai dengan kondisi atau mata pelajaran peserta.', 'Menggunakan kasus nyata yang relevan dengan jenjang, mata pelajaran, atau kondisi sekolah.', 'Mengajak peserta membawa kasusnya sendiri dan menjadikannya sumber belajar sepanjang sesi.']],
                    ['no' => 5, 'indikator' => 'Fasilitator menjelaskan prinsip pembelajaran mendalam secara runtut dan mudah dipahami.', 'rubrik' => ['Penjelasan tidak terstruktur atau terdapat kekeliruan konsep yang mendasar.', 'Menjelaskan istilah/prinsip secara umum, lebih banyak ceramah dan belum menghubungkan antarkonsep.', 'Menjelaskan prinsip secara runtut dengan contoh praktik pembelajaran yang relevan.', 'Membangun pemahaman melalui contoh, pertanyaan penghubung, dan perbandingan praktik; memastikan peserta dapat menjelaskan kembali maknanya.']],
                    ['no' => 6, 'indikator' => 'Fasilitator memodelkan pengalaman belajar yang mencerminkan pembelajaran mendalam.', 'rubrik' => ['Tidak memberi contoh atau model pembelajaran; hanya menyampaikan definisi.', 'Memberi contoh kegiatan, tetapi tidak menunjukkan bagaimana kegiatan membangun pemahaman, aplikasi, atau refleksi murid.', 'Memodelkan kegiatan yang menunjukkan keterlibatan aktif, pemaknaan, penerapan, dan refleksi.', 'Memodelkan secara utuh sambil mengungkapkan alasan keputusan mengajar (mengapa strategi dipilih dan bagaimana respons murid ditindaklanjuti).']],
                    ['no' => 7, 'indikator' => 'Fasilitator menjelaskan konsep dasar koding dan berpikir komputasional sesuai kebutuhan guru.', 'rubrik' => ['Tidak menjelaskan konsep dasar atau penjelasan membingungkan/tidak tepat.', 'Mengenalkan istilah seperti algoritma, pola, dekomposisi, atau debugging tanpa contoh yang cukup.', 'Menjelaskan konsep dengan contoh sederhana dan sesuai konteks pembelajaran.', 'Menghubungkan konsep secara runtut, menggunakan contoh lintas mata pelajaran, serta memeriksa pemahaman peserta melalui tugas/pertanyaan.']],
                    ['no' => 8, 'indikator' => 'Fasilitator memodelkan aktivitas koding secara bertahap, termasuk proses mencoba dan memperbaiki kesalahan.', 'rubrik' => ['Tidak ada demonstrasi praktik koding.', 'Demonstrasi dilakukan, tetapi langkah-langkah dan tujuan tiap langkah tidak dijelaskan.', 'Mendemonstrasikan langkah secara runtut, menjelaskan logika, dan menunjukkan cara menemukan serta memperbaiki kesalahan.', 'Memodelkan proses berpikir secara eksplisit, memberi ruang prediksi peserta, dan menunjukkan beberapa cara/solusi yang mungkin.']],
                    ['no' => 9, 'indikator' => 'Fasilitator menjelaskan peluang, keterbatasan, etika, dan penggunaan kecerdasan artifisial yang bertanggung jawab.', 'rubrik' => ['Mengabaikan aspek etika, keamanan, privasi, atau keterbatasan AI; atau menyampaikan klaim yang menyesatkan.', 'Menyebutkan risiko/etika secara sepintas tanpa contoh penerapan.', 'Menjelaskan manfaat, keterbatasan, verifikasi keluaran, privasi, bias, dan integritas akademik dengan contoh.', 'Mengajak peserta menilai kasus penggunaan AI secara kritis dan merumuskan prinsip penggunaan yang aman, etis, inklusif, serta sesuai tujuan belajar.']],
                    ['no' => 10, 'indikator' => 'Fasilitator mendemonstrasikan penggunaan perangkat/aplikasi digital atau AI dengan tujuan pedagogis yang jelas.', 'rubrik' => ['Demonstrasi tidak dilakukan atau hanya berfokus pada fitur tanpa tujuan pembelajaran.', 'Menunjukkan fitur dasar, tetapi belum menjelaskan kapan dan mengapa digunakan dalam pembelajaran.', 'Mendemonstrasikan alur penggunaan dan mengaitkannya dengan tujuan/aktivitas belajar murid.', 'Membandingkan pilihan alat, menjelaskan kelebihan-keterbatasan dan alternatif rendah teknologi, serta menekankan bahwa alat melayani tujuan pedagogis.']],
                    ['no' => 11, 'indikator' => 'Fasilitator memberi porsi waktu yang memadai bagi peserta untuk mencoba langsung.', 'rubrik' => ['Hampir seluruh sesi berupa paparan; peserta tidak memperoleh kesempatan praktik.', 'Praktik sangat singkat atau hanya dilakukan oleh beberapa peserta.', 'Sebagian besar peserta memperoleh waktu praktik yang cukup dengan instruksi yang jelas.', 'Praktik menjadi bagian utama sesi; fasilitator mengatur waktu, sumber daya, dan dukungan agar semua peserta mencoba secara mandiri/berkelompok.']],
                    ['no' => 12, 'indikator' => 'Fasilitator memberikan instruksi tugas praktik yang jelas, bertahap, dan berorientasi pada hasil.', 'rubrik' => ['Tugas tidak jelas; peserta tidak memahami apa yang harus dilakukan atau dihasilkan.', 'Instruksi disampaikan, tetapi kriteria keberhasilan atau tahapan kerja tidak jelas.', 'Instruksi, tahapan, waktu, dan hasil yang diharapkan dijelaskan dengan jelas.', 'Memastikan pemahaman instruksi, menyediakan contoh/kriteria keberhasilan, dan memberi ruang peserta mengklarifikasi atau merencanakan strategi.']],
                    ['no' => 13, 'indikator' => 'Fasilitator merancang praktik yang mengintegrasikan pembelajaran mendalam dengan koding dan/atau kecerdasan artifisial secara bermakna.', 'rubrik' => ['Praktik tidak terkait dengan tujuan belajar atau hanya menggunakan teknologi sebagai hiasan.', 'Ada penggunaan koding/AI, tetapi hubungan dengan proses berpikir dan tujuan pembelajaran belum jelas.', 'Praktik menghubungkan tujuan belajar, aktivitas bermakna, dan penggunaan koding/AI yang relevan.', 'Praktik menunjukkan integrasi yang kuat; peserta menimbang kesesuaian alat, proses berpikir murid, konteks, serta dampak/risikonya.']],
                    ['no' => 14, 'indikator' => 'Fasilitator mendorong kolaborasi dan pertukaran praktik antarguru.', 'rubrik' => ['Peserta bekerja sendiri tanpa kesempatan berbagi atau berdiskusi.', 'Diskusi kelompok dilakukan, tetapi tanpa tujuan/peran yang jelas atau didominasi peserta tertentu.', 'Diskusi memiliki tugas yang jelas; peserta saling berbagi ide dan memberi masukan.', 'Fasilitator memastikan kontribusi merata, memanfaatkan keragaman pengalaman, dan meminta kelompok membandingkan serta menyintesis praktik.']],
                    ['no' => 15, 'indikator' => 'Fasilitator memberikan pilihan atau penyesuaian aktivitas sesuai keragaman kemampuan dan kondisi peserta.', 'rubrik' => ['Menggunakan satu cara/tempo tanpa memperhatikan perbedaan kemampuan atau akses.', 'Mengakui perbedaan peserta, tetapi belum memberi dukungan atau alternatif konkret.', 'Memberi bantuan, pilihan tingkat tantangan, atau alternatif sesuai kebutuhan peserta.', 'Secara aktif memantau kebutuhan; menyediakan scaffolding dan tantangan lanjutan serta alternatif perangkat/koneksi atau aktivitas unplugged.']],
                    ['no' => 16, 'indikator' => 'Fasilitator memantau keterlibatan dan kemajuan belajar peserta selama praktik.', 'rubrik' => ['Tidak berkeliling/memantau; kesulitan peserta tidak terdeteksi.', 'Memantau secara sporadis dan lebih banyak membantu peserta yang meminta.', 'Secara berkala memantau proses, mengidentifikasi kesulitan, dan memberi bantuan yang relevan.', 'Menggunakan hasil pemantauan untuk menyesuaikan tempo/strategi dan memastikan tidak ada peserta tertinggal.']],
                    ['no' => 17, 'indikator' => 'Fasilitator menggunakan pertanyaan probing untuk menggali alasan dan cara berpikir peserta.', 'rubrik' => ['Tidak mengajukan pertanyaan atau hanya menanyakan apakah peserta sudah selesai.', 'Pertanyaan terbatas pada jawaban benar/salah atau instruksi teknis.', 'Mengajukan pertanyaan seperti “mengapa memilih cara ini?”, “apa yang terjadi jika…?” atau “bagaimana memeriksanya?”.', 'Menggunakan pertanyaan bertingkat untuk menggali asumsi, logika, alternatif, dampak, dan hubungan dengan praktik mengajar.']],
                    ['no' => 18, 'indikator' => 'Fasilitator merespons kesalahan atau kebingungan peserta secara konstruktif.', 'rubrik' => ['Menyalahkan, mempermalukan, atau langsung mengambil alih pekerjaan peserta.', 'Memberi jawaban/cara jadi tanpa membantu peserta memahami sumber kesulitan.', 'Memberi petunjuk atau pertanyaan penuntun agar peserta dapat memperbaiki sendiri.', 'Menjadikan kesalahan sebagai sumber belajar; membantu peserta menelusuri penyebab, menguji alternatif, dan merefleksikan proses debugging/pemecahan masalah.']],
                    ['no' => 19, 'indikator' => 'Fasilitator memberikan umpan balik yang spesifik, tepat waktu, dan dapat ditindaklanjuti.', 'rubrik' => ['Tidak memberi umpan balik atau hanya memberi penilaian umum.', 'Umpan balik berupa pujian/koreksi umum tanpa langkah perbaikan.', 'Umpan balik merujuk pada bukti pekerjaan dan menyebutkan langkah perbaikan yang jelas.', 'Umpan balik seimbang, dialogis, dan mendorong refleksi; peserta diberi kesempatan memperbaiki hasil berdasarkan umpan balik.']],
                    ['no' => 20, 'indikator' => 'Fasilitator menjaga akurasi konsep dan membantu peserta memeriksa keluaran koding/AI secara kritis.', 'rubrik' => ['Membiarkan miskonsepsi atau menerima keluaran alat/AI tanpa pemeriksaan.', 'Meluruskan kekeliruan, tetapi belum menjelaskan cara memverifikasi.', 'Memeriksa ketepatan konsep/kode/keluaran AI dan menunjukkan cara menguji atau memverifikasinya.', 'Secara konsisten mencontohkan verifikasi, menguji asumsi/hasil, mengenali bias atau kesalahan, dan mengajak peserta melakukan pemeriksaan mandiri.']],
                    ['no' => 21, 'indikator' => 'Fasilitator membimbing peserta menghasilkan rancangan penerapan di kelas.', 'rubrik' => ['Tidak ada produk/rencana penerapan yang dihasilkan peserta.', 'Peserta diminta membuat rencana umum tanpa panduan atau keterkaitan dengan kondisi kelas.', 'Membimbing peserta menyusun rancangan pembelajaran/aktivitas yang sesuai tujuan, murid, dan konteks sekolah.', 'Membimbing rancangan yang terukur dan realistis, termasuk tujuan, langkah, asesmen, kebutuhan alat, alternatif, serta aspek etika/keamanan AI.']],
                    ['no' => 22, 'indikator' => 'Fasilitator mengajak peserta menilai kualitas rancangan atau produk praktik berdasarkan kriteria yang jelas.', 'rubrik' => ['Tidak ada peninjauan atau kriteria kualitas.', 'Peninjauan dilakukan secara umum tanpa kriteria yang dipahami peserta.', 'Menggunakan kriteria/rubrik sederhana dan memberi kesempatan revisi.', 'Melibatkan penilaian diri, telaah sejawat, dan revisi berbasis bukti dengan fokus pada dampak terhadap belajar murid.']],
                    ['no' => 23, 'indikator' => 'Fasilitator memandu refleksi peserta tentang pembelajaran dan perubahan praktik yang akan dilakukan.', 'rubrik' => ['Tidak ada refleksi peserta.', 'Refleksi hanya berupa kesan umum atau pertanyaan “bagaimana perasaannya?”.', 'Mengajukan pertanyaan spesifik tentang hal yang dipelajari, tantangan, dan penerapannya.', 'Memfasilitasi refleksi mendalam tentang perubahan pemahaman, bukti belajar, hambatan, dan langkah nyata setelah pelatihan.']],
                    ['no' => 24, 'indikator' => 'Fasilitator menyepakati tindak lanjut dan cara memantau penerapan hasil pelatihan.', 'rubrik' => ['Tidak ada tindak lanjut.', 'Menyampaikan anjuran umum untuk menerapkan materi tanpa kesepakatan konkret.', 'Menyepakati langkah, waktu, atau bentuk berbagi praktik setelah pelatihan.', 'Menyusun tindak lanjut yang realistis dan terukur, termasuk dukungan/komunitas belajar, bukti penerapan, serta mekanisme umpan balik atau pendampingan.']],
                    ['no' => 25, 'indikator' => 'Fasilitator menutup sesi dengan merangkum pembelajaran dan mengapresiasi proses peserta.', 'rubrik' => ['Menutup sesi tanpa rangkuman atau apresiasi.', 'Merangkum sendiri dan memberi apresiasi umum.', 'Mengajak peserta menyampaikan poin penting dan mengapresiasi usaha/proses belajar.', 'Rangkuman dibangun bersama peserta, menghubungkan konsep dengan praktik, mengapresiasi kontribusi secara spesifik, dan menegaskan langkah berikutnya.']],
                ],
            ],
            3 => [
                'label' => 'LEVEL 3 – BEHAVIOR: Penerapan Hasil Pelatihan di Kelas',
                'deskripsi' => 'Observasi pembelajaran nyata: perilaku guru dan respons murid yang terlihat (catat contoh perilaku, kutipan, proporsi murid, atau alasan TD).',
                'tipe' => 'rubrik',
                'pakai_td' => true,
                'pakai_bukti' => true,
                'placeholder_bukti' => 'Catatan hasil observasi: contoh perilaku guru, kutipan, proporsi murid (<50%, 50–75%, >75%), atau alasan TD...',
                'badge' => 'background:#d1fae5;color:#047857',
                'bar' => '#059669',
                'row' => '#ecfdf5',
                'kelompok' => [
                    '1' => 'A. Praktik Pembelajaran Mendalam',
                    '7' => 'B. Praktik Koding dan Kecerdasan Artifisial',
                    '12' => 'C. Keterlibatan dan Pengelolaan',
                ],
                'indikator' => [
                    ['no' => 1, 'indikator' => 'Guru mengaitkan tujuan belajar dengan konteks dan pengalaman murid.', 'rubrik' => ['Langsung memberi materi tanpa tujuan/relevansi.', 'Tujuan disampaikan tetapi manfaat belum dipahami murid.', 'Tujuan dikaitkan dengan konteks/pengalaman murid.', 'Murid mengungkapkan tujuan/manfaat dengan bahasanya sendiri dan mengaitkannya dengan konteks nyata.']],
                    ['no' => 2, 'indikator' => 'Guru membangun suasana berkesadaran, aman, dan menghargai keberagaman.', 'rubrik' => ['Pendapat/kesalahan murid diabaikan atau direndahkan.', 'Ketertiban dijaga tetapi ruang aman belum konsisten.', 'Interaksi saling menghargai dan kesempatan berpartisipasi tersedia.', 'Murid saling menghargai, berani mencoba, dan kebutuhan beragam diakomodasi.']],
                    ['no' => 3, 'indikator' => 'Guru memfasilitasi pengalaman memahami konsep secara mendalam.', 'rubrik' => ['Guru dominan berceramah/memberi prosedur jadi.', 'Murid menerima penjelasan tetapi sedikit mengeksplorasi makna.', 'Pertanyaan, representasi, contoh, dan diskusi membangun pemahaman.', 'Murid menghubungkan konsep, menjelaskan alasan, menguji gagasan; guru menindaklanjuti respons.']],
                    ['no' => 4, 'indikator' => 'Guru memberi kesempatan mengaplikasikan pengetahuan pada konteks bermakna.', 'rubrik' => ['Tidak ada penerapan; hanya menyalin/menghafal.', 'Latihan rutin jauh dari konteks murid.', 'Murid menerapkan konsep pada masalah/konteks relevan.', 'Murid menerapkan pada konteks autentik, memilih strategi, dan menjelaskan hasil/manfaat.']],
                    ['no' => 5, 'indikator' => 'Guru memfasilitasi refleksi proses dan hasil belajar.', 'rubrik' => ['Tidak ada refleksi murid.', 'Guru merangkum sendiri atau hanya bertanya sudah paham.', 'Murid menyampaikan hal yang dipelajari/kesulitan.', 'Murid merefleksikan apa, bagaimana, untuk apa belajar dan menentukan langkah lanjutan.']],
                    ['no' => 6, 'indikator' => 'Guru menggunakan asesmen formatif dan umpan balik.', 'rubrik' => ['Tidak memeriksa pemahaman.', 'Pemeriksaan hanya di akhir atau umpan balik benar/salah.', 'Memeriksa pemahaman selama proses dan memberi umpan balik spesifik.', 'Menggunakan bukti respons/hasil kerja untuk menyesuaikan pembelajaran dan mendorong perbaikan mandiri.']],
                    ['no' => 7, 'indikator' => 'Guru mengembangkan berpikir komputasional.', 'rubrik' => ['Tidak ada aktivitas dekomposisi/pola/abstraksi/algoritma.', 'Aktivitas hanya mengikuti contoh tanpa memahami proses.', 'Murid mempraktikkan satu atau lebih unsur berpikir komputasional.', 'Murid mengurai masalah, mengenali pola, menyaring informasi, dan menyusun algoritma/solusi.']],
                    ['no' => 8, 'indikator' => 'Guru memfasilitasi aktivitas koding atau algoritma.', 'rubrik' => ['Tidak ada aktivitas padahal menjadi tujuan.', 'Murid mengikuti instruksi tetap tanpa menguji hasil.', 'Murid menyusun/mengikuti algoritma atau program sederhana dan menguji hasil.', 'Murid merancang, menguji, melakukan debugging, dan membandingkan beberapa solusi.']],
                    ['no' => 9, 'indikator' => 'Guru mengenalkan KA secara kritis.', 'rubrik' => ['KA tidak dibahas atau dianggap selalu benar.', 'Guru mendemonstrasikan alat tanpa menguji hasil.', 'Murid mencoba keluaran KA dan mendiskusikan manfaat/keterbatasan.', 'Murid memeriksa akurasi/bias dengan sumber lain dan menjelaskan kapan hasil perlu ditolak/diperbaiki.']],
                    ['no' => 10, 'indikator' => 'Guru membimbing penggunaan teknologi/KA secara etis dan aman.', 'rubrik' => ['Tidak ada arahan keamanan/etika.', 'Arahan umum tanpa penerapan.', 'Guru membahas privasi, keamanan, verifikasi, dan tanggung jawab.', 'Guru mengintegrasikan praktik aman dan murid menerapkannya dalam kegiatan.']],
                    ['no' => 11, 'indikator' => 'Guru menyediakan akses dan alternatif aktivitas KKA.', 'rubrik' => ['Sebagian murid tidak dapat berpartisipasi karena keterbatasan akses.', 'Alternatif tersedia tetapi tidak setara/terorganisasi.', 'Kerja berpasangan/kelompok atau unplugged memungkinkan partisipasi.', 'Semua murid memperoleh kesempatan bermakna melalui pilihan media/aktivitas aksesibel dan setara.']],
                    ['no' => 12, 'indikator' => 'Murid aktif, berkolaborasi, dan mengomunikasikan gagasan.', 'rubrik' => ['Kurang dari separuh murid terlibat; kegiatan didominasi guru.', 'Sebagian murid aktif tetapi peran belum merata.', '50–75% murid aktif berdiskusi, mencoba, dan menyampaikan gagasan.', 'Lebih dari 75% murid aktif, berbagi peran, memberi umpan balik, dan mengomunikasikan hasil.']],
                    ['no' => 13, 'indikator' => 'Guru mengakomodasi perbedaan kesiapan, minat, dan kebutuhan.', 'rubrik' => ['Semua murid mendapat tugas/dukungan sama tanpa pertimbangan.', 'Bantuan hanya diberikan jika diminta.', 'Guru memberi dukungan/tantangan berbeda kepada kelompok tertentu.', 'Guru menyesuaikan tugas, media, tempo, atau dukungan berdasarkan bukti kebutuhan.']],
                    ['no' => 14, 'indikator' => 'Guru mengelola sumber belajar dan waktu PM-KKA.', 'rubrik' => ['Waktu/sumber tidak dikelola sehingga tujuan tidak tercapai.', 'Sebagian kegiatan berjalan tetapi kendala/waktu tidak tertangani.', 'Waktu dan sumber dikelola sehingga sebagian besar aktivitas tercapai.', 'Guru mengantisipasi kendala perangkat/internet dan menjaga waktu praktik serta refleksi.']],
                    ['no' => 15, 'indikator' => 'Guru mengumpulkan bukti belajar dan menutup dengan penguatan.', 'rubrik' => ['Tidak ada pemeriksaan hasil atau penutup.', 'Hasil diperiksa umum; penutup rangkuman guru.', 'Guru meninjau produk/respons dan menegaskan konsep/keterampilan utama.', 'Guru dan murid menilai bukti terhadap kriteria, meluruskan miskonsepsi, dan menyepakati tindak lanjut.']],
                ],
            ],
            4 => [
                'label' => 'LEVEL 4 – RESULTS: Dampak pada Guru, Murid, dan Sekolah',
                'deskripsi' => 'Evaluasi dampak setelah penerapan: gunakan data pembanding awal–akhir, perangkat ajar, portofolio, hasil asesmen, dokumentasi KKG, serta verifikasi kepala sekolah/pengawas.',
                'tipe' => 'rubrik',
                'pakai_td' => true,
                'pakai_bukti' => true,
                'placeholder_bukti' => 'Bukti terlampir: perangkat ajar, portofolio, asesmen sebelum-sesudah, dokumentasi KKG, verifikasi kepsek/pengawas, atau alasan TD...',
                'badge' => 'background:#fef3c7;color:#b45309',
                'bar' => '#d97706',
                'row' => '#fffbeb',
                'kelompok' => [
                    '1' => 'A. Keberlanjutan Praktik Guru',
                    '5' => 'B. Perubahan pada Murid – dibandingkan kondisi awal',
                    '9' => 'C. Dukungan dan Budaya Sekolah',
                ],
                'indikator' => [
                    ['no' => 1, 'indikator' => 'Guru menerapkan prinsip dan pengalaman belajar PM setelah pelatihan.', 'rubrik' => ['Belum menerapkan PM.', 'Menerapkan unsur PM satu kali/terbatas.', 'Menerapkan PM pada 2–3 pertemuan dan mendokumentasikannya.', 'Menerapkan PM 4 kali atau lebih secara konsisten dan memperbaiki praktik berdasarkan refleksi.']],
                    ['no' => 2, 'indikator' => 'Guru mengintegrasikan KKA dalam pembelajaran sesuai fase.', 'rubrik' => ['Belum menerapkan KKA atau tidak sesuai tujuan/jenjang.', 'Menerapkan satu aktivitas terbatas dengan menyalin contoh.', 'Merancang dan menerapkan aktivitas KKA sesuai konteks kelas.', 'Mengembangkan variasi KKA, termasuk unplugged bila relevan, dan mendokumentasikan hasil.']],
                    ['no' => 3, 'indikator' => 'Guru mengembangkan dan memperbaiki perangkat ajar PM-KKA.', 'rubrik' => ['Tidak menyusun perangkat PM-KKA.', 'Menyalin contoh pelatihan dengan sedikit/tanpa penyesuaian.', 'Menyusun/menyesuaikan perangkat sesuai kebutuhan murid.', 'Mengembangkan perangkat topik baru berbasis asesmen/refleksi dan membagikan hasil perbaikan.']],
                    ['no' => 4, 'indikator' => 'Guru berbagi praktik melalui KKG/komunitas belajar.', 'rubrik' => ['Tidak berbagi/berkolaborasi.', 'Berbagi informal tanpa produk/tindak lanjut.', 'Berbagi perangkat/pengalaman dalam forum KKG.', 'Memfasilitasi berbagi, demonstrasi/kelas terbuka, atau pendampingan sejawat berkala.']],
                    ['no' => 5, 'indikator' => 'Peningkatan pemahaman dan penerapan konsep pada konteks bermakna.', 'rubrik' => ['Tidak tampak peningkatan berdasarkan bukti.', 'Kurang dari 50% murid meningkat.', '50–75% murid meningkat.', 'Lebih dari 75% murid meningkat berdasarkan asesmen/produk sebelum-sesudah.']],
                    ['no' => 6, 'indikator' => 'Peningkatan berpikir komputasional dan penyusunan algoritma.', 'rubrik' => ['Tidak tampak peningkatan.', 'Kurang dari 50% murid meningkat pada satu aspek.', '50–75% murid meningkat pada satu atau lebih aspek.', 'Lebih dari 75% murid meningkat dan mampu menjelaskan proses berpikirnya.']],
                    ['no' => 7, 'indikator' => 'Peningkatan literasi kritis terhadap kecerdasan artifisial.', 'rubrik' => ['Murid belum dapat memeriksa keluaran KA.', 'Kurang dari 50% mulai memeriksa/mempertanyakan keluaran KA.', '50–75% mampu memeriksa akurasi, manfaat, atau keterbatasan KA.', 'Lebih dari 75% mampu mengevaluasi keluaran, memeriksa sumber, dan mengenali risiko/bias sesuai usia.']],
                    ['no' => 8, 'indikator' => 'Peningkatan partisipasi, kolaborasi, kreativitas, dan refleksi murid.', 'rubrik' => ['Tidak tampak perubahan.', 'Kurang dari 50% menunjukkan perubahan positif.', '50–75% lebih aktif, berkolaborasi, berkarya, atau berefleksi.', 'Lebih dari 75% menunjukkan perubahan konsisten didukung observasi/portofolio.']],
                    ['no' => 9, 'indikator' => 'Sekolah menyediakan dukungan keberlanjutan PM-KKA.', 'rubrik' => ['Tidak ada dukungan/tindak lanjut.', 'Dukungan insidental dan tidak terjadwal.', 'Ada jadwal, akses sumber/perangkat, atau pendampingan.', 'Dukungan terencana dan berkelanjutan termasuk akses, pengembangan kompetensi, dan pemantauan.']],
                    ['no' => 10, 'indikator' => 'KKG/komunitas belajar melakukan refleksi dan berbagi praktik PM-KKA.', 'rubrik' => ['Tidak ada diskusi/refleksi.', 'Satu kali diskusi tanpa dokumentasi/tindak lanjut.', 'Pertemuan berkala dengan dokumentasi perangkat/refleksi/hasil praktik.', 'Pertemuan rutin menghasilkan perbaikan perangkat, observasi sejawat, diseminasi, dan tindak lanjut.']],
                    ['no' => 11, 'indikator' => 'Praktik PM-KKA meluas ke guru lain dan budaya sekolah.', 'rubrik' => ['Hanya guru peserta yang menerapkan tanpa rencana perluasan.', 'Guru lain baru tertarik/meniru secara terbatas.', 'Sedikitnya satu guru lain menerapkan dengan dukungan komunitas belajar.', 'Lebih dari separuh guru sasaran menerapkan dan tampak pada perangkat, supervisi, atau kegiatan sekolah.']],
                ],
            ],
        ];
    }

    public static function strukturPertanyaanTerbuka(): array
    {
        return [
            [
                'key' => '1',
                'no' => '1.',
                'pertanyaan' => 'Bagaimana pengalaman Anda selama mengikuti Pelatihan Pembelajaran Mendalam (PM) dan Koding dan Kecerdasan Artifisial (KKA)?',
            ],
            [
                'key' => '2',
                'no' => '2.',
                'pertanyaan' => 'Apa pengetahuan, pengalaman, atau wawasan baru yang Anda peroleh setelah mengikuti pelatihan PM dan KKA?',
            ],
            [
                'key' => '3',
                'no' => '3.',
                'pertanyaan' => 'Bagaimana perubahan pemahaman Anda mengenai konsep dan prinsip Pembelajaran Mendalam setelah mengikuti pelatihan? Jelaskan bagian yang paling bermakna bagi Anda!',
            ],
            [
                'key' => '4',
                'no' => '4.',
                'pertanyaan' => 'Perubahan apa yang Anda amati pada peserta didik setelah Anda menerapkan hasil pelatihan PM dan KKA dalam pembelajaran?',
                'sub' => [
                    'a' => 'a. Keterlibatan dan keaktifan peserta didik.',
                    'b' => 'b. Motivasi dan rasa percaya diri dalam belajar.',
                    'c' => 'c. Kemampuan memahami konsep dan menghubungkan pengetahuan dengan kehidupan nyata.',
                    'd' => 'd. Kemampuan berpikir kritis, kreatif, dan memecahkan masalah.',
                    'e' => 'e. Kemampuan berpikir komputasional dan menyusun langkah-langkah penyelesaian masalah.',
                    'f' => 'f. Kemampuan berkolaborasi dan berkomunikasi.',
                ],
            ],
            [
                'key' => '5',
                'no' => '5.',
                'pertanyaan' => 'Bagaimana Anda memanfaatkan teknologi digital dan/atau kecerdasan artifisial dalam pembelajaran? Berikan contoh penggunaannya serta manfaat yang dirasakan!',
            ],
            [
                'key' => '6',
                'no' => '6.',
                'pertanyaan' => 'Kendala apa saja yang Anda alami ketika menerapkan hasil pelatihan PM dan KKA di sekolah? Bagaimana upaya Anda mengatasi kendala tersebut?',
            ],
            [
                'key' => '7',
                'no' => '7.',
                'pertanyaan' => 'Apa rencana tindak lanjut yang akan Anda lakukan untuk mengembangkan dan meningkatkan kualitas penerapan PM dan KKA dalam pembelajaran secara berkelanjutan?',
            ],
            [
                'key' => '8',
                'no' => '8.',
                'pertanyaan' => 'Apa saran dan masukan Anda untuk meningkatkan kualitas pelaksanaan pelatihan PM dan KKA pada masa mendatang?',
            ],
        ];
    }
}