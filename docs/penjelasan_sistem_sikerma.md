# Penjelasan Sistem Database SIKERMA Baru

## 1. Gambaran Umum Sistem

SIKERMA baru adalah sistem kerja sama berbasis Laravel sebagai backend, React sebagai frontend, PostgreSQL sebagai database kerja untuk proses CRUD aplikasi, dan SQL Server sebagai database utama penyimpanan data resmi SIKERMA.

Sumber data awal berasal dari database lama SIKERMA dalam file dbsikerma.sql. Data tersebut kemudian ditarik dan disederhanakan ke SQL Server dalam file script and data sikerma.sql. SQL Server berperan sebagai tempat penyimpanan data lama yang telah disederhanakan sekaligus menjadi tempat penyimpanan data baru yang sudah final.

Dengan demikian, PostgreSQL tidak diposisikan sebagai database final utama. PostgreSQL digunakan sebagai database operasional aplikasi untuk menangani proses CRUD, validasi, draft, status proses, dan sinkronisasi sebelum data resmi disimpan ke SQL Server.

## 2. Arsitektur Sistem

Komponen sistem terdiri dari:

1. React
   Frontend yang digunakan user untuk menginput, melihat, mengubah, dan memproses data kerja sama.

2. Laravel
   Backend yang menerima request dari React, menjalankan validasi, membaca referensi dari SQL Server, menyimpan proses CRUD ke PostgreSQL, dan mengirim data final ke SQL Server.

3. PostgreSQL
   Database kerja aplikasi. Digunakan untuk menyimpan data proses, draft, validasi, status CRUD, status sinkronisasi, dan data operasional sementara yang diperlukan aplikasi.

4. SQL Server
   Database utama SIKERMA. Menyimpan data lama hasil migrasi dan data baru yang telah final dari sistem baru.

Alur umum sistem:

React -> Laravel -> PostgreSQL -> SQL Server

Pada saat user melakukan input data kerja sama baru, data diproses lebih dulu di PostgreSQL. Setelah valid atau disetujui, data tersebut dikirim dan disimpan ke SQL Server sebagai data resmi.

## 3. Peran PostgreSQL dan SQL Server

### 3.1 PostgreSQL sebagai Database Kerja CRUD

PostgreSQL digunakan untuk:

- Menyimpan data input sementara dari user.
- Menyimpan draft usulan kerja sama.
- Menyimpan proses validasi dan status workflow.
- Menyimpan log CRUD aplikasi.
- Menyimpan status sinkronisasi ke SQL Server.
- Menjadi database yang langsung digunakan oleh Laravel untuk proses aplikasi sehari-hari.

Contoh atribut tambahan yang diperlukan pada tabel PostgreSQL:

- sqlserver_reference_id
- legacy_source_id
- sync_status
- synced_at
- sync_error
- crud_status
- created_by
- updated_by

Atribut tersebut penting karena PostgreSQL harus mengetahui apakah data sudah berhasil dikirim ke SQL Server atau masih berada dalam proses.

### 3.2 SQL Server sebagai Database Resmi SIKERMA

SQL Server digunakan untuk:

- Menyimpan data lama SIKERMA yang sudah ditarik dari dbsikerma.sql.
- Menyimpan data referensi seperti mitra, unit kerja, status kerja sama, sumber dana, bentuk kegiatan, bidang kerja sama, dan klasifikasi mitra.
- Menyimpan data baru yang sudah final dari aplikasi.
- Menjadi sumber data utama untuk pelacakan data historis dan data resmi SIKERMA.

## 4. Posisi Data Lama dan Data Baru

File dbsikerma.sql merupakan database lama SIKERMA. File script and data sikerma.sql merupakan hasil penarikan dan penyederhanaan data dari database lama ke SQL Server.

Data pada SQL Server menjadi sumber referensi dan penyimpanan utama. PostgreSQL tidak harus menampung seluruh isi database lama. PostgreSQL hanya perlu menampung data yang diperlukan untuk menjalankan proses aplikasi baru.

Maka, rancangan database PostgreSQL harus dibuat berdasarkan kebutuhan proses aplikasi, bukan sekadar menyalin semua tabel dari SQL Server.

## 5. Konsep Table Mapping

Table mapping adalah proses memetakan tabel dan kolom dari sumber data lama ke rancangan database baru. Dalam proyek ini, table mapping tidak hanya dilakukan dari SQL Server ke PostgreSQL, tetapi juga harus mempertimbangkan alur kembali dari PostgreSQL ke SQL Server.

Pola mapping yang digunakan:

SQL Server lama/referensi -> PostgreSQL proses CRUD -> SQL Server final

Table mapping diperlukan untuk menjawab:

- Tabel lama apa yang menjadi sumber data?
- Kolom lama apa yang dipakai?
- Kolom tersebut masuk ke tabel PostgreSQL apa?
- Apakah data disalin langsung, digabung, diubah format, atau dibuat baru?
- Setelah proses CRUD selesai, data akan dikirim ke tabel SQL Server mana?

## 6. Ringkasan Mapping Tabel Utama

| Kebutuhan PostgreSQL | Sumber SQL Server | Fungsi |
|---|---|---|
| tb_kerjasama | kerjasama.mou, kerjasama.sms_kerjasama | Data utama kerja sama dan proses CRUD kerja sama |
| tb_mitra | pdrd.dudi, kerjasama.mou | Data mitra kerja sama |
| tb_unit_kerja | kerjasama.unit_mapping, pdrd.sms, pdrd.satuan_pendidikan | Data unit kerja, fakultas, prodi, atau unit terkait |
| tb_status_kerjasama | ref.status_kerjasama | Referensi status kerja sama |
| tb_sumber_dana | ref.sumber_dana | Referensi sumber dana |
| tb_bentuk_kegiatan | ref.bentuk_kegiatan_kerjasama | Referensi bentuk kegiatan |
| tb_bidang_usaha | ref.bidang_kerjasama | Referensi bidang kerja sama atau bidang usaha |
| tb_klasifikasi_mitra | ref.kriteria_mitra | Referensi klasifikasi atau kriteria mitra |
| tb_jenis_dokumen | kerjasama.mou.id_jenis_dokumen | Referensi jenis dokumen kerja sama |
| tb_kerjasama_usulan | Data input aplikasi baru | Proses usulan kerja sama |
| tb_kegiatan | Data input aplikasi baru | Kegiatan turunan dari kerja sama |
| tb_pencairan | Data input aplikasi baru | Proses pencairan dana kerja sama |
| tb_target | Data input aplikasi baru atau referensi target | Target dan realisasi kerja sama |
| tb_users | Sistem login/SSO | User aplikasi |
| tb_user_acces_logs | Sistem aplikasi baru | Log akses user |

## 7. Contoh Mapping Kolom

### 7.1 Mapping tb_kerjasama

| Kolom PostgreSQL | Sumber SQL Server | Kolom Sumber | Keterangan |
|---|---|---|---|
| id_kerjasama | kerjasama.mou | id_mou | ID utama kerja sama dari data lama |
| nomor_dokumen | kerjasama.mou | sk_mou | Nomor dokumen atau SK kerja sama |
| judul_kerjasama | kerjasama.mou | judul_mou | Judul kerja sama |
| deskripsi | kerjasama.mou | uraian_mou | Uraian kerja sama |
| tgl_awal | kerjasama.mou | tgl_mulai | Tanggal mulai kerja sama |
| tgl_berakhir | kerjasama.mou | tgl_selesai | Tanggal akhir kerja sama |
| anggaran | kerjasama.sms_kerjasama | besaran_kerjasama | Nilai kerja sama |
| id_status_kerjasama | kerjasama.sms_kerjasama | id_stat_kerjasama | Status kerja sama |
| id_sumber_dana | kerjasama.sms_kerjasama | id_sumber_dana | Sumber dana |
| created_at | kerjasama.mou | create_date | Tanggal data dibuat |
| updated_at | kerjasama.mou | last_update | Tanggal data diperbarui |
| sync_status | Sistem baru | - | Status sinkronisasi ke SQL Server |
| synced_at | Sistem baru | - | Waktu data berhasil dikirim ke SQL Server |

### 7.2 Mapping tb_mitra

| Kolom PostgreSQL | Sumber SQL Server | Kolom Sumber | Keterangan |
|---|---|---|---|
| id_mitra | pdrd.dudi | id_dudi | ID mitra lama |
| nama | pdrd.dudi | nm_lemb | Nama lembaga atau mitra |
| email | pdrd.dudi | email | Email mitra |
| npwp | pdrd.dudi | npwp | NPWP mitra |
| alamat | pdrd.dudi | jln, rt, rw, ds_kel, kode_pos | Digabung menjadi alamat lengkap |
| tlp | pdrd.dudi | no_tel | Nomor telepon |
| web | pdrd.dudi | website | Website mitra |
| legacy_source | Sistem baru | - | Penanda sumber data lama |

### 7.3 Mapping tb_unit_kerja

| Kolom PostgreSQL | Sumber SQL Server | Kolom Sumber | Keterangan |
|---|---|---|---|
| id_unit_kerja | pdrd.sms atau unit_mapping | id_sms / id_unit_mapping | ID unit kerja |
| kode_unit | unit_mapping / pdrd.sms | kode_unit / kode_prodi | Kode unit atau prodi |
| nama_unit | unit_mapping / pdrd.sms | unit_nama / nm_lemb | Nama unit kerja |
| nama_pendek | unit_mapping / pdrd.sms | nama_pendek / singkatan | Nama pendek unit |
| id_unit_parent | Struktur baru | - | Relasi induk unit kerja |

## 8. Kategori Tabel PostgreSQL

Rancangan tabel PostgreSQL sebaiknya dikelompokkan menjadi empat kategori:

1. Tabel referensi
   Tabel yang berisi data master, misalnya status kerja sama, sumber dana, bentuk kegiatan, bidang usaha, klasifikasi mitra, jenis dokumen, negara, dan unit kerja.

2. Tabel transaksi CRUD
   Tabel yang dipakai dalam proses utama aplikasi, misalnya tb_kerjasama, tb_kerjasama_usulan, tb_kegiatan, tb_pencairan, tb_target, dan lampiran.

3. Tabel sinkronisasi
   Tabel atau atribut yang menyimpan status pengiriman data dari PostgreSQL ke SQL Server, misalnya sync_status, synced_at, sync_error, dan sqlserver_reference_id.

4. Tabel user dan log
   Tabel untuk user, role, dan catatan akses aplikasi.

## 9. Database Life Cycle Sistem SIKERMA

### 9.1 Database Initial Study

Tahap awal dilakukan dengan mempelajari database lama SIKERMA, file export dbsikerma.sql, file hasil penyederhanaan ke SQL Server, dan kebutuhan sistem baru. Hasilnya ditemukan bahwa database lama perlu dipisahkan antara data referensi, data transaksi, dan data proses aplikasi baru.

### 9.2 Requirement Analysis

Kebutuhan sistem adalah menyediakan CRUD kerja sama melalui Laravel dan React, menggunakan PostgreSQL sebagai database kerja proses, serta menyimpan data final ke SQL Server. Sistem juga harus dapat membaca data referensi dari SQL Server.

### 9.3 Conceptual Design

Secara konseptual, entitas utama sistem adalah kerja sama, mitra, unit kerja, user, status kerja sama, sumber dana, bentuk kegiatan, kegiatan, pencairan, lampiran, target, dan log akses.

### 9.4 Logical Design

Pada tahap logis, setiap entitas disusun menjadi tabel PostgreSQL. Tabel PostgreSQL dilengkapi primary key, foreign key, atribut deskriptif, atribut proses, dan atribut sinkronisasi.

### 9.5 Physical Design

Pada tahap fisik, rancangan tabel diterjemahkan menjadi migration Laravel untuk PostgreSQL. Tipe data disesuaikan dengan PostgreSQL, seperti uuid, varchar, text, date, timestamp, numeric, dan boolean.

### 9.6 Implementation

Laravel menggunakan koneksi PostgreSQL untuk CRUD aplikasi dan koneksi SQL Server untuk mengambil referensi serta mengirim data final. React berinteraksi dengan Laravel melalui API.

### 9.7 Data Conversion and Loading

Data dari SQL Server yang diperlukan dimapping ke PostgreSQL. Data yang tidak dibutuhkan untuk proses CRUD tidak perlu dimasukkan ke PostgreSQL. Data yang masuk PostgreSQL tetap menyimpan ID asal dari SQL Server agar dapat dilacak.

### 9.8 Testing and Evaluation

Pengujian dilakukan dengan membandingkan jumlah data, validitas relasi, kelengkapan kolom, status sinkronisasi, dan keberhasilan pengiriman data final ke SQL Server.

### 9.9 Operation

Saat sistem berjalan, user melakukan input dan perubahan data melalui React. Laravel menyimpan proses ke PostgreSQL. Setelah data valid atau final, Laravel menyimpan data tersebut ke SQL Server.

### 9.10 Maintenance

Pemeliharaan dilakukan dengan mengevaluasi mapping data, memperbaiki error sinkronisasi, menambah tabel jika ada kebutuhan baru, serta menjaga konsistensi data antara PostgreSQL dan SQL Server.

## 10. Kesimpulan

Sistem SIKERMA baru menggunakan PostgreSQL sebagai database kerja untuk menjalankan proses CRUD aplikasi, sedangkan SQL Server menjadi database utama untuk menyimpan data lama dan data baru yang final. Oleh karena itu, table mapping harus disusun untuk menjelaskan hubungan antara database lama, PostgreSQL sebagai database proses, dan SQL Server sebagai database penyimpanan akhir.

Rancangan PostgreSQL tidak perlu menyalin seluruh struktur database lama. PostgreSQL harus dirancang berdasarkan kebutuhan aplikasi baru, terutama proses usulan kerja sama, validasi, kegiatan, pencairan, target, user, log, dan sinkronisasi ke SQL Server.

## 11. Rekomendasi Langkah Berikutnya

1. Menentukan tabel PostgreSQL yang benar-benar dibutuhkan untuk CRUD.
2. Menentukan tabel SQL Server yang menjadi referensi.
3. Membuat table mapping kolom secara lengkap.
4. Menambahkan atribut sinkronisasi pada tabel PostgreSQL.
5. Memperbaiki ERD PostgreSQL agar sesuai dengan fungsi PostgreSQL sebagai database kerja, bukan final storage.
6. Setelah ERD final, baru membuat atau menyesuaikan migration Laravel.
