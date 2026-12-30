# Visit Aikbukak

Website wisata berbasis PHP dan MySQL/MariaDB untuk paket, booking, chat, galeri, artikel, dan pengelolaan admin.

## Instalasi baru

1. Atur kredensial PDO MySQL di `config/db.php` sesuai lingkungan Anda.
2. Impor `database.sql` ke MySQL/MariaDB.
3. Buat akun admin melalui CLI dengan `php reset-pw.php admin`. Masukkan password baru melalui standard input. Panjangnya 12–72 byte.
4. Jalankan Apache dan buka `/visit-aikbukak/`. Pastikan Apache mengizinkan aturan `.htaccess` dan folder `uploads` dapat ditulis PHP.

Contoh PowerShell untuk memasukkan password tanpa menampilkannya di layar atau menyimpannya di riwayat perintah

```powershell
$credential = [System.Net.NetworkCredential]::new('', (Read-Host 'Password admin' -AsSecureString))
$credential.Password | php .\reset-pw.php admin
Remove-Variable credential
```

## Database lama

Cadangkan database terlebih dahulu, lalu jalankan `php migrations/migrate.php` dari direktori proyek. Migrasi menambahkan tabel yang belum ada dan mengisi kode tracking yang kosong. Kode lama dipertahankan. Jika kode lama duplikat, indeks unik akan gagal dibuat dan duplikat perlu ditangani sebelum migrasi dijalankan kembali.

Jika situs pernah dapat diakses publik, ganti password admin melalui CLI di atas dan periksa isi `uploads` serta log akses. Simpan kredensial database di luar Git dan gunakan akun database dengan izin terbatas.

## Bahasa situs

Pilihan English dan Bahasa Indonesia tersimpan selama sesi pengunjung. Label dan pesan antarmuka mengikuti pilihan tersebut.

Untuk konten yang ditulis melalui admin, isi kedua versi di **Dashboard → Terjemahan**. Kolom terjemahan yang kosong menggunakan teks asli. Nama orang, kode pemesanan, dan pesan chat tetap ditampilkan sebagaimana ditulis.

Instalasi lama memerlukan tabel `content_translations`. Setelah database stabil dan dicadangkan, impor `migrations/002_content_translations.sql` melalui phpMyAdmin, atau jalankan migrasi proyek sesuai petunjuk di atas. Instalasi baru sudah memperoleh tabel ini dari `database.sql`.

## Detail artikel dan paket

Form admin menyediakan itinerari, titik kumpul, fasilitas, persyaratan, dan ketentuan pembatalan untuk paket. Artikel mendukung ringkasan, deskripsi SEO, kata kunci, penulis, serta slug. Detail tambahan dapat diisi dalam bahasa Indonesia dan English.

Untuk instalasi lama, tabel tambahan dibuat oleh `migrations/003_editor_details.sql`. Migrasi ini hanya membuat tabel jika belum ada. Instalasi baru sudah mencakup tabel tersebut.
