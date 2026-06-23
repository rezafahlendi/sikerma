# Langkah Terbaru Pengerjaan Sistem SIKERMA Dalam Ekosistem MyUnila

## 1. Tujuan Dokumen

Dokumen ini menjelaskan langkah terbaru untuk membangun sistem SIKERMA berdasarkan pelurusan konsep bahwa SIKERMA adalah salah satu fitur dalam ekosistem besar MyUnila. Pada tahap pengembangan skripsi, SIKERMA dibuat agar dapat berjalan terlebih dahulu di lokal tanpa Docker, Kong Gateway, dan integrasi penuh microservices. Setelah sistem lokal stabil, barulah sistem diarahkan agar dapat digabungkan ke MyUnila.

Dokumen ini juga memperbarui penjelasan arsitektur data, posisi PostgreSQL, posisi SQL Server, konsep SSO ID Unila, konsep user sebagai unit kerja, dan urutan langkah pengerjaan yang lebih sesuai.

## 2. Posisi SIKERMA Dalam MyUnila

MyUnila adalah sistem besar Universitas Lampung yang mengintegrasikan banyak layanan dalam satu ekosistem. SIKERMA merupakan salah satu fitur atau modul dalam ekosistem tersebut, khususnya untuk pengelolaan data kerja sama.

Secara ideal, ketika sudah tergabung ke MyUnila, SIKERMA akan mengikuti pola arsitektur MyUnila seperti autentikasi melalui SSO/JWT, layanan backend, dan integrasi database. Namun untuk tahap pengembangan lokal, SIKERMA tidak langsung mengikuti seluruh infrastruktur MyUnila. Fokus utamanya adalah membuat fitur SIKERMA berjalan secara lokal terlebih dahulu.

Kesimpulan posisi sistem:

- MyUnila adalah sistem induk.
- SIKERMA adalah fitur atau modul di dalam MyUnila.
- Versi lokal SIKERMA dibuat terlebih dahulu untuk kebutuhan pengembangan.
- Integrasi penuh ke MyUnila dilakukan setelah sistem lokal stabil.

## 3. Konsep Login Menggunakan SSO ID Unila

Sistem SIKERMA tidak menggunakan registrasi user bebas. Login hanya boleh menggunakan SSO ID Unila. Artinya, user yang masuk ke sistem harus berasal dari identitas resmi Unila.

Dalam konteks SIKERMA, user yang memakai sistem disebut sebagai unit kerja. Unit kerja tersebut terdiri dari:

- 8 fakultas.
- 3 UPA.
- 7 biro.
- 1 pascasarjana.

Karena itu, tabel user pada sistem SIKERMA tidak boleh dipahami sebagai tabel user umum untuk registrasi manual. Tabel user berfungsi untuk menyimpan hasil identifikasi dari SSO ID Unila dan menghubungkannya dengan unit kerja.

Relasi konsep login:

SSO ID Unila -> tb_users -> tb_unit_kerja -> akses fitur SIKERMA

## 4. Makna Tabel User Dalam SIKERMA

Tabel tb_users tetap dibutuhkan, tetapi fungsinya bukan untuk membuat akun baru secara manual. Tabel ini digunakan untuk menyimpan identitas user yang berasal dari SSO ID Unila.

Contoh atribut yang sesuai:

- id_users.
- myunila_id_pengguna.
- sso_id.
- email.
- name.
- id_unit_kerja.
- role_id.
- is_active.

Penjelasan:

- sso_id adalah identitas login dari SSO Unila.
- id_unit_kerja menunjukkan unit kerja pemilik user.
- role_id menunjukkan hak akses user dalam fitur SIKERMA.
- is_active menunjukkan apakah user aktif dalam sistem.

Untuk tahap lokal, SSO ID Unila dapat disimulasikan terlebih dahulu. Saat sistem digabung ke MyUnila, data login dapat diarahkan ke Auth Service atau mekanisme autentikasi MyUnila.

## 5. Konsep Unit Kerja

Unit kerja adalah aktor utama dalam sistem SIKERMA. Unit kerja dapat mengajukan kerja sama, memproses kerja sama, melihat data kerja sama, dan menjadi pemilik data kerja sama.

Tabel tb_unit_kerja perlu menjadi master organisasi yang mencakup:

- Fakultas.
- UPA.
- Biro.
- Pascasarjana.

Contoh atribut tb_unit_kerja:

- id_unit_kerja.
- id_unit_parent.
- kode_unit.
- nama_unit.
- nama_pendek.
- jenis_unit.
- is_active.

jenis_unit dapat berisi nilai seperti fakultas, upa, biro, dan pascasarjana. Atribut ini membantu pengelompokan dan hak akses data.

## 6. Arsitektur Sistem Lokal

Pada tahap lokal, sistem dibuat lebih sederhana dibandingkan arsitektur MyUnila penuh.

Komponen lokal:

- React sebagai frontend.
- Laravel sebagai backend.
- PostgreSQL sebagai database kerja CRUD.
- SQL Server sebagai database referensi dan penyimpanan final.
- SSO ID Unila disimulasikan atau dimock terlebih dahulu.

Alur lokal:

React -> Laravel -> PostgreSQL -> SQL Server

Penjelasan:

1. User login menggunakan simulasi SSO ID Unila.
2. Laravel mengenali user dan unit kerjanya.
3. User menjalankan proses CRUD SIKERMA.
4. Data proses disimpan di PostgreSQL.
5. Data final dikirim dan disimpan ke SQL Server.

## 7. Arsitektur Saat Digabung Ke MyUnila

Saat SIKERMA digabungkan ke MyUnila, alur sistem akan menyesuaikan arsitektur MyUnila.

Alur target MyUnila:

User -> SSO Unila/Auth Service -> MyUnila -> Fitur SIKERMA -> Laravel Service -> PostgreSQL/SQL Server

Penjelasan:

- User login melalui SSO Unila.
- MyUnila memberikan identitas user atau token.
- SIKERMA membaca identitas user tersebut.
- SIKERMA menentukan unit kerja dan role user.
- Proses CRUD tetap berjalan melalui Laravel.
- Data kerja diproses di PostgreSQL.
- Data final disimpan di SQL Server.

## 8. Posisi PostgreSQL dan SQL Server

PostgreSQL dan SQL Server memiliki fungsi berbeda.

### 8.1 PostgreSQL

PostgreSQL digunakan sebagai database kerja CRUD aplikasi. PostgreSQL menyimpan:

- Draft data kerja sama.
- Usulan kerja sama.
- Proses validasi.
- Status CRUD.
- Status sinkronisasi.
- Log proses aplikasi.
- Data sementara yang dibutuhkan sistem lokal.

PostgreSQL bukan penyimpanan akhir utama.

### 8.2 SQL Server

SQL Server digunakan sebagai database utama penyimpanan resmi SIKERMA. SQL Server menyimpan:

- Data lama SIKERMA.
- Data hasil penyederhanaan dari database lama.
- Data referensi.
- Data baru yang sudah final.

Dengan demikian, data terbaru SIKERMA tetap akan disimpan di SQL Server setelah melewati proses di PostgreSQL.

## 9. Posisi Database Lama

Sumber data lama terdiri dari:

- dbsikerma.sql sebagai database lama SIKERMA.
- script and data sikerma.sql sebagai data yang telah ditarik dari database lama ke SQL Server dan disederhanakan menjadi beberapa tabel.

Data lama tidak perlu disalin seluruhnya ke PostgreSQL. PostgreSQL hanya mengambil atau menyimpan data yang diperlukan untuk menjalankan proses CRUD dan validasi aplikasi.

## 10. Konsep Table Mapping Yang Tepat

Table mapping dalam proyek ini tidak hanya memetakan database lama ke PostgreSQL. Karena SQL Server menjadi penyimpanan final, mapping harus dilihat dalam tiga arah:

1. Mapping data lama ke SQL Server hasil penyederhanaan.
2. Mapping SQL Server ke PostgreSQL untuk kebutuhan CRUD lokal.
3. Mapping PostgreSQL ke SQL Server sebagai penyimpanan final.

Selain itu, perlu mapping khusus untuk user dan unit kerja:

SSO ID Unila -> tb_users -> tb_unit_kerja

Format table mapping yang disarankan:

| Tabel Sumber | Kolom Sumber | Tabel Tujuan | Kolom Tujuan | Jenis Mapping | Keterangan |
|---|---|---|---|---|---|
| kerjasama.mou | id_mou | tb_kerjasama | sqlserver_reference_id | referensi | ID kerja sama dari SQL Server |
| kerjasama.mou | sk_mou | tb_kerjasama | nomor_dokumen | langsung | Nomor dokumen kerja sama |
| kerjasama.mou | judul_mou | tb_kerjasama | judul_kerjasama | langsung | Judul kerja sama |
| kerjasama.mou | tgl_mulai | tb_kerjasama | tgl_awal | langsung | Tanggal mulai kerja sama |
| kerjasama.mou | tgl_selesai | tb_kerjasama | tgl_berakhir | langsung | Tanggal akhir kerja sama |
| pdrd.dudi | nm_lemb | tb_mitra | nama | langsung | Nama mitra |
| pdrd.dudi | email | tb_mitra | email | langsung | Email mitra |
| ref.status_kerjasama | nm_stat_kerjasama | tb_status_kerjasama | status | langsung | Status kerja sama |
| SSO Unila | sso_id | tb_users | sso_id | autentikasi | Identitas user dari SSO |
| Master Unit Unila | nama_unit | tb_unit_kerja | nama_unit | master lokal | Nama unit kerja |

## 11. Atribut Sinkronisasi Yang Perlu Ada

Karena PostgreSQL hanya database kerja dan SQL Server adalah penyimpanan final, tabel transaksi PostgreSQL perlu atribut sinkronisasi.

Atribut yang disarankan:

- sqlserver_reference_id.
- legacy_source_id.
- crud_status.
- sync_status.
- synced_at.
- sync_error.
- created_by.
- updated_by.

Contoh nilai crud_status:

- draft.
- submitted.
- validated.
- approved.
- rejected.

Contoh nilai sync_status:

- pending.
- synced.
- failed.

## 12. Langkah Terbaru Pengerjaan Sistem SIKERMA

### 12.1 Finalkan Batas Sistem Lokal

Tentukan bahwa sistem lokal tidak memakai Docker, Kong Gateway, Redis, dan monitoring penuh. Sistem lokal cukup memakai Laravel, React, PostgreSQL, dan SQL Server.

Hasil tahap ini:

- Batas sistem lokal jelas.
- Komponen yang dipakai jelas.
- Komponen MyUnila yang belum dipakai juga jelas.

### 12.2 Definisikan Posisi SIKERMA Dalam MyUnila

Jelaskan bahwa SIKERMA adalah fitur MyUnila, tetapi dikerjakan lokal terlebih dahulu.

Hasil tahap ini:

- Narasi hubungan SIKERMA dengan MyUnila.
- Alur lokal.
- Alur target saat merger ke MyUnila.

### 12.3 Rancang Master Unit Kerja

Susun data master unit kerja yang terdiri dari 8 fakultas, 3 UPA, 7 biro, dan 1 pascasarjana.

Hasil tahap ini:

- Daftar unit kerja.
- Struktur tb_unit_kerja.
- Relasi unit kerja dengan user dan kerja sama.

### 12.4 Rancang User Berbasis SSO ID Unila

Tentukan bahwa user berasal dari SSO ID Unila. Untuk lokal, buat simulasi user SSO terlebih dahulu.

Hasil tahap ini:

- Struktur tb_users.
- Relasi tb_users ke tb_unit_kerja.
- Relasi tb_users ke tb_role.
- Penjelasan bahwa tidak ada registrasi manual.

### 12.5 Rancang Role Lokal

Walaupun login memakai SSO, fitur SIKERMA tetap perlu role untuk hak akses.

Contoh role:

- admin_sikerma.
- operator_unit.
- verifikator.
- pimpinan.
- viewer.

Hasil tahap ini:

- Daftar role.
- Hak akses setiap role.
- Relasi role dengan user.

### 12.6 Analisis Database Lama dan SQL Server

Analisis dbsikerma.sql dan script and data sikerma.sql untuk menentukan tabel yang masih dibutuhkan.

Tabel penting:

- kerjasama.mou.
- kerjasama.sms_kerjasama.
- kerjasama.unit_mapping.
- pdrd.dudi.
- pdrd.sms.
- pdrd.satuan_pendidikan.
- ref.status_kerjasama.
- ref.sumber_dana.
- ref.bentuk_kegiatan_kerjasama.
- ref.bidang_kerjasama.
- ref.kriteria_mitra.

### 12.7 Kelompokkan Tabel SQL Server

Kelompokkan tabel SQL Server menjadi:

- Tabel transaksi lama.
- Tabel mitra.
- Tabel unit kerja.
- Tabel referensi.
- Tabel pendukung.

Hasil tahap ini:

- Daftar tabel sumber.
- Fungsi setiap tabel.
- Kolom yang masih dipakai.

### 12.8 Tentukan Tabel PostgreSQL

Tabel PostgreSQL dirancang berdasarkan proses CRUD lokal.

Kelompok tabel:

- Tabel master lokal.
- Tabel transaksi CRUD.
- Tabel proses validasi.
- Tabel sinkronisasi.
- Tabel user dan log.

Contoh tabel utama:

- tb_users.
- tb_role.
- tb_unit_kerja.
- tb_mitra.
- tb_kerjasama.
- tb_kerjasama_usulan.
- tb_kegiatan.
- tb_pencairan.
- tb_target.
- tb_user_acces_logs.

### 12.9 Buat Table Mapping Lengkap

Buat mapping kolom dari SQL Server ke PostgreSQL dan dari PostgreSQL ke SQL Server final.

Hasil tahap ini:

- Mapping tabel.
- Mapping kolom.
- Jenis mapping.
- Keterangan transformasi data.
- Penanda data yang berasal dari input baru.

### 12.10 Susun ERD PostgreSQL

ERD dibuat setelah table mapping selesai. ERD PostgreSQL harus mengikuti kebutuhan CRUD lokal dan sinkronisasi ke SQL Server.

ERD harus memuat:

- User SSO.
- Unit kerja.
- Role.
- Kerja sama.
- Mitra.
- Kegiatan.
- Lampiran.
- Pencairan.
- Target.
- Status sinkronisasi.

### 12.11 Buat Alur CRUD

Contoh alur:

1. User login menggunakan SSO ID Unila lokal/mock.
2. Laravel membaca identitas user dan unit kerja.
3. User membuat usulan kerja sama.
4. Data disimpan di PostgreSQL dengan status draft atau submitted.
5. Verifikator memeriksa data.
6. Jika disetujui, status menjadi approved.
7. Laravel mengirim data final ke SQL Server.
8. PostgreSQL memperbarui sync_status menjadi synced atau failed.

### 12.12 Buat Alur Sinkronisasi

Tentukan kapan data PostgreSQL dikirim ke SQL Server.

Rekomendasi:

- Data dikirim ke SQL Server setelah status approved.
- Jika berhasil, sync_status menjadi synced.
- Jika gagal, sync_status menjadi failed dan sync_error menyimpan pesan error.

### 12.13 Buat Migration Laravel Setelah ERD Final

Migration dibuat setelah ERD PostgreSQL benar-benar final.

Urutan migration:

1. Master unit kerja.
2. Role dan user.
3. Master referensi.
4. Tabel kerja sama.
5. Tabel detail kerja sama.
6. Tabel lampiran, kegiatan, pencairan, dan target.
7. Atribut sinkronisasi dan index.

### 12.14 Buat API Laravel Lokal

API yang perlu dibuat:

- API login lokal berbasis simulasi SSO.
- API user dan unit kerja.
- API referensi SQL Server.
- API CRUD PostgreSQL.
- API validasi.
- API sinkronisasi ke SQL Server.
- API status sinkronisasi.

### 12.15 Buat Frontend React

Halaman React yang dibutuhkan:

- Login lokal/mock SSO.
- Dashboard SIKERMA.
- Daftar kerja sama.
- Form usulan kerja sama.
- Detail kerja sama.
- Validasi kerja sama.
- Unit kerja.
- Mitra.
- Kegiatan.
- Pencairan.
- Monitoring sinkronisasi.

### 12.16 Siapkan Jalur Merger Ke MyUnila

Setelah lokal berjalan, bagian yang perlu disiapkan untuk merger:

- Login lokal diganti ke SSO/Auth Service MyUnila.
- Simulasi JWT diganti token asli MyUnila.
- Struktur user tetap membaca sso_id dan unit kerja.
- API disesuaikan dengan standar MyUnila.
- Routing dapat diarahkan melalui gateway MyUnila.

## 13. Database Life Cycle Terbaru

### 13.1 Initial Study

Mempelajari SIKERMA lama, dbsikerma.sql, SQL Server hasil penyederhanaan, arsitektur MyUnila, dan kebutuhan SIKERMA lokal.

### 13.2 Requirement Analysis

Menentukan kebutuhan sistem: login berbasis SSO ID Unila, user berbasis unit kerja, CRUD lokal di PostgreSQL, dan penyimpanan final di SQL Server.

### 13.3 Conceptual Design

Menentukan entitas utama: user SSO, unit kerja, role, kerja sama, mitra, status, sumber dana, bentuk kegiatan, kegiatan, pencairan, target, dan sinkronisasi.

### 13.4 Logical Design

Menyusun struktur tabel PostgreSQL berdasarkan kebutuhan CRUD lokal dan sinkronisasi ke SQL Server.

### 13.5 Physical Design

Menerjemahkan ERD ke migration Laravel PostgreSQL dengan tipe data yang sesuai.

### 13.6 Implementation

Membangun koneksi Laravel ke PostgreSQL dan SQL Server, membuat API lokal, dan membuat frontend React.

### 13.7 Data Conversion and Loading

Mengambil data referensi dan data lama yang diperlukan dari SQL Server ke PostgreSQL sesuai table mapping.

### 13.8 Testing and Evaluation

Menguji login lokal, relasi user-unit kerja, CRUD PostgreSQL, pembacaan referensi SQL Server, dan sinkronisasi final ke SQL Server.

### 13.9 Operation

Sistem lokal digunakan untuk menjalankan proses kerja sama. Data proses berada di PostgreSQL, sedangkan data final disimpan ke SQL Server.

### 13.10 Maintenance

Melakukan perbaikan mapping, struktur tabel, alur validasi, hak akses, dan sinkronisasi agar siap digabung ke MyUnila.

## 14. Urutan Pengerjaan Yang Disarankan

Urutan terbaru:

1. Finalkan batas sistem lokal.
2. Jelaskan posisi SIKERMA sebagai fitur MyUnila.
3. Rancang master unit kerja Unila.
4. Rancang user berbasis SSO ID Unila.
5. Rancang role dan hak akses lokal.
6. Analisis database lama dan SQL Server.
7. Kelompokkan tabel SQL Server.
8. Tentukan tabel PostgreSQL berdasarkan proses CRUD.
9. Buat table mapping lengkap.
10. Tambahkan atribut sinkronisasi.
11. Susun ERD PostgreSQL.
12. Susun Database Life Cycle.
13. Buat migration Laravel.
14. Buat API Laravel lokal.
15. Buat frontend React.
16. Uji CRUD lokal.
17. Uji sinkronisasi ke SQL Server.
18. Siapkan penyesuaian untuk merger ke MyUnila.

## 15. Kesimpulan

SIKERMA adalah fitur dalam ekosistem MyUnila, tetapi pada tahap pengembangan dibuat berjalan lokal terlebih dahulu. Login sistem menggunakan SSO ID Unila, dan user direpresentasikan sebagai unit kerja yang terdiri dari fakultas, UPA, biro, dan pascasarjana.

PostgreSQL digunakan sebagai database kerja CRUD lokal, sedangkan SQL Server digunakan sebagai database resmi untuk menyimpan data lama dan data baru yang final. Oleh karena itu, rancangan ERD PostgreSQL harus menyesuaikan kebutuhan proses aplikasi, user SSO, unit kerja, status validasi, dan sinkronisasi ke SQL Server.

Langkah paling penting sebelum masuk kode adalah menyelesaikan table mapping dan ERD PostgreSQL berdasarkan arsitektur terbaru ini.
