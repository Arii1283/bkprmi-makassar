<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil user admin yang sudah ada
        $admin = User::where('email', 'admin@lpptka.id')->first();
        
        if (!$admin) {
            $this->command->error('Admin user not found. Please run AdminUserSeeder first.');
            return;
        }

        // Buat berita sample
        $newsData = [
            [
                'title' => 'Peluncuran Program Pembinaan Remaja Masjid 2024',
                'content' => 'BKPRMI Makassar dengan bangga mengumumkan peluncuran Program Pembinaan Remaja Masjid 2024. Program ini dirancang untuk mengembangkan potensi pemuda dan remaja masjid di wilayah Makassar dan sekitarnya.

Program ini mencakup berbagai kegiatan seperti:
- Pelatihan kepemimpinan
- Pengembangan karakter Islami
- Pelatihan public speaking
- Kegiatan sosial kemasyarakatan
- Program mentoring

Program akan dimulai pada bulan Januari 2024 dan akan berlangsung selama 6 bulan. Pendaftaran dibuka untuk remaja masjid berusia 15-25 tahun.

"Kami berharap program ini dapat menghasilkan pemuda-pemuda yang berkualitas dan siap berkontribusi untuk kemajuan umat dan bangsa," ujar Ketua BKPRMI Makassar.',
                'tags' => 'pembinaan,remaja,masjid,kepemimpinan,karakter,mentoring',
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Kunjungan Kerja BKPRMI ke Masjid-Masjid Bersejarah',
                'content' => 'Tim BKPRMI Makassar melakukan kunjungan kerja ke beberapa masjid bersejarah di wilayah Sulawesi Selatan. Kunjungan ini bertujuan untuk mempererat hubungan dengan pengurus masjid dan melihat langsung kondisi pembinaan remaja masjid di lapangan.

Masjid-masjid yang dikunjungi meliputi:
- Masjid Al-Markaz Al-Islami Makassar
- Masjid Raya Makassar
- Masjid Nurul Iman Gowa
- Masjid Al-Hikmah Takalar

Dari kunjungan ini, tim mendapatkan banyak masukan dan saran untuk pengembangan program pembinaan remaja masjid yang lebih efektif dan sesuai dengan kebutuhan lokal.

"Kunjungan ini sangat bermanfaat untuk memahami karakteristik dan kebutuhan masing-masing masjid," kata Sekretaris BKPRMI Makassar.',
                'tags' => 'kunjungan,masjid,bersejarah,sulawesi,pembinaan,hubungan',
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Workshop Pengembangan Konten Digital untuk Remaja Masjid',
                'content' => 'BKPRMI Makassar menyelenggarakan workshop pengembangan konten digital untuk remaja masjid. Workshop ini bertujuan untuk meningkatkan kemampuan remaja masjid dalam membuat konten positif dan bermanfaat di media sosial.

Materi yang dibahas meliputi:
- Teknik fotografi dan videografi
- Penulisan konten yang menarik
- Etika bermedia sosial
- Strategi penyebaran konten positif
- Penggunaan platform digital untuk dakwah

Workshop diikuti oleh 50 peserta dari berbagai masjid di Makassar. Para peserta sangat antusias dan berharap dapat mengikuti workshop lanjutan.

"Di era digital ini, remaja masjid harus mampu memanfaatkan teknologi untuk menyebarkan nilai-nilai Islam yang rahmatan lil alamin," ujar pemateri workshop.',
                'tags' => 'workshop,digital,konten,remaja,media,sosial,dakwah',
                'status' => 'published',
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Persiapan Musyawarah Daerah BKPRMI Makassar 2024',
                'content' => 'BKPRMI Makassar sedang mempersiapkan Musyawarah Daerah (Musda) yang akan diselenggarakan pada bulan Maret 2024. Musda ini akan membahas berbagai agenda penting termasuk pemilihan pengurus baru dan penetapan program kerja untuk periode 2024-2029.

Agenda yang akan dibahas meliputi:
- Laporan pertanggungjawaban pengurus lama
- Evaluasi program kerja periode sebelumnya
- Penetapan program kerja periode baru
- Pemilihan ketua dan pengurus baru
- Penetapan anggaran dan rencana strategis

Tim panitia Musda telah dibentuk dan sedang melakukan persiapan yang matang untuk memastikan acara berjalan lancar dan sukses.

"Kami berharap Musda ini dapat menghasilkan keputusan yang tepat untuk kemajuan BKPRMI Makassar ke depannya," ujar Ketua Panitia Musda.',
                'tags' => 'musda,organisasi,pengurus,program,strategis,agenda',
                'status' => 'draft',
                'published_at' => null,
            ],
            [
                'title' => 'Kolaborasi BKPRMI dengan Perguruan Tinggi untuk Program Pengabdian',
                'content' => 'BKPRMI Makassar menjalin kerjasama dengan beberapa perguruan tinggi di Makassar untuk program pengabdian masyarakat. Kerjasama ini bertujuan untuk mengoptimalkan sumber daya akademik dalam pengembangan program pembinaan remaja masjid.

Program yang akan dikembangkan meliputi:
- Penelitian tentang efektivitas program pembinaan
- Pengembangan kurikulum pembinaan
- Pelatihan untuk pengurus masjid
- Program mentoring akademik
- Pengembangan inovasi program

Kerjasama ini diharapkan dapat meningkatkan kualitas program pembinaan remaja masjid dan memberikan manfaat yang lebih besar bagi masyarakat.

"Kolaborasi dengan perguruan tinggi akan memberikan sentuhan akademis yang lebih kuat pada program pembinaan kami," ujar Wakil Ketua BKPRMI Makassar.',
                'tags' => 'kolaborasi,perguruan,tinggi,pengabdian,akademik,penelitian',
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($newsData as $news) {
            News::create([
                'title' => $news['title'],
                'slug' => Str::slug($news['title']),
                'content' => $news['content'],
                'tags' => $news['tags'],
                'status' => $news['status'],
                'user_id' => $admin->id,
                'published_at' => $news['published_at'],
            ]);
        }

        $this->command->info('News seeded successfully!');
        $this->command->info('Created ' . count($newsData) . ' news articles.');
    }
}
