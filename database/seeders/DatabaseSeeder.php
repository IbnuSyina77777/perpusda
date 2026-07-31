<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@smkdharmaagung.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create sample members (Guru & Siswa)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.guru@smkdharmaagung.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'nis_nip' => '198001012005011001',
            'no_telp' => '081234567890',
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti.siswa@smkdharmaagung.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'nis_nip' => '20231001',
            'tingkat' => 'smk',
            'kelas' => 'XI',
            'jurusan' => 'Akuntansi',
            'no_telp' => '089876543210',
        ]);

        User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi.siswa@smkdharmaagung.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'nis_nip' => '20231002',
            'tingkat' => 'smk',
            'kelas' => 'X',
            'jurusan' => 'Teknik Komputer dan Jaringan',
        ]);
        
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.siswa@smkdharmaagung.sch.id',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'nis_nip' => '20231003',
            'tingkat' => 'smp',
            'kelas' => 'VII',
            'jurusan' => null,
        ]);

        // 3. Create Categories
        $categories = [
            ['nama' => 'Buku Pelajaran', 'deskripsi' => 'Buku teks utama untuk kegiatan belajar mengajar.'],
            ['nama' => 'Teknologi Informasi', 'deskripsi' => 'Buku seputar komputer, jaringan, dan pemrograman.'],
            ['nama' => 'Fiksi & Sastra', 'deskripsi' => 'Novel, cerpen, dan karya sastra lainnya.'],
            ['nama' => 'Referensi', 'deskripsi' => 'Kamus, ensiklopedia, dan atlas.'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // 4. Create Books
        $books = [
            [
                'kode_buku' => 'BK-00001',
                'judul' => 'Pemrograman Web dengan Laravel 11',
                'pengarang' => 'Eko Kurniawan',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2024,
                'isbn' => '978-602-1234-56-7',
                'category_id' => 2,
                'jumlah_total' => 5,
                'jumlah_tersedia' => 5,
                'lokasi_rak' => 'Rak Komputer A1',
            ],
            [
                'kode_buku' => 'BK-00002',
                'judul' => 'Dasar-Dasar Jaringan Komputer',
                'pengarang' => 'Romi Satria Wahono',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2023,
                'isbn' => '978-602-9876-54-3',
                'category_id' => 2,
                'jumlah_total' => 10,
                'jumlah_tersedia' => 10,
                'lokasi_rak' => 'Rak Komputer B2',
            ],
            [
                'kode_buku' => 'BK-00003',
                'judul' => 'Bumi Manusia',
                'pengarang' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'isbn' => '978-979-97312-3-4',
                'category_id' => 3,
                'jumlah_total' => 3,
                'jumlah_tersedia' => 3,
                'lokasi_rak' => 'Rak Sastra C1',
            ],
            [
                'kode_buku' => 'BK-00004',
                'judul' => 'Kamus Inggris-Indonesia',
                'pengarang' => 'John M. Echols',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2015,
                'isbn' => '978-979-22-2222-2',
                'category_id' => 4,
                'jumlah_total' => 2,
                'jumlah_tersedia' => 2,
                'lokasi_rak' => 'Rak Referensi D1',
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
