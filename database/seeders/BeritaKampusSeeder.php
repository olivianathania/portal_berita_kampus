<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaKampusSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriId = DB::table('kategoris')->insertGetId([
            'nama_kategori' => 'Akademik',
            'deskripsi' => 'Informasi perkuliahan, jadwal, dan kegiatan akademik kampus.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $penulisId = DB::table('penulis')->insertGetId([
            'nama' => 'Redaksi Kampus',
            'email' => 'redaksi.kampus@example.com',
            'bio' => 'Tim redaksi resmi portal berita kampus.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $artikelId = DB::table('artikels')->insertGetId([
            'kategori_id' => $kategoriId,
            'penulis_id' => $penulisId,
            'judul' => 'Pengumuman Jadwal Kuliah & Kegiatan Kampus',
            'isi' => 'Ini adalah artikel contoh awal untuk menguji fitur portal berita kampus.',
            'status' => 'terbit',
            'tanggal_terbit' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('komentars')->insert([
            'artikel_id' => $artikelId,
            'nama_pengomentar' => 'Mahasiswa Contoh',
            'isi_komentar' => 'Informasi yang sangat membantu, terima kasih.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
```[cite: 6, 7, 8, 9]

3. Tekan **`Ctrl + S`** untuk menyimpan file ini.

*Verifikasi:* Ikon titik putih pada tab `BeritaKampusSeeder.php` hilang dan huruf status di sidebar berubah menjadi `U` (file baru).

---

### 2. Panggil di `DatabaseSeeder.php`
1. Masih di folder `database\seeders`, klik dua kali file **`DatabaseSeeder.php`**.
2. Ganti isinya (`Ctrl + A` lalu `Backspace`) dengan kode berikut:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BeritaKampusSeeder::class,
        ]);
    }
}