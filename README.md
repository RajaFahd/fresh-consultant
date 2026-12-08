# Fresh Consultant

Tema WordPress responsif untuk katalog pelatihan dan sertifikasi PT Fresh Galang Mandiri. Tema mengikuti desain yang diberikan dan memakai fitur inti WordPress; tidak perlu plugin tambahan atau layanan AI agar situs berjalan.

## Persyaratan

- WordPress 6.0 atau lebih baru
- PHP 7.4 atau lebih baru
- Database yang sudah dikonfigurasi untuk instalasi WordPress

## Instalasi

### Cara A: clone dari GitHub

1. Clone repositori ke `wp-content/themes/fresh-consultant` pada instalasi WordPress.
2. Masuk ke **Tampilan → Tema** di WordPress.
3. Aktifkan **Fresh Consultant**.

### Cara B: unggah ZIP

1. Unduh repositori sebagai ZIP dari GitHub.
2. Pastikan folder `fresh-consultant` berada di tingkat teratas ZIP, lalu unggah melalui **Tampilan → Tema → Tambah Tema → Unggah Tema**.
3. Aktifkan **Fresh Consultant**.

Setelah aktivasi, tema membuat halaman **Tentang Kami**, **Pendaftaran**, **Kontak**, **Artikel**, dan **Aktivitas** jika belum ada. Jika situs belum memiliki program pelatihan, tema juga membuat enam program demo yang dapat dibuka sebagai halaman detail. Konten yang sudah ada tidak ditimpa.

## Pengelolaan konten

- Tambah atau edit program di **Pelatihan → Tambah Pelatihan**. Isi judul dan uraian, pilih jenis pelatihan, tambahkan gambar utama, lalu lengkapi metode, kota, jadwal, dan informasi sertifikat pada panel **Informasi Jadwal & Sertifikasi**.
- Halaman katalog `/pelatihan/` menampilkan semua program. Klik kartu untuk membuka detail dan formulir pendaftarannya.
- Permintaan formulir dikirim ke alamat email admin WordPress melalui `wp_mail()`. Pastikan alamat penerima di **Pengaturan → Umum** benar dan layanan email hosting/SMTP berfungsi.
- Unggah logo perusahaan melalui **Tampilan → Sesuaikan → Identitas Situs** atau **Editor → Gaya → Identitas Situs**, bergantung versi WordPress.

## Penggunaan AI

Saya menggunakan Agent AI Codex by Open AI, saya gunakan penuh dari awal development hingga akhir, baru saya push ke github. Jujur tidak ada campur tangan saya ke dalam kode, jadi semuanya full vibe coding
