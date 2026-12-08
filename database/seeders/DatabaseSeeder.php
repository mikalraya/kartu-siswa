<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Card;
use App\Models\Device;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data contoh untuk mencoba sistem. JANGAN dipakai di server produksi.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create(['name' => 'Admin TU', 'email' => 'admin@sekolah.test', 'password' => 'password', 'role' => 'admin']);
        $guru = User::create(['name' => 'Bu Sari', 'email' => 'guru@sekolah.test', 'password' => 'password', 'role' => 'guru']);

        Device::register('Gerbang Utama', 'Pintu depan', 'demo-token-gerbang');

        $rizky = $this->siswaUtama();

        $lain = [
            ['2324102', 'Nabila Putri Ramadhani', 'XII RPL 1', 'Rekayasa Perangkat Lunak', 'UI designer pemula yang suka merapikan alur aplikasi.', ['Figma', 'HTML & CSS', 'Riset pengguna']],
            ['2324215', 'Fajar Nugraha', 'XII TKJ 2', 'Teknik Komputer dan Jaringan', 'Teknisi jaringan, terbiasa instalasi MikroTik dan fiber.', ['MikroTik', 'Fiber optik', 'Linux server']],
            ['2324330', 'Dewi Lestari Anggraini', 'XII DKV 1', 'Desain Komunikasi Visual', 'Desainer grafis dan fotografer produk UMKM.', ['Adobe Illustrator', 'Fotografi produk', 'Branding']],
            ['2324118', 'Muhammad Iqbal Hakim', 'XII RPL 2', 'Rekayasa Perangkat Lunak', 'Mobile developer, sedang belajar Flutter.', ['Flutter', 'Firebase', 'Dart']],
            ['2324241', 'Salsabila Zahra', 'XII TKJ 1', 'Teknik Komputer dan Jaringan', 'Tertarik di keamanan jaringan dan administrasi server.', ['Cisco Packet Tracer', 'Ubuntu Server', 'Troubleshooting']],
        ];

        $siswaLain = collect($lain)->map(function ($d, $i) {
            [$nis, $nama, $kelas, $jurusan, $headline, $skills] = $d;

            $s = Student::create([
                'nis' => $nis, 'name' => $nama, 'kelas' => $kelas, 'jurusan' => $jurusan,
                'angkatan' => '2024', 'headline' => $headline,
                'email' => Str::slug(Str::before($nama, ' ')).'.'.$nis.'@example.com',
                'user_id' => $this->akunSiswa($nama)->id,
            ]);

            foreach ($skills as $urut => $skill) {
                $s->cvEntries()->create(['type' => 'keahlian', 'title' => $skill, 'sort' => $urut]);
            }

            $s->cvEntries()->create([
                'type' => 'pendidikan', 'title' => config('absensi.nama_sekolah'),
                'subtitle' => $jurusan, 'period' => '2024 – 2027',
            ]);

            $s->cards()->create([
                'uid' => sprintf('04B%02d1C2D3E4F5', $i + 1),
                'token' => Card::generateToken(),
                'status' => Card::AKTIF,
                'registered_at' => now(),
            ]);

            return $s;
        });

        // Contoh absensi kemarin (lengkap) dan hari ini (sebagian).
        $kemarin = today()->subDay();
        foreach ([$rizky, ...$siswaLain->all()] as $i => $s) {
            Attendance::create([
                'student_id' => $s->id,
                'date' => $kemarin->toDateString(),
                'check_in_at' => $kemarin->copy()->setTime(6, 40 + $i * 4),
                'check_out_at' => $kemarin->copy()->setTime(14, 5 + $i * 3),
                'status' => 6 * 60 + 40 + $i * 4 > 7 * 60 ? 'terlambat' : 'hadir',
                'check_in_source' => 'alat:Gerbang Utama',
                'check_out_source' => 'alat:Gerbang Utama',
            ]);
        }

        foreach ([[$rizky, 6, 48, 'hadir'], [$siswaLain[0], 6, 55, 'hadir'], [$siswaLain[1], 7, 12, 'terlambat']] as [$s, $j, $m, $status]) {
            Attendance::create([
                'student_id' => $s->id,
                'date' => today()->toDateString(),
                'check_in_at' => today()->setTime($j, $m),
                'status' => $status,
                'check_in_source' => 'alat:Gerbang Utama',
            ]);
        }

        // Nilai semester 1-5 untuk semua siswa, diisi oleh Bu Sari.
        foreach ([$rizky, ...$siswaLain->all()] as $i => $s) {
            $this->isiNilai($s, $guru, 80 + ($i % 3) * 3);
        }

        $this->command?->info('Login admin : admin@sekolah.test / password');
        $this->command?->info('Login guru  : guru@sekolah.test / password');
        $this->command?->info('Login siswa : NIS 2324101 (atau NIS siswa lain) / password');
        $this->command?->info('Token alat  : demo-token-gerbang');
        $this->command?->info('Profil demo : '.rtrim(config('absensi.base_url'), '/').'/p/DemoRizky2027');
    }

    /** Akun login siswa (masuk dengan NIS). Password contoh sama dengan akun lain. */
    private function akunSiswa(string $nama): User
    {
        return User::create(['name' => $nama, 'password' => 'password', 'role' => User::SISWA]);
    }

    /** Nilai contoh yang naik pelan tiap semester, supaya rapor terlihat realistis. */
    private function isiNilai(Student $s, User $guru, int $dasar): void
    {
        $mapel = ['Pendidikan Pancasila', 'Bahasa Indonesia', 'Matematika', 'Bahasa Inggris', 'Informatika', 'Dasar-dasar Program Keahlian'];

        foreach (range(1, 5) as $semester) {
            foreach ($mapel as $urut => $nama) {
                $s->grades()->create([
                    'semester' => $semester,
                    'subject' => $nama,
                    'score' => min(98, $dasar + $semester + (($urut * 7 + $s->id * 3) % 9) - 4),
                    'description' => $urut === 5 && $semester === 5 ? 'Sangat baik dalam praktik dan kerja tim.' : null,
                    'entered_by' => $guru->id,
                ]);
            }
        }
    }

    private function siswaUtama(): Student
    {
        $s = Student::create([
            'user_id' => $this->akunSiswa('Rizky Aditya Pratama')->id,
            'show_grades' => true,
            'nis' => '2324101',
            'name' => 'Rizky Aditya Pratama',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'angkatan' => '2024',
            'headline' => 'Web developer junior, fokus di Laravel',
            'bio' => 'Saya suka membuat aplikasi yang dipakai orang di sekitar saya. Selama PKL saya membangun modul inventaris untuk klien UMKM, dan sekarang sedang menyiapkan diri untuk bekerja sebagai backend developer setelah lulus tahun 2027.',
            'email' => 'rizky.aditya@example.com',
            'phone' => '081200000000',
            'address' => 'Alamat ini privat dan tidak tampil di profil publik.',
        ]);

        foreach (['Laravel', 'PHP', 'MySQL', 'REST API', 'Tailwind CSS', 'Git', 'Figma'] as $i => $skill) {
            $s->cvEntries()->create(['type' => 'keahlian', 'title' => $skill, 'sort' => $i]);
        }

        $s->cvEntries()->createMany([
            ['type' => 'pengalaman', 'title' => 'PKL Web Developer', 'subtitle' => 'CV Kreasi Digital', 'period' => 'Jul – Des 2026', 'sort' => 1,
                'description' => 'Membangun modul inventaris barang dan laporan stok bulanan dengan Laravel dan MySQL untuk tiga klien UMKM.'],
            ['type' => 'pengalaman', 'title' => 'Freelance pembuatan landing page', 'subtitle' => 'Proyek mandiri', 'period' => '2025', 'sort' => 2,
                'description' => 'Membuat landing page untuk dua usaha katering dan satu bengkel motor di sekitar rumah.'],
            ['type' => 'pendidikan', 'title' => config('absensi.nama_sekolah'), 'subtitle' => 'Rekayasa Perangkat Lunak', 'period' => '2024 – 2027', 'sort' => 1],
            ['type' => 'pendidikan', 'title' => 'SMP Negeri 3', 'period' => '2021 – 2024', 'sort' => 2],
            ['type' => 'organisasi', 'title' => 'Ketua Divisi IT', 'subtitle' => 'OSIS '.config('absensi.nama_sekolah'), 'period' => '2025 – 2026', 'sort' => 1],
            ['type' => 'prestasi', 'title' => 'Juara 2 LKS Web Technologies', 'subtitle' => 'Tingkat kabupaten', 'period' => '2026', 'sort' => 1],
        ]);

        $s->portfolios()->createMany([
            ['title' => 'Sistem peminjaman buku perpustakaan', 'category' => 'Aplikasi web', 'year' => '2026', 'sort' => 1,
                'description' => 'Peminjaman dan pengembalian buku dengan scan barcode, dipakai perpustakaan sekolah setiap hari.',
                'url' => 'https://github.com/contoh/perpus-sekolah'],
            ['title' => 'Kasir kantin sekolah', 'category' => 'Aplikasi web', 'year' => '2025', 'sort' => 2,
                'description' => 'Aplikasi kasir sederhana untuk empat kios kantin, lengkap dengan rekap penjualan harian.'],
            ['title' => 'Redesain website koperasi', 'category' => 'Desain UI', 'year' => '2025', 'sort' => 3,
                'description' => 'Merancang ulang tampilan katalog koperasi sekolah supaya mudah dipakai di HP.'],
        ]);

        // Dokumen PDF contoh (disimpan di storage/app/private)
        foreach ([
            ['Sertifikat kompetensi Web Developer', true],
            ['Surat keterangan PKL', true],
            ['Rapor semester 5', false], // privat: tidak tampil di profil publik
        ] as [$judul, $publik]) {
            $path = 'dokumen/'.$s->id.'/'.Str::slug($judul).'.pdf';
            $isi = $this->pdfSederhana($judul, $s->name.' - '.config('absensi.nama_sekolah'));
            Storage::disk('local')->put($path, $isi);

            $s->documents()->create(['title' => $judul, 'file_path' => $path, 'size' => strlen($isi), 'is_public' => $publik]);
        }

        $s->cards()->create([
            'uid' => '04A1B2C3D4E5F6',
            'token' => 'DemoRizky2027',
            'status' => Card::AKTIF,
            'registered_at' => now(),
        ]);

        return $s;
    }

    /** PDF satu halaman tanpa library tambahan, cukup untuk contoh. */
    private function pdfSederhana(string $judul, string $keterangan): string
    {
        $aman = fn (string $t) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $t);
        $konten = "BT /F1 22 Tf 60 760 Td ({$aman($judul)}) Tj ET\nBT /F1 12 Tf 60 730 Td ({$aman($keterangan)}) Tj ET\nBT /F1 10 Tf 60 700 Td (Dokumen contoh dari seeder.) Tj ET";

        $objek = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($konten)." >>\nstream\n{$konten}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $posisi = [];
        foreach ($objek as $i => $isi) {
            $posisi[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$isi}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objek) + 1)."\n0000000000 65535 f \n";
        foreach ($posisi as $p) {
            $pdf .= sprintf("%010d 00000 n \n", $p);
        }

        return $pdf.'trailer << /Size '.(count($objek) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
