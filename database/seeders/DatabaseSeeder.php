<?php

namespace Database\Seeders;

use App\Models\ActionItem;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Aspiration;
use App\Models\AspirationCategory;
use App\Models\Decision;
use App\Models\Meeting;
use App\Models\MeetingAgenda;
use App\Models\ProgressUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Administrator (Pengurus Banjar)
        $admin = User::create([
            'name' => 'I Made Wijaya',
            'email' => 'admin@esangkep.test',
            'password' => Hash::make('password'),
            'phone' => '081236110001',
            'address' => 'Banjar Dinas Pande, Jl. Raya Sangkep No. 1',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        // 2. Krama Banjar (12 anggota)
        $kramaMain = User::create([
            'name' => 'Ni Luh Putu Sari Dewi',
            'email' => 'krama@esangkep.test',
            'password' => Hash::make('password'),
            'phone' => '081236110002',
            'address' => 'Gang Melati No. 4, Banjar Pande',
            'role' => User::ROLE_KRAMA,
            'is_active' => true,
        ]);

        $kramaData = [
            ['I Wayan Sudarma', 'wayan.sudarma@esangkep.test', '081236110003', 'Jl. Kamboja No. 12, Banjar Pande'],
            ['I Nyoman Ardana', 'nyoman.ardana@esangkep.test', '081236110004', 'Gang Kenanga No. 7, Banjar Pande'],
            ['Ni Ketut Ayu Lestari', 'ketut.ayu@esangkep.test', '081236110005', 'Jl. Raya Sangkep No. 18, Banjar Pande'],
            ['I Ketut Suartana', 'ketut.suartana@esangkep.test', '081236110006', 'Gang Cempaka No. 3, Banjar Pande'],
            ['Ni Made Sri Wahyuni', 'made.sri@esangkep.test', '081236110007', 'Jl. Jepun No. 9, Banjar Pande'],
            ['I Putu Agus Mahendra', 'putu.agus@esangkep.test', '081236110008', 'Gang Sandat No. 15, Banjar Pande'],
            ['I Gede Dharma Putra', 'gede.dharma@esangkep.test', '081236110009', 'Jl. Anggrek No. 21, Banjar Pande'],
            ['Ni Wayan Sutini', 'wayan.sutini@esangkep.test', '081236110010', 'Gang Teratai No. 6, Banjar Pande'],
            ['I Komang Adi Pratama', 'komang.adi@esangkep.test', '081236110011', 'Jl. Merpati No. 14, Banjar Pande'],
            ['Ni Kadek Ratna Dewi', 'kadek.ratna@esangkep.test', '081236110012', 'Gang Flamboyan No. 2, Banjar Pande'],
            ['I Made Darmawan', 'made.darmawan@esangkep.test', '081236110013', 'Jl. Mawar No. 8, Banjar Pande'],
        ];

        $kramas = [$kramaMain];
        foreach ($kramaData as [$name, $email, $phone, $address]) {
            $kramas[] = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'phone' => $phone,
                'address' => $address,
                'role' => User::ROLE_KRAMA,
                'is_active' => true,
            ]);
        }

        // 3. Kategori Aspirasi
        $categories = [
            'Kegiatan Kemasyarakatan' => 'Usulan kegiatan gotong royong, kepemudaan, PKK, dan aktivitas warga banjar.',
            'Sosial Kemasyarakatan' => 'Bantuan sosial, suka-duka, kesehatan warga, dan solidaritas antar krama.',
            'Infrastruktur' => 'Perbaikan jalan gang, drainase, penerangan jalan, dan fasilitas Bale Banjar.',
            'Kegiatan Adat & Budaya' => 'Pelaksanaan piodalan, upacara adat, pelestarian seni, dan tradisi banjar.',
            'Lingkungan & Kebersihan' => 'Pengelolaan sampah, bank sampah, penghijauan, dan kebersihan lingkungan.',
            'Pelayanan Warga' => 'Administrasi kependudukan, surat pengantar banjar, dan layanan informasi.',
            'Lainnya' => 'Aspirasi umum di luar kategori utama yang tetap relevan bagi banjar.',
        ];

        $catModels = [];
        foreach ($categories as $name => $desc) {
            $catModels[$name] = AspirationCategory::create([
                'name' => $name,
                'description' => $desc,
            ]);
        }

        // 4. Agenda Sangkep (6 rapat)
        $meeting1 = Meeting::create([
            'title' => 'Sangkep Rutin Sasih Kasanga',
            'description' => 'Sangkep rutin bulanan membahas evaluasi program kebersihan lingkungan, perbaikan drainase Gang Melati, dan persiapan hari raya.',
            'meeting_date' => now()->subDays(35)->toDateString(),
            'start_time' => '18:30:00',
            'location' => 'Bale Banjar Pande',
            'meeting_type' => Meeting::TYPE_REGULAR,
            'status' => Meeting::STATUS_COMPLETED,
            'visibility' => Meeting::VISIBILITY_PUBLISHED,
            'minutes_summary' => 'Sangkep dihadiri oleh 84 kepala keluarga krama banjar. Pembahasan berjalan tertib dengan musyawarah mufakat mengenai perbaikan drainase, jadwal gotong royong, serta penataan parkir di area Bale Banjar.',
            'minutes_points' => "- Normalisasi saluran drainase di Gang Melati sepanjang 120 meter perlu segera dikerjakan sebelum puncak musim hujan.\n- Pembentukan tim kerja bank sampah berbasis tempekan.\n- Penambahan 6 titik lampu penerangan jalan tenaga surya di jalur akses timur.",
            'minutes_conclusions' => 'Seluruh krama menyepakati pelaksanaan gotong royong bertahap setiap Minggu pagi serta alokasi dana kas banjar untuk pengadaan material drainase dan lampu jalan.',
            'created_by' => $admin->id,
        ]);

        $meeting2 = Meeting::create([
            'title' => 'Sangkep Khusus Persiapan Piodalan Pura Banjar',
            'description' => 'Koordinasi panitia karya, pembagian ayah-ayahan krama lanang-istri, dan persiapan sarana upacara.',
            'meeting_date' => now()->subDays(18)->toDateString(),
            'start_time' => '19:00:00',
            'location' => 'Wantilan Pura Banjar Pande',
            'meeting_type' => Meeting::TYPE_SPECIAL,
            'status' => Meeting::STATUS_COMPLETED,
            'visibility' => Meeting::VISIBILITY_PUBLISHED,
            'minutes_summary' => 'Rapat koordinasi khusus persiapan Piodalan menetapkan susunan panitia karya serta jadwal ngayah per tempekan.',
            'minutes_points' => "- Penataan tempat parkir tamu dan pemedek di sisi selatan wantilan.\n- Pengadaan perlengkapan suara (sound system) dan tenda upacara.\n- Koordinasi konsumsi ngayah oleh ibu-ibu PKK Banjar.",
            'minutes_conclusions' => 'Panitia karya mulai bertugas H-7 dengan evaluasi harian bersama Kelian Banjar.',
            'created_by' => $admin->id,
        ]);

        $meeting3 = Meeting::create([
            'title' => 'Koordinasi Sosial & Posyandu Lansia',
            'description' => 'Pertemuan pengurus sosial bersama kader posyandu terkait jadwal pemeriksaan kesehatan lansia dan santunan krama kurang mampu.',
            'meeting_date' => now()->subDays(7)->toDateString(),
            'start_time' => '16:00:00',
            'location' => 'Ruang Rapat Bale Banjar',
            'meeting_type' => Meeting::TYPE_SOCIAL,
            'status' => Meeting::STATUS_COMPLETED,
            'visibility' => Meeting::VISIBILITY_PUBLISHED,
            'minutes_summary' => 'Disepakati jadwal pemeriksaan kesehatan lansia setiap Sabtu minggu kedua serta pemutakhiran data krama penerima bantuan sosial.',
            'minutes_points' => "- Pendataan ulang 14 warga lansia yang membutuhkan pendampingan.\n- Kerja sama dengan Puskesmas setempat untuk layanan cek kesehatan gratis.",
            'minutes_conclusions' => 'Program Posyandu Lansia dimulai bulan ini dengan koordinator kader PKK.',
            'created_by' => $admin->id,
        ]);

        $meeting4 = Meeting::create([
            'title' => 'Sangkep Rutin Bulan Ini: Evaluasi Triwulan & Pengelolaan Sampah',
            'description' => 'Membahas tindak lanjut keputusan triwulan sebelumnya, usulan bank sampah, serta pemeliharaan fasilitas olahraga Sekaa Teruna.',
            'meeting_date' => now()->addDays(5)->toDateString(),
            'start_time' => '18:30:00',
            'location' => 'Bale Banjar Pande',
            'meeting_type' => Meeting::TYPE_REGULAR,
            'status' => Meeting::STATUS_UPCOMING,
            'visibility' => Meeting::VISIBILITY_PUBLISHED,
            'created_by' => $admin->id,
        ]);

        $meeting5 = Meeting::create([
            'title' => 'Pertemuan Warga Tempekan Timur: Penataan Jalan Gang',
            'description' => 'Musyawarah khusus warga Tempekan Timur mengenai perbaikan paving jalan gang dan penertiban parkir kendaraan.',
            'meeting_date' => now()->addDays(12)->toDateString(),
            'start_time' => '19:00:00',
            'location' => 'Bale Banjar Pande',
            'meeting_type' => Meeting::TYPE_COMMUNITY,
            'status' => Meeting::STATUS_UPCOMING,
            'visibility' => Meeting::VISIBILITY_PUBLISHED,
            'created_by' => $admin->id,
        ]);

        $meeting6 = Meeting::create([
            'title' => 'Rapat Internal Pengurus & Bendahara Banjar',
            'description' => 'Rekonsiliasi laporan kas rutin dan persiapan dokumen pertanggungjawaban.',
            'meeting_date' => now()->addDays(16)->toDateString(),
            'start_time' => '19:30:00',
            'location' => 'Kantor Sekretariat Banjar',
            'meeting_type' => Meeting::TYPE_SPECIAL,
            'status' => Meeting::STATUS_UPCOMING,
            'visibility' => Meeting::VISIBILITY_INTERNAL,
            'created_by' => $admin->id,
        ]);

        // 5. Aspirasi Warga (16 aspirasi)
        $aspirationsSpec = [
            [
                'user' => $kramas[0],
                'cat' => 'Infrastruktur',
                'title' => 'Perbaikan Saluran Drainase di Gang Melati',
                'desc' => 'Saat hujan deras air sering meluap ke badan jalan karena saluran tertutup sedimen dan beberapa penutup beton retak.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_COMPLETED,
                'feedback' => 'Usulan telah dibahas pada Sangkep Rutin dan sudah masuk tahap pelaksanaan perbaikan.',
                'meeting' => $meeting1,
            ],
            [
                'user' => $kramas[1],
                'cat' => 'Lingkungan & Kebersihan',
                'title' => 'Pengadaan Tempat Pemilahan Sampah Organik & Anorganik',
                'desc' => 'Mengusulkan pengadaan tempat sampah terpilah di 4 titik strategis banjar agar warga terbiasa memilah sampah dari rumah.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_SCHEDULED,
                'feedback' => 'Diterima dan dijadwalkan untuk dibahas pada Sangkep Rutin bulan ini.',
                'meeting' => $meeting4,
            ],
            [
                'user' => $kramas[2],
                'cat' => 'Infrastruktur',
                'title' => 'Penambahan Lampu Penerangan Jalan di Gang Kenanga',
                'desc' => 'Bagian ujung timur Gang Kenanga masih gelap pada malam hari sehingga berisiko bagi warga yang pulang kerja malam.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_COMPLETED,
                'feedback' => 'Sudah disetujui dan dipasang 6 titik lampu tenaga surya.',
                'meeting' => $meeting1,
            ],
            [
                'user' => $kramas[3],
                'cat' => 'Sosial Kemasyarakatan',
                'title' => 'Jadwal Rutin Pemeriksaan Kesehatan Lansia di Bale Banjar',
                'desc' => 'Banyak warga lansia yang kesulitan ke puskesmas. Akan sangat membantu jika diadakan posyandu lansia sebulan sekali.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_COMPLETED,
                'feedback' => 'Telah dibahas pada Rapat Koordinasi Sosial dan mulai berjalan bulan ini.',
                'meeting' => $meeting3,
            ],
            [
                'user' => $kramas[4],
                'cat' => 'Kegiatan Adat & Budaya',
                'title' => 'Pelatihan Tabuh & Tari Tradisional untuk Anak-Anak Banjar',
                'desc' => 'Untuk menjaga regenerasi seni budaya Bali, kami mengusulkan latihan rutin gamelan dan tari setiap akhir pekan.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_ACCEPTED,
                'feedback' => 'Usulan sangat positif. Pengurus sedang berkoordinasi dengan Sekaa Gong.',
                'meeting' => null,
            ],
            [
                'user' => $kramas[5],
                'cat' => 'Kegiatan Kemasyarakatan',
                'title' => 'Perbaikan Lapangan Voli Sekaa Teruna',
                'desc' => 'Garis lapangan sudah pudar dan net perlu diganti agar kegiatan olahraga pemuda banjar tetap aktif.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_SCHEDULED,
                'feedback' => 'Masuk agenda Sangkep Rutin bulan ini untuk persetujuan anggaran.',
                'meeting' => $meeting4,
            ],
            [
                'user' => $kramas[0],
                'cat' => 'Pelayanan Warga',
                'title' => 'Digitalisasi Formulir Pengantar Administrasi Banjar',
                'desc' => 'Mohon disediakan format surat pengantar yang bisa diunduh terlebih dahulu agar pengurusan di sekretariat lebih cepat.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_UNDER_REVIEW,
                'feedback' => 'Sedang dikaji oleh Sekretaris Banjar terkait format standar dokumen.',
                'meeting' => null,
            ],
            [
                'user' => $kramas[6],
                'cat' => 'Infrastruktur',
                'title' => 'Perbaikan Paving Jalan Gang Cempaka yang Amblas',
                'desc' => 'Beberapa meter paving di depan rumah nomor 5 amblas akibat dilewati truk material proyek.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_SCHEDULED,
                'feedback' => 'Dijadwalkan dalam musyawarah warga Tempekan Timur.',
                'meeting' => $meeting5,
            ],
            [
                'user' => $kramas[7],
                'cat' => 'Lingkungan & Kebersihan',
                'title' => 'Kerja Bakti Pembersihan Telajakan dan Tanaman Liar',
                'desc' => 'Beberapa pohon di tepi jalan utama dahannya sudah menutupi rambu dan kabel. Perlu pemangkasan bersama.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_ACCEPTED,
                'feedback' => 'Diterima, akan dimasukkan ke jadwal gotong royong Minggu depan.',
                'meeting' => null,
            ],
            [
                'user' => $kramas[8],
                'cat' => 'Sosial Kemasyarakatan',
                'title' => 'Pembaruan Data Krama Pendatang di Wilayah Banjar',
                'desc' => 'Banyak penghuni kos baru di jalan utama yang belum terdata di buku register banjar.',
                'vis' => 'private',
                'status' => Aspiration::STATUS_UNDER_REVIEW,
                'feedback' => 'Terima kasih atas laporannya. Tim pecalang dan kelian tempekan akan melakukan pendataan.',
                'meeting' => null,
            ],
            [
                'user' => $kramas[9],
                'cat' => 'Kegiatan Kemasyarakatan',
                'title' => 'Pelatihan Pengolahan Kompos Rumah Tangga untuk PKK',
                'desc' => 'Sampah daun dan sisa canang dapat diolah menjadi kompos jika ibu-ibu PKK dibekali pelatihan.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_SUBMITTED,
                'feedback' => null,
                'meeting' => null,
            ],
            [
                'user' => $kramas[10],
                'cat' => 'Lainnya',
                'title' => 'Pengadaan Papan Informasi Jadwal Kegiatan di Depan Bale Banjar',
                'desc' => 'Selain aplikasi E-Sangkep, warga sepuh juga terbantu jika ada papan pengumuman fisik yang diperbarui rutin.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_SUBMITTED,
                'feedback' => null,
                'meeting' => null,
            ],
            [
                'user' => $kramas[0],
                'cat' => 'Lingkungan & Kebersihan',
                'title' => 'Penertiban Jam Pembuangan Sampah di TPS Sementara',
                'desc' => 'Mohon sosialisasi ulang jam pembuangan sampah agar tidak menumpuk di siang hari.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_SUBMITTED,
                'feedback' => null,
                'meeting' => null,
            ],
            [
                'user' => $kramas[11],
                'cat' => 'Infrastruktur',
                'title' => 'Penambahan Kanopi Parkir Sepeda Motor di Sisi Barat Bale Banjar',
                'desc' => 'Saat sangkep hujan, kendaraan warga sering kehujanan karena area parkir belum berkanopi.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_REJECTED,
                'feedback' => 'Saat ini prioritas anggaran masih difokuskan pada perbaikan drainase dan penerangan jalan. Akan dipertimbangkan tahun depan.',
                'meeting' => null,
            ],
            [
                'user' => $kramas[2],
                'cat' => 'Kegiatan Adat & Budaya',
                'title' => 'Pengadaan Seragam Adat Sederhana untuk Tim Pecalang',
                'desc' => 'Beberapa perlengkapan pecalang sudah usang dan perlu peremajaan sebelum karya besar.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_COMPLETED,
                'feedback' => 'Sudah disetujui pada Sangkep Persiapan Piodalan.',
                'meeting' => $meeting2,
            ],
            [
                'user' => $kramas[4],
                'cat' => 'Pelayanan Warga',
                'title' => 'Jadwal Piket Sekretariat Banjar di Akhir Pekan',
                'desc' => 'Warga yang bekerja di hari kerja terkadang butuh layanan administrasi di hari Sabtu pagi.',
                'vis' => 'public',
                'status' => Aspiration::STATUS_UNDER_REVIEW,
                'feedback' => 'Sedang disusun jadwal piket bergilir pengurus.',
                'meeting' => null,
            ],
        ];

        $aspirationModels = [];
        foreach ($aspirationsSpec as $index => $item) {
            $aspirationModels[] = Aspiration::create([
                'user_id' => $item['user']->id,
                'category_id' => $catModels[$item['cat']]->id,
                'title' => $item['title'],
                'description' => $item['desc'],
                'visibility' => $item['vis'],
                'status' => $item['status'],
                'admin_feedback' => $item['feedback'],
                'meeting_id' => $item['meeting']?->id,
                'reviewed_by' => $item['feedback'] ? $admin->id : null,
                'reviewed_at' => $item['feedback'] ? now()->subDays(rand(2, 20)) : null,
                'created_at' => now()->subDays(40 - $index * 2),
            ]);
        }

        // 6. Agenda Sangkep
        MeetingAgenda::create([
            'meeting_id' => $meeting1->id,
            'aspiration_id' => $aspirationModels[0]->id,
            'title' => 'Pembahasan Perbaikan Saluran Drainase Gang Melati',
            'description' => 'Meninjau titik penyumbatan dan kebutuhan material beton penutup saluran.',
            'sort_order' => 1,
        ]);
        MeetingAgenda::create([
            'meeting_id' => $meeting1->id,
            'aspiration_id' => $aspirationModels[2]->id,
            'title' => 'Penambahan Penerangan Jalan Gang Kenanga',
            'description' => 'Penentuan 6 titik pemasangan lampu jalan tenaga surya.',
            'sort_order' => 2,
        ]);
        MeetingAgenda::create([
            'meeting_id' => $meeting2->id,
            'aspiration_id' => $aspirationModels[14]->id,
            'title' => 'Kesiapan Pecalang & Pengaturan Parkir Piodalan',
            'description' => 'Pembagian tugas pengamanan dan peremajaan perlengkapan pecalang.',
            'sort_order' => 1,
        ]);
        MeetingAgenda::create([
            'meeting_id' => $meeting3->id,
            'aspiration_id' => $aspirationModels[3]->id,
            'title' => 'Pelaksanaan Posyandu Lansia Bulanan',
            'description' => 'Koordinasi jadwal kader PKK dan dukungan Puskesmas.',
            'sort_order' => 1,
        ]);
        MeetingAgenda::create([
            'meeting_id' => $meeting4->id,
            'aspiration_id' => $aspirationModels[1]->id,
            'title' => 'Program Bank Sampah & Tempat Sampah Terpilah',
            'description' => 'Menentukan lokasi penempatan 4 set tempat sampah terpilah dan petugas pengangkut.',
            'sort_order' => 1,
        ]);
        MeetingAgenda::create([
            'meeting_id' => $meeting4->id,
            'aspiration_id' => $aspirationModels[5]->id,
            'title' => 'Renovasi Ringan Lapangan Voli Sekaa Teruna',
            'description' => 'Pembahasan RAB pengecatan garis dan pengadaan net baru.',
            'sort_order' => 2,
        ]);
        MeetingAgenda::create([
            'meeting_id' => $meeting5->id,
            'aspiration_id' => $aspirationModels[7]->id,
            'title' => 'Perbaikan Paving Gang Cempaka',
            'description' => 'Evaluasi kerusakan paving akibat kendaraan berat dan rencana perbaikan.',
            'sort_order' => 1,
        ]);

        // 7. Keputusan Bersama (10 keputusan) + Tindak Lanjut + Riwayat Progres
        $decisionsSpec = [
            [
                'meeting' => $meeting1,
                'title' => 'Normalisasi & Perbaikan Drainase Gang Melati',
                'desc' => 'Melaksanakan pengerukan sedimen sepanjang 120 meter serta penggantian 12 unit tutup beton drainase yang rusak.',
                'date' => now()->subDays(34)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[1],
                'target' => now()->subDays(5)->toDateString(),
                'items' => [
                    ['Pengadaan material semen, pasir, dan besi tulangan', $kramas[1], -30, -20, 100, ActionItem::STATUS_COMPLETED],
                    ['Pengerukan sedimen saluran oleh tim gotong royong', $kramas[4], -25, -15, 100, ActionItem::STATUS_COMPLETED],
                    ['Pemasangan tutup beton baru di 12 titik', $kramas[1], -14, -5, 100, ActionItem::STATUS_COMPLETED],
                ],
            ],
            [
                'meeting' => $meeting1,
                'title' => 'Pemasangan 6 Titik Lampu Jalan Tenaga Surya Gang Kenanga',
                'desc' => 'Memasang 6 unit lampu penerangan jalan tenaga surya di titik rawan gelap wilayah timur.',
                'date' => now()->subDays(34)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[2],
                'target' => now()->addDays(10)->toDateString(),
                'items' => [
                    ['Survei titik tiang dan pengadaan 6 unit lampu PJU', $kramas[2], -28, -10, 100, ActionItem::STATUS_COMPLETED],
                    ['Pemasangan tiang dan instalasi panel surya', $kramas[6], -9, 10, 75, ActionItem::STATUS_IN_PROGRESS],
                ],
            ],
            [
                'meeting' => $meeting1,
                'title' => 'Pembentukan Tim Pengelola Bank Sampah Banjar',
                'desc' => 'Membentuk tim kerja beranggotakan perwakilan 4 tempekan untuk mengelola pemilahan sampah anorganik.',
                'date' => now()->subDays(34)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[0],
                'target' => now()->addDays(14)->toDateString(),
                'items' => [
                    ['Penyusunan daftar pengurus dan jadwal penimbangan', $kramas[0], -20, 5, 80, ActionItem::STATUS_IN_PROGRESS],
                    ['Sosialisasi ke rumah tangga di 4 tempekan', $kramas[5], -10, 14, 40, ActionItem::STATUS_IN_PROGRESS],
                ],
            ],
            [
                'meeting' => $meeting2,
                'title' => 'Penataan Area Parkir & Pengamanan Piodalan Pura Banjar',
                'desc' => 'Mengatur arus keluar-masuk kendaraan pemedek dan menugaskan tim pecalang secara bergilir.',
                'date' => now()->subDays(17)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[3],
                'target' => now()->subDays(2)->toDateString(),
                'items' => [
                    ['Pemasangan rambu petunjuk arah parkir sementara', $kramas[3], -15, -5, 100, ActionItem::STATUS_COMPLETED],
                    ['Pengadaan rompi & kelengkapan tugas tim pecalang', $kramas[7], -14, -2, 100, ActionItem::STATUS_COMPLETED],
                ],
            ],
            [
                'meeting' => $meeting2,
                'title' => 'Perbaikan Atap Bocor & Pengecatan Wantilan Banjar',
                'desc' => 'Memperbaiki beberapa genteng bergeser di sisi utara wantilan serta pengecatan ulang tiang kayu.',
                'date' => now()->subDays(17)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[4],
                'target' => now()->subDays(3)->toDateString(), // overdue item!
                'items' => [
                    ['Penggantian genteng rusak dan pelapisan anti bocor', $kramas[4], -14, -3, 60, ActionItem::STATUS_DELAYED],
                    ['Pengecatan ulang tiang dan listplank wantilan', $kramas[8], -10, 7, 30, ActionItem::STATUS_IN_PROGRESS],
                ],
            ],
            [
                'meeting' => $meeting3,
                'title' => 'Penyelenggaraan Posyandu Lansia Rutin Bulanan',
                'desc' => 'Mengadakan pemeriksaan tekanan darah, gula darah, dan senam lansia setiap Sabtu minggu kedua.',
                'date' => now()->subDays(6)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[5],
                'target' => now()->addDays(20)->toDateString(),
                'items' => [
                    ['Koordinasi jadwal tenaga medis Puskesmas', $kramas[5], -5, 2, 100, ActionItem::STATUS_COMPLETED],
                    ['Penyiapan aula Bale Banjar dan konsumsi sehat', $kramas[9], 0, 20, 20, ActionItem::STATUS_IN_PROGRESS],
                ],
            ],
            [
                'meeting' => $meeting3,
                'title' => 'Pemutakhiran Data Krama Penerima Santunan Sosial',
                'desc' => 'Melakukan verifikasi lapangan terhadap 14 keluarga prioritas penerima bantuan sembako banjar.',
                'date' => now()->subDays(6)->toDateString(),
                'vis' => Decision::VISIBILITY_INTERNAL,
                'pic' => $kramas[10],
                'target' => now()->addDays(15)->toDateString(),
                'items' => [
                    ['Kunjungan verifikasi data ke rumah warga', $kramas[10], -4, 10, 50, ActionItem::STATUS_IN_PROGRESS],
                ],
            ],
            [
                'meeting' => $meeting1,
                'title' => 'Pemangkasan Pohon Rawan Tumbang di Sepanjang Jalan Utama',
                'desc' => 'Melakukan pemangkasan dahan pohon perindang yang berdekatan dengan jaringan listrik.',
                'date' => now()->subDays(34)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[6],
                'target' => now()->addDays(8)->toDateString(),
                'items' => [
                    ['Koordinasi teknis dengan petugas kebersihan desa', $kramas[6], -12, 8, 0, ActionItem::STATUS_NOT_STARTED],
                ],
            ],
            [
                'meeting' => $meeting2,
                'title' => 'Pengadaan Perangkat Audio Portabel Bale Banjar',
                'desc' => 'Membeli 1 set speaker portabel dan mikrofon nirkabel untuk keperluan sangkep dan kegiatan sosial.',
                'date' => now()->subDays(17)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[11],
                'target' => now()->subDays(1)->toDateString(),
                'items' => [
                    ['Pembelian perangkat audio dan uji coba', $kramas[11], -14, -1, 100, ActionItem::STATUS_COMPLETED],
                ],
            ],
            [
                'meeting' => $meeting3,
                'title' => 'Penyusunan Standar Layanan Administrasi Krama Pendatang',
                'desc' => 'Menetapkan alur pelaporan krama pendatang maksimal 2x24 jam kepada kelian tempekan.',
                'date' => now()->subDays(6)->toDateString(),
                'vis' => Decision::VISIBILITY_PUBLISHED,
                'pic' => $kramas[0],
                'target' => now()->addDays(25)->toDateString(),
                'items' => [
                    ['Penyusunan draf panduan pelaporan warga pendatang', $kramas[0], -3, 15, 35, ActionItem::STATUS_IN_PROGRESS],
                    ['Pencetakan formulir dan sosialisasi kepada pemilik kos', $kramas[8], 5, 25, 0, ActionItem::STATUS_NOT_STARTED],
                ],
            ],
        ];

        foreach ($decisionsSpec as $spec) {
            $decision = Decision::create([
                'meeting_id' => $spec['meeting']->id,
                'title' => $spec['title'],
                'description' => $spec['desc'],
                'decision_date' => $spec['date'],
                'visibility' => $spec['vis'],
                'responsible_person_id' => $spec['pic']->id,
                'target_date' => $spec['target'],
                'created_by' => $admin->id,
            ]);

            foreach ($spec['items'] as [$itemTitle, $assignee, $startOffset, $dueOffset, $progress, $status]) {
                $actionItem = ActionItem::create([
                    'decision_id' => $decision->id,
                    'title' => $itemTitle,
                    'description' => 'Pelaksanaan tindak lanjut untuk: ' . $spec['title'],
                    'assigned_to' => $assignee->id,
                    'start_date' => now()->addDays($startOffset)->toDateString(),
                    'due_date' => now()->addDays($dueOffset)->toDateString(),
                    'progress_percentage' => $progress,
                    'status' => $status,
                ]);

                if ($progress > 0) {
                    if ($progress >= 50) {
                        ProgressUpdate::create([
                            'action_item_id' => $actionItem->id,
                            'user_id' => $assignee->id,
                            'progress_percentage' => (int) floor($progress / 2),
                            'description' => 'Tahap awal pelaksanaan telah dimulai dan koordinasi lapangan berjalan lancar.',
                            'update_date' => now()->subDays(8)->toDateString(),
                            'created_at' => now()->subDays(8),
                        ]);
                    }
                    ProgressUpdate::create([
                        'action_item_id' => $actionItem->id,
                        'user_id' => $assignee->id,
                        'progress_percentage' => $progress,
                        'description' => $progress === 100
                            ? 'Pekerjaan telah diselesaikan 100% sesuai hasil kesepakatan sangkep.'
                            : 'Pembaruan progres terkini: pekerjaan mencapai ' . $progress . '%.',
                        'update_date' => now()->subDays(2)->toDateString(),
                        'created_at' => now()->subDays(2),
                    ]);
                }
            }
        }

        // 8. Notifikasi & Log Aktivitas
        AppNotification::create([
            'user_id' => $admin->id,
            'title' => 'Aspirasi Baru Masuk',
            'message' => 'Ni Kadek Ratna Dewi mengajukan aspirasi: Pelatihan Pengolahan Kompos Rumah Tangga untuk PKK.',
            'url' => '/admin/aspirations',
        ]);
        AppNotification::create([
            'user_id' => $admin->id,
            'title' => 'Tindak Lanjut Terlambat',
            'message' => 'Item tindak lanjut "Penggantian genteng rusak dan pelapisan anti bocor" melewati batas waktu.',
            'url' => '/admin/follow-ups',
        ]);
        AppNotification::create([
            'user_id' => $kramaMain->id,
            'title' => 'Agenda Sangkep Baru Dipublikasikan',
            'message' => 'Sangkep Rutin Bulan Ini dijadwalkan pada ' . $meeting4->meeting_date->format('d M Y') . ' di Bale Banjar Pande.',
            'url' => '/krama/meetings',
        ]);
        AppNotification::create([
            'user_id' => $kramaMain->id,
            'title' => 'Tugas Tindak Lanjut',
            'message' => 'Anda ditunjuk sebagai penanggung jawab tindak lanjut "Pembentukan Tim Pengelola Bank Sampah Banjar".',
            'url' => '/krama/follow-ups',
        ]);

        ActivityLog::record('seed', 'Inisialisasi data awal platform E-Sangkep Banjar Pande selesai.', $admin->id);
    }
}
