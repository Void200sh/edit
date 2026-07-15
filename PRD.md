# Product Requirements Document (PRD)
# Sistem Informasi Praktik Kerja Lapangan (PKL)

| Informasi | Detail |
|-----------|--------|
| **Nama Proyek** | Sistem Informasi Praktik Kerja Lapangan (PKL) |
| **Versi** | 1.0 |
| **Status** | Draft |
| **Tanggal** | 13 Juli 2026 |
| **Tim Pengembang** | - |

---

# 1. Latar Belakang

Praktik Kerja Lapangan (PKL) merupakan salah satu program wajib bagi siswa Sekolah Menengah Kejuruan (SMK) sebagai bentuk implementasi pembelajaran di dunia kerja. Selama proses PKL berlangsung, terdapat berbagai aktivitas seperti pengajuan tempat magang, penempatan siswa, monitoring kegiatan, hingga pengumpulan laporan akhir.

Pada banyak sekolah, proses tersebut masih dilakukan secara manual sehingga sering menimbulkan kendala seperti sulitnya memantau status pengajuan, pencatatan aktivitas siswa yang tidak terorganisir, serta proses penilaian yang memerlukan waktu lebih lama.

Sistem Informasi PKL dikembangkan untuk mengintegrasikan seluruh proses tersebut ke dalam satu platform yang dapat digunakan oleh pihak sekolah, guru pembimbing, siswa, dan industri sehingga proses administrasi maupun monitoring dapat berjalan lebih efektif dan efisien.

---

# 2. Tujuan

Sistem ini bertujuan untuk:

- Mempermudah proses pengajuan PKL.
- Mempermudah proses penempatan siswa oleh sekolah.
- Mempermudah industri dalam menerima atau menolak pengajuan PKL.
- Memudahkan guru melakukan monitoring kegiatan siswa.
- Mempermudah siswa dalam mengunggah jurnal dan laporan PKL.
- Menyediakan dashboard monitoring bagi seluruh pihak yang terlibat.
- Mengurangi penggunaan dokumen fisik dalam proses administrasi PKL.

---

# 3. Ruang Lingkup

Sistem mencakup empat aktor utama:

- Admin Sekolah
- Guru Pembimbing
- Siswa
- Industri

---

# 4. User Roles

## 4.1 Admin Sekolah

Admin Sekolah bertanggung jawab mengelola seluruh data dan proses PKL.

Hak akses:

- Login
- Mengelola data siswa
- Mengelola data guru
- Mengelola data industri
- Mengelola jurusan
- Mengelola kelas
- Mengelola periode PKL
- Melakukan plotting siswa ke industri
- Menentukan guru pembimbing
- Monitoring seluruh kegiatan PKL
- Melihat laporan PKL
- Mengelola akun pengguna
- Export data

---

## 4.2 Guru Pembimbing

Guru bertugas melakukan pembimbingan dan monitoring siswa selama PKL.

Hak akses:

- Login
- Melihat siswa bimbingan
- Monitoring jurnal siswa
- Review laporan PKL
- Memberikan komentar
- Memberikan revisi
- Memberikan nilai akhir

---

## 4.3 Siswa

Siswa merupakan pengguna utama sistem.

Hak akses:

- Login
- Melihat daftar industri
- Mengajukan PKL secara mandiri
- Melihat hasil plotting sekolah
- Melihat status pengajuan
- Mengisi jurnal kegiatan
- Mengunggah laporan PKL
- Melihat guru pembimbing
- Melihat hasil penilaian

---

## 4.4 Industri

Industri bertugas menerima siswa PKL.

Hak akses:

- Login
- Mengelola profil perusahaan
- Membuka lowongan PKL
- Menentukan kuota
- Menentukan jadwal PKL
- Menerima pengajuan siswa
- Menolak pengajuan siswa
- Melihat data siswa PKL
- Memberikan penilaian
- Memberikan feedback

---

# 5. Alur Bisnis

## A. Jalur Mandiri

Siswa memilih industri.

↓

Siswa mengirim pengajuan PKL.

↓

Status menjadi **Pending**.

↓

Industri melakukan review.

↓

Disetujui atau Ditolak.

↓

Jika disetujui, siswa mulai PKL.

↓

Siswa mengisi jurnal kegiatan.

↓

Siswa mengunggah laporan.

↓

Guru melakukan review.

↓

PKL selesai.

---

## B. Jalur Sekolah

Admin menentukan periode PKL.

↓

Sekolah melakukan plotting siswa.

↓

Guru pembimbing ditentukan.

↓

Siswa melihat hasil penempatan.

↓

PKL dimulai.

↓

Siswa mengisi jurnal.

↓

Siswa mengunggah laporan.

↓

Guru melakukan penilaian.

↓

PKL selesai.

---

# 6. Status PKL

## Pengajuan Mandiri

- Draft
- Pending
- Disetujui
- Ditolak

---

## Jalur Sekolah

- Menunggu Penempatan
- Sudah Ditempatkan

---

## Status PKL

- Belum Dimulai
- Sedang PKL
- Selesai

---

## Status Laporan

- Belum Upload
- Menunggu Review
- Revisi
- Disetujui

---

# 7. Fitur Sistem

## Authentication

- Login
- Logout
- Ganti Password
- Role Based Access Control (RBAC)

---

## Dashboard

### Admin Sekolah

- Total siswa
- Total guru
- Total industri
- Jumlah PKL aktif
- Pengajuan pending
- Statistik PKL

### Guru

- Jumlah siswa bimbingan
- Laporan menunggu review
- Jurnal terbaru

### Siswa

- Status PKL
- Jadwal PKL
- Status laporan

### Industri

- Jumlah pelamar
- Kuota tersedia
- Jadwal PKL

---

# 8. Modul Siswa

### Pengajuan PKL Mandiri

- Memilih industri
- Mengunggah dokumen pendukung
- Mengirim pengajuan

Status:

- Pending
- Disetujui
- Ditolak

---

### Jalur Sekolah

- Melihat hasil penempatan
- Melihat guru pembimbing

---

### Jurnal PKL

Data yang diisi:

- Tanggal
- Aktivitas
- Dokumentasi
- Catatan

---

### Laporan PKL

Upload:

- PDF
- DOCX

Status:

- Menunggu Review
- Revisi
- Disetujui

---

# 9. Modul Guru

Guru dapat:

- Melihat siswa bimbingan
- Review jurnal
- Review laporan
- Memberikan komentar
- Memberikan revisi
- Memberikan nilai

---

# 10. Modul Industri

## Profil

- Nama perusahaan
- Alamat
- Kontak
- Deskripsi

---

## Lowongan PKL

Data:

- Posisi
- Jurusan
- Kuota
- Tanggal mulai
- Tanggal selesai

Status:

- Ready
- Full
- Closed

---

## Pengajuan

Aksi:

- Approve
- Reject

---

# 11. Modul Admin Sekolah

## Master Data

- Siswa
- Guru
- Industri
- Jurusan
- Kelas
- Tahun Ajaran

---

## Penempatan

Admin dapat:

- Menentukan industri
- Menentukan guru pembimbing
- Menentukan periode PKL

---

## Monitoring

Melihat:

- Status seluruh siswa
- Status laporan
- Status industri
- Statistik PKL

---

# 12. Database Utama

- Users
- Roles
- Siswa
- Guru
- Industri
- Jurusan
- Kelas
- Periode PKL
- Lowongan PKL
- Pengajuan PKL
- Penempatan PKL
- Jurnal PKL
- Laporan PKL
- Penilaian

---

# 13. Notifikasi

Sistem memberikan notifikasi ketika:

- Pengajuan diterima
- Pengajuan ditolak
- Penempatan selesai
- Guru memberikan revisi
- Laporan disetujui
- Jadwal PKL dimulai

---

# 14. Non Functional Requirements

## Performance

- Waktu respons kurang dari 2 detik.
- Mendukung minimal 300 pengguna aktif secara bersamaan.

### Security

- Password Hashing
- CSRF Protection
- Middleware Authentication
- Validasi Upload File
- Role Based Access Control

### Upload File

Format yang didukung:

- PDF
- DOCX
- JPG
- PNG

Ukuran maksimum:

20 MB

---

# 15. Tech Stack

## Backend

- Laravel 12
- PHP 8.3+
- Eloquent ORM
- Blade Template Engine
- Laravel Authentication
- Laravel Storage

---

## Frontend

- HTML5
- CSS3
- Tailwind CSS
- JavaScript (ES6)
- Vite

---

## Admin Dashboard

Dashboard untuk **Admin Sekolah**, **Guru**, dan **Industri** menggunakan **Stisla Admin Dashboard** yang diintegrasikan dengan Laravel.

Komponen yang digunakan meliputi:

- Dashboard
- Sidebar Navigation
- Navbar
- Data Table
- Form Components
- Modal
- Charts
- Notification
- Authentication Layout

---

## Database

- MySQL 8+

---

## Development Tools

- Composer
- Node.js
- NPM
- Vite
- Git
- GitHub
- Visual Studio Code

---

## Deployment

- Apache / Nginx
- Laragon (Development)
- XAMPP (Development)
- Shared Hosting
- VPS

---

# 16. Future Development

Beberapa fitur yang dapat dikembangkan pada versi berikutnya:

- Absensi QR Code
- GPS Check-In
- Email Notification
- WhatsApp Notification
- Digital Signature
- Export PDF
- Kalender PKL
- Reminder Jurnal
- Dashboard Kepala Sekolah
- Mobile Application (Android/iOS)

---

# 17. Success Metrics

Sistem dianggap berhasil apabila:

- Seluruh proses pengajuan PKL dilakukan melalui sistem.
- Seluruh laporan PKL diunggah secara digital.
- Guru dapat melakukan monitoring siswa secara real-time.
- Admin dapat memantau seluruh proses PKL melalui dashboard.
- Industri dapat mengelola penerimaan siswa secara mandiri.
- Waktu proses administrasi PKL menjadi lebih cepat dibandingkan proses manual.