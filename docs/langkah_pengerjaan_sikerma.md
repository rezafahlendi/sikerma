# Langkah Pengerjaan Sistem SIKERMA Baru

## 1. Tujuan Dokumen

Dokumen ini menjelaskan langkah-langkah terbaru yang perlu dilakukan dalam pengembangan sistem SIKERMA baru. Sistem ini menggunakan Laravel sebagai backend, React sebagai frontend, PostgreSQL sebagai database kerja untuk proses CRUD, dan SQL Server sebagai database utama penyimpanan data resmi.

Dokumen ini disusun berdasarkan konsep bahwa PostgreSQL digunakan untuk menjalankan logika aplikasi, sedangkan SQL Server digunakan untuk menyimpan data SIKERMA lama dan data SIKERMA terbaru yang sudah final.

## 2. Konsep Arsitektur Data

Arsitektur data sistem SIKERMA baru adalah sebagai berikut:

- dbsikerma.sql adalah database lama SIKERMA.
- script and data sikerma.sql adalah hasil penarikan dan penyederhanaan data dari database lama ke SQL Server.
- SQL Server adalah database utama yang menyimpan data lama dan data baru yang sudah final.
- PostgreSQL adalah database kerja aplikasi untuk proses CRUD, validasi, draft, status proses, dan sinkronisasi.
- Laravel menjadi penghubung antara React, PostgreSQL, dan SQL Server.
- React menjadi tampilan frontend yang digunakan oleh user.

Alur umum sistem:

React -> Laravel -> PostgreSQL -> SQL Server

Artinya, user melakukan proses input dan perubahan data melalui React. Laravel memproses request tersebut dan menyimpan proses CRUD ke PostgreSQL. Setelah data dinyatakan valid atau final, Laravel mengirimkan data tersebut ke SQL Server sebagai penyimpanan resmi.

## 3. Peran Setiap Komponen

### 3.1 React

React digunakan sebagai frontend sistem. Fungsi utamanya adalah:

- Menampilkan daftar kerja sama.
- Menampilkan form usulan kerja sama.
- Menampilkan detail kerja sama.
- Menampilkan status validasi.
- Menampilkan data referensi seperti mitra, unit kerja, status kerja sama, sumber dana, dan bentuk kegiatan.
- Mengirim input user ke API Laravel.

### 3.2 Laravel

Laravel digunakan sebagai backend sistem. Fungsi utamanya adalah:

- Menerima request dari React.
- Melakukan validasi data.
- Menjalankan CRUD ke PostgreSQL.
- Membaca data referensi dari SQL Server.
- Mengirim data final dari PostgreSQL ke SQL Server.
- Mengelola status sinkronisasi.
- Menyediakan API untuk frontend.

### 3.3 PostgreSQL

PostgreSQL digunakan sebagai database kerja aplikasi. Fungsi utamanya adalah:

- Menyimpan data draft.
- Menyimpan data usulan.
- Menyimpan data proses CRUD.
- Menyimpan status validasi.
- Menyimpan status sinkronisasi ke SQL Server.
- Menyimpan log proses aplikasi.
- Menyimpan relasi sementara yang dibutuhkan sistem.

PostgreSQL bukan database final utama. Data final tetap disimpan di SQL Server.

### 3.4 SQL Server

SQL Server digunakan sebagai database utama. Fungsi utamanya adalah:

- Menyimpan data lama hasil export dari SIKERMA lama.
- Menyimpan data hasil penyederhanaan dari database lama.
- Menyediakan data referensi untuk sistem baru.
- Menyimpan data baru yang sudah final dari PostgreSQL.

## 4. Langkah 1 - Finalisasi Konsep Arsitektur

Langkah pertama adalah menetapkan secara jelas posisi setiap database.

Ketetapan arsitektur:

- PostgreSQL digunakan untuk proses CRUD aplikasi.
- SQL Server digunakan untuk penyimpanan resmi data lama dan data baru.
- Laravel menggunakan dua koneksi database, yaitu PostgreSQL dan SQL Server.
- React tidak berhubungan langsung dengan database, tetapi berkomunikasi melalui API Laravel.

Hasil yang harus diperoleh pada tahap ini:

- Diagram arsitektur sistem.
- Penjelasan peran PostgreSQL.
- Penjelasan peran SQL Server.
- Penjelasan alur data dari React sampai SQL Server.

## 5. Langkah 2 - Analisis Database Lama

Langkah kedua adalah menganalisis database lama SIKERMA.

Sumber yang dianalisis:

- dbsikerma.sql
- script and data sikerma.sql

Tujuan analisis:

- Mengetahui tabel lama apa saja yang tersedia.
- Mengetahui tabel mana yang masih diperlukan.
- Mengetahui tabel mana yang hanya menjadi referensi.
- Mengetahui tabel mana yang menjadi sumber data transaksi kerja sama.
- Mengetahui kolom mana yang perlu digunakan dalam sistem baru.
- Mengetahui kolom mana yang tidak perlu digunakan.

Tabel penting dari hasil penyederhanaan SQL Server:

- kerjasama.mou
- kerjasama.sms_kerjasama
- kerjasama.unit_mapping
- pdrd.dudi
- pdrd.sms
- pdrd.satuan_pendidikan
- ref.status_kerjasama
- ref.sumber_dana
- ref.bentuk_kegiatan_kerjasama
- ref.bidang_kerjasama
- ref.kriteria_mitra
- ref.tingkat_kerjasama

## 6. Langkah 3 - Kelompokkan Tabel SQL Server

Setelah tabel lama diketahui, tabel SQL Server perlu dikelompokkan berdasarkan fungsinya.

### 6.1 Tabel Transaksi Lama

Tabel transaksi lama adalah tabel yang menyimpan data utama kerja sama.

Contoh:

- kerjasama.mou
- kerjasama.sms_kerjasama

### 6.2 Tabel Mitra

Tabel mitra digunakan sebagai sumber data pihak mitra.

Contoh:

- pdrd.dudi

### 6.3 Tabel Unit Kerja

Tabel unit kerja digunakan sebagai sumber data fakultas, prodi, atau unit yang terlibat.

Contoh:

- kerjasama.unit_mapping
- pdrd.sms
- pdrd.satuan_pendidikan

### 6.4 Tabel Referensi

Tabel referensi digunakan sebagai master data.

Contoh:

- ref.status_kerjasama
- ref.sumber_dana
- ref.bentuk_kegiatan_kerjasama
- ref.bidang_kerjasama
- ref.kriteria_mitra
- ref.tingkat_kerjasama

Hasil dari tahap ini adalah daftar tabel SQL Server yang dikelompokkan berdasarkan fungsi bisnisnya.

## 7. Langkah 4 - Tentukan Tabel PostgreSQL

PostgreSQL harus dirancang berdasarkan kebutuhan proses aplikasi, bukan hanya menyalin struktur SQL Server.

Tabel PostgreSQL sebaiknya dikelompokkan menjadi:

- Tabel master lokal.
- Tabel transaksi CRUD.
- Tabel proses dan validasi.
- Tabel sinkronisasi.
- Tabel user dan log.

### 7.1 Tabel Master Lokal

Tabel master lokal digunakan untuk data referensi yang sering dibutuhkan aplikasi.

Contoh:

- tb_status_kerjasama
- tb_sumber_dana
- tb_bentuk_kegiatan
- tb_bidang_usaha
- tb_klasifikasi_mitra
- tb_jenis_dokumen
- tb_country
- tb_mitra
- tb_unit_kerja

### 7.2 Tabel Transaksi CRUD

Tabel transaksi CRUD digunakan untuk proses utama aplikasi.

Contoh:

- tb_kerjasama
- tb_kerjasama_usulan
- tb_kegiatan
- tb_pencairan
- tb_target
- tb_kerjasama_lampiran
- tb_kerjasama_termin
- tb_kerjasama_anggota
- tb_kerjasama_penggiat

### 7.3 Tabel Sinkronisasi

Sinkronisasi dapat dibuat sebagai tabel khusus atau sebagai atribut tambahan pada tabel transaksi.

Atribut yang disarankan:

- sqlserver_reference_id
- legacy_source_id
- sync_status
- synced_at
- sync_error
- crud_status

### 7.4 Tabel User dan Log

Tabel user dan log digunakan untuk mengelola akses aplikasi.

Contoh:

- tb_users
- tb_role
- tb_user_acces_logs

## 8. Langkah 5 - Buat Table Mapping

Table mapping adalah tahap utama dalam penyusunan rancangan database PostgreSQL.

Mapping yang diperlukan dalam proyek ini adalah:

1. SQL Server lama atau referensi ke PostgreSQL CRUD.
2. SQL Server referensi ke PostgreSQL master lokal.
3. PostgreSQL CRUD ke SQL Server final.

Format mapping yang disarankan:

| Tabel Sumber | Kolom Sumber | Tabel PostgreSQL | Kolom PostgreSQL | Jenis Mapping | Keterangan |
|---|---|---|---|---|---|
| kerjasama.mou | id_mou | tb_kerjasama | id_kerjasama | langsung | ID utama kerja sama |
| kerjasama.mou | sk_mou | tb_kerjasama | nomor_dokumen | langsung | Nomor dokumen kerja sama |
| kerjasama.mou | judul_mou | tb_kerjasama | judul_kerjasama | langsung | Judul kerja sama |
| kerjasama.mou | uraian_mou | tb_kerjasama | deskripsi | langsung | Uraian kerja sama |
| kerjasama.mou | tgl_mulai | tb_kerjasama | tgl_awal | langsung | Tanggal mulai |
| kerjasama.mou | tgl_selesai | tb_kerjasama | tgl_berakhir | langsung | Tanggal selesai |
| kerjasama.sms_kerjasama | besaran_kerjasama | tb_kerjasama | anggaran | langsung | Nilai kerja sama |
| pdrd.dudi | nm_lemb | tb_mitra | nama | langsung | Nama mitra |
| pdrd.dudi | email | tb_mitra | email | langsung | Email mitra |
| pdrd.dudi | npwp | tb_mitra | npwp | langsung | NPWP mitra |
| pdrd.dudi | jln, rt, rw, ds_kel, kode_pos | tb_mitra | alamat | gabungan | Alamat lengkap mitra |
| ref.status_kerjasama | nm_stat_kerjasama | tb_status_kerjasama | status | langsung | Status kerja sama |
| ref.sumber_dana | nm_sumber_dana | tb_sumber_dana | nama_sumber_dana | langsung | Sumber dana |

Jenis mapping dapat berupa:

- langsung, jika kolom sumber langsung masuk ke kolom tujuan.
- gabungan, jika beberapa kolom sumber digabung menjadi satu kolom tujuan.
- transformasi, jika data perlu diubah format atau nilainya.
- default, jika data tidak ada di sumber dan diisi nilai default.
- input baru, jika data hanya berasal dari aplikasi baru.

## 9. Langkah 6 - Tentukan Status Proses PostgreSQL

Karena PostgreSQL berfungsi sebagai database kerja, maka tabel transaksi perlu memiliki status proses.

Contoh status CRUD:

- draft
- submitted
- validated
- approved
- rejected

Contoh status sinkronisasi:

- pending
- synced
- failed

Contoh atribut pada tb_kerjasama:

- id_kerjasama
- sqlserver_reference_id
- nomor_dokumen
- judul_kerjasama
- tgl_awal
- tgl_berakhir
- anggaran
- crud_status
- sync_status
- synced_at
- sync_error
- created_at
- updated_at

Atribut ini membantu sistem mengetahui apakah data masih diproses di PostgreSQL atau sudah berhasil disimpan ke SQL Server.

## 10. Langkah 7 - Susun ERD PostgreSQL

ERD PostgreSQL dibuat setelah table mapping selesai.

ERD PostgreSQL harus menggambarkan:

- Tabel master.
- Tabel transaksi CRUD.
- Tabel proses validasi.
- Tabel sinkronisasi.
- Tabel user dan log.
- Relasi antar tabel.
- Atribut bisnis.
- Atribut proses.
- Atribut sinkronisasi.

Penting untuk dipahami bahwa ERD PostgreSQL tidak harus sama persis dengan ERD SQL Server. ERD PostgreSQL harus mengikuti kebutuhan proses sistem baru.

## 11. Langkah 8 - Tentukan Alur CRUD Sistem

Sebelum membuat kode, alur CRUD harus ditentukan.

Contoh alur kerja sama:

1. User membuat usulan kerja sama melalui React.
2. Laravel menerima data dan melakukan validasi awal.
3. Data disimpan ke PostgreSQL dengan status draft atau submitted.
4. Admin atau verifikator memeriksa data.
5. Jika data disetujui, status berubah menjadi approved.
6. Laravel mengirim data final ke SQL Server.
7. Jika berhasil, sync_status berubah menjadi synced.
8. Jika gagal, sync_status berubah menjadi failed dan sync_error menyimpan pesan error.

## 12. Langkah 9 - Tentukan Alur Sinkronisasi ke SQL Server

Sinkronisasi adalah proses pengiriman data final dari PostgreSQL ke SQL Server.

Pilihan sinkronisasi:

- Sinkronisasi langsung setelah data approved.
- Sinkronisasi manual oleh admin.
- Sinkronisasi otomatis berkala.

Untuk tahap pengembangan dan skripsi, alur yang paling mudah dijelaskan adalah:

Data dikirim ke SQL Server setelah status approved.

Atribut yang diperlukan untuk mendukung sinkronisasi:

- sync_status
- synced_at
- sync_error
- sqlserver_reference_id

## 13. Langkah 10 - Susun Database Life Cycle

Database Life Cycle untuk sistem SIKERMA dapat dijabarkan sebagai berikut:

### 13.1 Initial Study

Mempelajari sistem lama SIKERMA, struktur dbsikerma.sql, hasil penyederhanaan ke SQL Server, dan kebutuhan sistem baru.

### 13.2 Requirement Analysis

Menentukan kebutuhan sistem, yaitu CRUD kerja sama melalui PostgreSQL dan penyimpanan data final ke SQL Server.

### 13.3 Conceptual Design

Menentukan entitas utama seperti kerja sama, mitra, unit kerja, user, status kerja sama, sumber dana, bentuk kegiatan, kegiatan, pencairan, target, dan lampiran.

### 13.4 Logical Design

Menyusun tabel PostgreSQL berdasarkan entitas dan proses aplikasi, termasuk atribut bisnis, atribut relasi, atribut status, dan atribut sinkronisasi.

### 13.5 Physical Design

Menerjemahkan rancangan tabel menjadi migration Laravel dengan tipe data PostgreSQL.

### 13.6 Implementation

Membuat koneksi Laravel ke PostgreSQL dan SQL Server, lalu membangun API CRUD dan API sinkronisasi.

### 13.7 Data Conversion and Loading

Mengambil data yang diperlukan dari SQL Server ke PostgreSQL berdasarkan table mapping.

### 13.8 Testing and Evaluation

Menguji jumlah data, validitas relasi, proses CRUD, dan keberhasilan sinkronisasi ke SQL Server.

### 13.9 Operation

Sistem digunakan oleh user melalui React. PostgreSQL menjalankan proses CRUD, sedangkan SQL Server menyimpan data final.

### 13.10 Maintenance

Melakukan perbaikan mapping, sinkronisasi, struktur tabel, dan proses aplikasi jika ada kebutuhan baru.

## 14. Langkah 11 - Buat Migration Laravel

Migration Laravel dibuat setelah ERD PostgreSQL dinyatakan final.

Urutan pembuatan migration:

1. Tabel master.
2. Tabel user dan role.
3. Tabel transaksi utama.
4. Tabel detail transaksi.
5. Tabel lampiran.
6. Tabel sinkronisasi.
7. Foreign key dan index.

Tahap ini belum perlu dilakukan sebelum table mapping dan ERD final selesai.

## 15. Langkah 12 - Buat API Laravel

API Laravel dibuat setelah database PostgreSQL siap.

API yang diperlukan:

- API referensi dari SQL Server.
- API CRUD PostgreSQL.
- API validasi kerja sama.
- API sinkronisasi PostgreSQL ke SQL Server.
- API monitoring status sinkronisasi.

## 16. Langkah 13 - Buat Frontend React

Frontend React dibuat berdasarkan API yang sudah tersedia.

Halaman yang dibutuhkan:

- Dashboard kerja sama.
- Daftar kerja sama.
- Form usulan kerja sama.
- Detail kerja sama.
- Validasi kerja sama.
- Lampiran kerja sama.
- Kegiatan kerja sama.
- Pencairan kerja sama.
- Monitoring sinkronisasi.

## 17. Langkah 14 - Uji Sistem

Pengujian sistem dilakukan untuk memastikan alur berjalan sesuai rancangan.

Pengujian yang perlu dilakukan:

- CRUD di PostgreSQL.
- Pembacaan referensi dari SQL Server.
- Sinkronisasi data final ke SQL Server.
- Validasi relasi antar tabel.
- Pengecekan status sync_status.
- Pengecekan data gagal sinkron.

## 18. Urutan Pengerjaan Yang Disarankan

Urutan pengerjaan proyek SIKERMA yang paling aman adalah:

1. Finalkan konsep arsitektur data.
2. Analisis database lama dan SQL Server hasil penyederhanaan.
3. Kelompokkan tabel SQL Server.
4. Tentukan tabel PostgreSQL berdasarkan proses CRUD.
5. Buat table mapping lengkap.
6. Tentukan atribut status dan sinkronisasi.
7. Buat ERD PostgreSQL.
8. Susun Database Life Cycle.
9. Buat migration Laravel.
10. Buat API Laravel.
11. Buat frontend React.
12. Uji sinkronisasi PostgreSQL ke SQL Server.
13. Evaluasi dan perbaiki rancangan.

## 19. Kesimpulan

Langkah pengerjaan SIKERMA baru harus dimulai dari pemahaman arsitektur data. PostgreSQL digunakan sebagai database kerja untuk menjalankan proses CRUD aplikasi, sedangkan SQL Server digunakan sebagai database utama untuk menyimpan data lama dan data baru yang final.

Karena itu, table mapping menjadi tahap penting sebelum membuat ERD PostgreSQL. Table mapping membantu menentukan data apa yang diambil dari SQL Server, bagaimana data tersebut diproses di PostgreSQL, dan bagaimana data final dikirim kembali ke SQL Server.

Pengerjaan kode, migration Laravel, API, dan frontend sebaiknya dilakukan setelah table mapping dan ERD PostgreSQL sudah final.
