# Table Mapping Sistem SIKERMA Dalam Ekosistem MyUnila

## 1. Tujuan Dokumen

Dokumen ini berisi rancangan table mapping untuk sistem SIKERMA baru. Mapping disusun berdasarkan tiga sumber utama:

1. dbsikerma.sql sebagai database lama SIKERMA berbasis MySQL.
2. script and data sikerma.sql sebagai hasil penarikan dan penyederhanaan data lama ke SQL Server.
3. Rancangan PostgreSQL lokal sebagai database kerja CRUD SIKERMA.

Dokumen ini juga mengikuti konsep terbaru bahwa SIKERMA adalah salah satu fitur dalam ekosistem MyUnila, menggunakan login SSO ID Unila, dan user sistem direpresentasikan sebagai unit kerja.

## 2. Prinsip Arsitektur Data

Arsitektur data yang digunakan:

React -> Laravel -> PostgreSQL -> SQL Server

Penjelasan:

- React digunakan sebagai frontend.
- Laravel digunakan sebagai backend dan penghubung database.
- PostgreSQL digunakan sebagai database kerja CRUD lokal.
- SQL Server digunakan sebagai database resmi penyimpanan data lama dan data baru yang final.
- dbsikerma.sql digunakan sebagai sumber historis database SIKERMA lama.
- script and data sikerma.sql digunakan sebagai sumber SQL Server yang sudah disederhanakan.

PostgreSQL tidak diposisikan sebagai penyimpanan akhir. PostgreSQL menyimpan proses aplikasi seperti draft, usulan, validasi, status CRUD, status sinkronisasi, dan data kerja sementara. Setelah data valid atau approved, data final dikirim ke SQL Server.

## 3. Konsep Mapping Berlapis

Table mapping pada SIKERMA tidak hanya satu arah. Mapping harus dilihat dalam tiga lapisan:

1. dbsikerma.sql -> SQL Server
   Data lama SIKERMA ditarik dan disederhanakan ke tabel SQL Server.

2. SQL Server -> PostgreSQL
   Data referensi dan data yang dibutuhkan aplikasi dibaca atau disalin ke PostgreSQL sebagai database kerja.

3. PostgreSQL -> SQL Server
   Data baru hasil CRUD lokal dikirim kembali ke SQL Server setelah final.

Dengan konsep ini, PostgreSQL perlu menyimpan ID sumber dan status sinkronisasi agar hubungan data dengan SQL Server tetap dapat dilacak.

## 4. Kategori Mapping

Jenis mapping yang digunakan:

- langsung: kolom sumber langsung dipakai sebagai kolom tujuan.
- transformasi: nilai diubah format atau maknanya.
- gabungan: beberapa kolom sumber digabung menjadi satu kolom tujuan.
- split: satu tabel atau satu kolom sumber dipecah menjadi beberapa tabel tujuan.
- default: nilai tidak tersedia di sumber dan diisi nilai awal.
- input_baru: data tidak berasal dari sistem lama, tetapi diinput dari aplikasi baru.
- referensi: data tidak selalu disalin penuh, tetapi dipakai sebagai acuan dari SQL Server.

## 5. Daftar Tabel Sumber

### 5.1 Tabel Penting Dari dbsikerma.sql

Tabel lama SIKERMA yang relevan:

- tb_users.
- tb_unit_kerja.
- unit_kerja_simren.
- tb_country.
- tb_mitra.
- tb_klasifikasi_mitra.
- tb_bentuk_kegiatan.
- tb_status_kerjasama.
- tb_sumber_dana.
- tb_sasaran_program.
- tb_indikator.
- tb_target.
- tb_kersama_usulan.
- tb_kerjasama.
- tb_kerjasama_bentuk.
- tb_kerjasama_penggiat.
- tb_kerjasama_unit.
- tb_kegiatan.
- tb_pencairan.

Catatan: tabel teknis Laravel lama seperti cache, jobs, sessions, migrations, dan password_reset_tokens tidak menjadi sumber utama rancangan SIKERMA baru.

### 5.2 Tabel Penting Dari SQL Server

Tabel hasil penyederhanaan:

- kerjasama.mou.
- kerjasama.sms_kerjasama.
- kerjasama.unit_mapping.
- pdrd.dudi.
- pdrd.satuan_pendidikan.
- pdrd.sms.
- ref.aktifitas_kerjasama.
- ref.bentuk_kegiatan_kerjasama.
- ref.bidang_kerjasama.
- ref.kriteria_mitra.
- ref.status_kerjasama.
- ref.sumber_dana.
- ref.tingkat_kerjasama.

## 6. Daftar Tabel Target PostgreSQL

Tabel target PostgreSQL yang dirancang sebagai database kerja CRUD:

- tb_role.
- tb_users.
- tb_user_acces_logs.
- tb_unit_kerja.
- tb_unit_kerja_simren.
- tb_country.
- tb_status_kerjasama.
- tb_sumber_dana.
- tb_bentuk_kegiatan.
- tb_jenis_dokumen.
- tb_bidang_usaha.
- tb_klasifikasi_mitra.
- tb_sasaran_program.
- tb_indikator.
- tb_target_kategori.
- tb_target.
- tb_target_detail.
- tb_mitra.
- tb_kerjasama_usulan.
- tb_kerjasama.
- tb_kerjasama_bentuk.
- tb_kerjasama_lampiran.
- tb_kerjasama_termin.
- tb_kerjasama_anggota.
- tb_kerjasama_penggiat.
- tb_kegiatan.
- tb_kegiatan_lampiran.
- tb_pencairan.
- tb_pencairan_dokumen.

## 7. Mapping User, SSO, dan Unit Kerja

### 7.1 Konsep

User SIKERMA tidak dibuat melalui registrasi manual. User berasal dari SSO ID Unila. Pada tahap lokal, SSO ID Unila dapat disimulasikan terlebih dahulu.

User SIKERMA adalah unit kerja atau pengguna yang mewakili unit kerja. Unit kerja terdiri dari 8 fakultas, 3 UPA, 7 biro, dan 1 pascasarjana.

Relasi konsep:

SSO ID Unila -> tb_users -> tb_unit_kerja -> hak akses SIKERMA

### 7.2 Mapping User

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| SSO Unila / MyUnila | id_pengguna | tb_users | myunila_id_pengguna | referensi | ID pengguna dari MyUnila |
| SSO Unila / MyUnila | sso_id | tb_users | sso_id | langsung | Identitas login resmi Unila |
| SSO Unila / MyUnila | email | tb_users | email | langsung | Email user |
| SSO Unila / MyUnila | name | tb_users | name | langsung | Nama user |
| tb_unit_kerja / unit master lokal | id_unit_kerja | tb_users | id_unit_kerja | referensi | Unit kerja user |
| tb_role | id_role | tb_users | role_id | referensi | Hak akses di fitur SIKERMA |
| Sistem lokal | aktif | tb_users | is_active | default | Penanda user aktif |

Catatan: tb_users lama dari dbsikerma.sql memiliki username dan password, tetapi untuk rancangan baru password lokal tidak menjadi sumber utama karena autentikasi mengikuti SSO ID Unila.

### 7.3 Mapping Unit Kerja

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_unit_kerja | id | tb_unit_kerja | legacy_id | referensi | ID unit lama SIKERMA |
| dbsikerma.tb_unit_kerja | id_unit_utama | tb_unit_kerja | id_unit_parent | transformasi | Relasi induk unit |
| dbsikerma.tb_unit_kerja | kode_unit | tb_unit_kerja | kode_unit | langsung | Kode unit |
| dbsikerma.tb_unit_kerja | unit | tb_unit_kerja | nama_unit | langsung | Nama unit kerja |
| dbsikerma.tb_unit_kerja | nama_pendek | tb_unit_kerja | nama_pendek | langsung | Nama singkat |
| dbsikerma.tb_unit_kerja | level | tb_unit_kerja | jenis_unit | transformasi | Dipetakan menjadi fakultas, upa, biro, pascasarjana, atau subunit |
| kerjasama.unit_mapping | id_unit_mapping | tb_unit_kerja | sqlserver_reference_id | referensi | ID mapping unit di SQL Server |
| kerjasama.unit_mapping | sikerma_unit_id | tb_unit_kerja | legacy_id | referensi | ID unit SIKERMA lama hasil mapping |
| kerjasama.unit_mapping | kode_unit | tb_unit_kerja | kode_unit | langsung | Kode unit hasil mapping |
| kerjasama.unit_mapping | unit_nama | tb_unit_kerja | nama_unit | langsung | Nama unit hasil mapping |
| kerjasama.unit_mapping | nama_pendek | tb_unit_kerja | nama_pendek | langsung | Nama pendek hasil mapping |
| pdrd.sms | id_sms | tb_unit_kerja | sqlserver_sms_id | referensi | ID prodi/unit akademik |
| pdrd.sms | nm_lemb | tb_unit_kerja | nama_unit | langsung | Nama lembaga/prodi |
| pdrd.sms | singkatan | tb_unit_kerja | nama_pendek | langsung | Singkatan |

Catatan: pada SQL Server terdapat kolom kerjasama.unit_mapping.sikerma_unit_id. Kolom tersebut sebaiknya disimpan sebagai legacy_id atau source_id agar data PostgreSQL dapat dilacak ke unit lama.

## 8. Mapping Master Referensi

### 8.1 Status Kerja Sama

| Sumber Lama | Sumber SQL Server | Target PostgreSQL | Mapping |
|---|---|---|---|
| dbsikerma.tb_status_kerjasama.id | ref.status_kerjasama.id_stat_kerjasama | tb_status_kerjasama.legacy_id / sqlserver_reference_id | ID referensi |
| dbsikerma.tb_status_kerjasama.status | ref.status_kerjasama.nm_stat_kerjasama | tb_status_kerjasama.status | Nama status |
| dbsikerma.tb_status_kerjasama.expired_date | ref.status_kerjasama.expired_date | tb_status_kerjasama.is_active | Transformasi aktif/tidak aktif |

### 8.2 Sumber Dana

| Sumber Lama | Sumber SQL Server | Target PostgreSQL | Mapping |
|---|---|---|---|
| dbsikerma.tb_sumber_dana.id | ref.sumber_dana.id_sumber_dana | tb_sumber_dana.legacy_id / sqlserver_reference_id | ID referensi |
| dbsikerma.tb_sumber_dana.sumber_dana | ref.sumber_dana.nm_sumber_dana | tb_sumber_dana.nama_sumber_dana | Nama sumber dana |
| dbsikerma.tb_sumber_dana.expired_date | ref.sumber_dana.expired_date | tb_sumber_dana.is_active | Transformasi aktif/tidak aktif |

### 8.3 Bentuk Kegiatan

| Sumber Lama | Sumber SQL Server | Target PostgreSQL | Mapping |
|---|---|---|---|
| dbsikerma.tb_bentuk_kegiatan.id | ref.bentuk_kegiatan_kerjasama.id_bntk_giat_kerjasama | tb_bentuk_kegiatan.legacy_id / sqlserver_reference_id | ID referensi |
| dbsikerma.tb_bentuk_kegiatan.bentuk_kegiatan | ref.bentuk_kegiatan_kerjasama.nm_bntk_giat_kerjasama | tb_bentuk_kegiatan.nama_bentuk_kegiatan | Nama bentuk kegiatan |
| dbsikerma.tb_bentuk_kegiatan.expired_date | ref.bentuk_kegiatan_kerjasama.expired_date | tb_bentuk_kegiatan.is_active | Transformasi aktif/tidak aktif |

### 8.4 Bidang Usaha atau Bidang Kerja Sama

| Sumber Lama | Sumber SQL Server | Target PostgreSQL | Mapping |
|---|---|---|---|
| dbsikerma.tb_kerjasama.id_bidang / tb_kersama_usulan.id_bidang | ref.bidang_kerjasama.id_bid_kerjasama | tb_bidang_usaha.legacy_id / sqlserver_reference_id | ID referensi |
| - | ref.bidang_kerjasama.nm_bid_kerjasama | tb_bidang_usaha.nama_bidang_usaha | Nama bidang |
| - | ref.bidang_kerjasama.expired_date | tb_bidang_usaha.is_active | Transformasi aktif/tidak aktif |

### 8.5 Klasifikasi Mitra

| Sumber Lama | Sumber SQL Server | Target PostgreSQL | Mapping |
|---|---|---|---|
| dbsikerma.tb_klasifikasi_mitra.id | ref.kriteria_mitra.id_kriteria_mitra | tb_klasifikasi_mitra.legacy_id / sqlserver_reference_id | ID referensi |
| dbsikerma.tb_klasifikasi_mitra.jenis | - | tb_klasifikasi_mitra.jenis | Jenis mitra |
| dbsikerma.tb_klasifikasi_mitra.klasifikasi | ref.kriteria_mitra.nm_kriteria_mitra | tb_klasifikasi_mitra.klasifikasi | Nama klasifikasi |
| dbsikerma.tb_klasifikasi_mitra.bobot | - | tb_klasifikasi_mitra.bobot | Bobot klasifikasi |

### 8.6 Sasaran Program dan Indikator

| Sumber Lama | Sumber SQL Server | Target PostgreSQL | Mapping |
|---|---|---|---|
| dbsikerma.tb_sasaran_program.id | - | tb_sasaran_program.legacy_id | ID sasaran lama |
| dbsikerma.tb_sasaran_program.sasaran | - | tb_sasaran_program.sasaran | Nama sasaran |
| dbsikerma.tb_sasaran_program.level | - | tb_sasaran_program.level | Level sasaran |
| dbsikerma.tb_indikator.id | - | tb_indikator.legacy_id | ID indikator lama |
| dbsikerma.tb_indikator.id_sasaran | - | tb_indikator.id_sasaran_program | Relasi ke sasaran |
| dbsikerma.tb_indikator.indikator | - | tb_indikator.indikator | Nama indikator |
| dbsikerma.tb_indikator.volume | - | tb_indikator.default_volume | Volume default |
| dbsikerma.tb_indikator.satuan | - | tb_indikator.default_satuan | Satuan default |

## 9. Mapping Mitra

Mitra pada PostgreSQL dapat berasal dari dbsikerma.tb_mitra, SQL Server pdrd.dudi, atau data cadangan dari kerjasama.mou.

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_mitra | id | tb_mitra | legacy_id | referensi | ID mitra lama |
| pdrd.dudi | id_dudi | tb_mitra | sqlserver_reference_id | referensi | ID mitra SQL Server |
| dbsikerma.tb_mitra | id_klasifikasi | tb_mitra | id_klasifikasi_mitra | referensi | Klasifikasi mitra |
| dbsikerma.tb_mitra | id_country | tb_mitra | id_country | referensi | Negara mitra |
| dbsikerma.tb_mitra | id_bidang_usaha | tb_mitra | id_bidang_usaha | referensi | Bidang usaha mitra |
| dbsikerma.tb_mitra | nama | tb_mitra | nama | langsung | Nama mitra |
| pdrd.dudi | nm_lemb | tb_mitra | nama | langsung | Nama lembaga mitra |
| kerjasama.mou | nm_dudi | tb_mitra | nama | cadangan | Dipakai jika id_dudi tidak tersedia |
| dbsikerma.tb_mitra | email | tb_mitra | email | langsung | Email mitra |
| pdrd.dudi | email | tb_mitra | email | langsung | Email mitra SQL Server |
| dbsikerma.tb_mitra | npwp | tb_mitra | npwp | langsung | NPWP |
| pdrd.dudi | npwp | tb_mitra | npwp | langsung | NPWP SQL Server |
| kerjasama.mou | npwp_dudi | tb_mitra | npwp | cadangan | NPWP dari tabel MOU |
| dbsikerma.tb_mitra | alamat | tb_mitra | alamat | langsung | Alamat lama |
| pdrd.dudi | jln, rt, rw, ds_kel, kode_pos | tb_mitra | alamat | gabungan | Alamat lengkap |
| dbsikerma.tb_mitra | provinsi | tb_mitra | provinsi | langsung | Provinsi |
| dbsikerma.tb_mitra | tlp | tb_mitra | tlp | langsung | Telepon |
| pdrd.dudi | no_tel | tb_mitra | tlp | langsung | Telepon SQL Server |
| kerjasama.mou | tel_kantor | tb_mitra | tlp | cadangan | Telepon dari tabel MOU |
| dbsikerma.tb_mitra | web | tb_mitra | web | langsung | Website |
| pdrd.dudi | website | tb_mitra | web | langsung | Website SQL Server |

## 10. Mapping Kerja Sama

Tabel utama PostgreSQL adalah tb_kerjasama. Data berasal dari dbsikerma.tb_kerjasama, kerjasama.mou, dan kerjasama.sms_kerjasama.

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kerjasama | id | tb_kerjasama | legacy_id | referensi | ID kerja sama lama MySQL |
| kerjasama.mou | id_mou | tb_kerjasama | sqlserver_reference_id | referensi | ID kerja sama SQL Server |
| dbsikerma.tb_kerjasama | id_status | tb_kerjasama | id_status_kerjasama | referensi | Status kerja sama |
| kerjasama.sms_kerjasama | id_stat_kerjasama | tb_kerjasama | id_status_kerjasama | referensi | Status dari SQL Server |
| dbsikerma.tb_kerjasama | id_jenis_dokumen | tb_kerjasama | id_jenis_dokumen | referensi | Jenis dokumen |
| kerjasama.mou | id_jenis_dokumen | tb_kerjasama | id_jenis_dokumen | referensi | Jenis dokumen SQL Server |
| dbsikerma.tb_kerjasama | id_sumber_dana | tb_kerjasama | id_sumber_dana | referensi | Sumber dana |
| kerjasama.sms_kerjasama | id_sumber_dana | tb_kerjasama | id_sumber_dana | referensi | Sumber dana SQL Server |
| dbsikerma.tb_kerjasama | nomor_dokumen | tb_kerjasama | nomor_dokumen | langsung | Nomor dokumen |
| kerjasama.mou | sk_mou | tb_kerjasama | nomor_dokumen | langsung | Nomor dokumen dari MOU |
| dbsikerma.tb_kerjasama | judul_kerjasama | tb_kerjasama | judul_kerjasama | langsung | Judul kerja sama |
| kerjasama.mou | judul_mou | tb_kerjasama | judul_kerjasama | langsung | Judul kerja sama SQL Server |
| dbsikerma.tb_kerjasama | deskripsi | tb_kerjasama | deskripsi | langsung | Deskripsi |
| kerjasama.mou | uraian_mou | tb_kerjasama | deskripsi | langsung | Uraian kerja sama |
| dbsikerma.tb_kerjasama | tgl_awal | tb_kerjasama | tgl_awal | langsung | Tanggal mulai |
| kerjasama.mou | tgl_mulai | tb_kerjasama | tgl_awal | langsung | Tanggal mulai SQL Server |
| dbsikerma.tb_kerjasama | tgl_berakhir | tb_kerjasama | tgl_berakhir | langsung | Tanggal akhir |
| kerjasama.mou | tgl_selesai | tb_kerjasama | tgl_berakhir | langsung | Tanggal akhir SQL Server |
| dbsikerma.tb_kerjasama | anggaran | tb_kerjasama | anggaran | langsung | Nilai anggaran |
| kerjasama.sms_kerjasama | besaran_kerjasama | tb_kerjasama | anggaran | langsung | Nilai kerja sama SQL Server |
| dbsikerma.tb_kerjasama | verif_status | tb_kerjasama | verif_status | langsung | Status verifikasi |
| dbsikerma.tb_kerjasama | verif_at | tb_kerjasama | verif_at | langsung | Waktu verifikasi |
| dbsikerma.tb_kerjasama | verif_note | tb_kerjasama | verif_note | langsung | Catatan verifikasi |
| dbsikerma.tb_kerjasama | create_on | tb_kerjasama | created_at | transformasi | Tanggal dibuat |
| kerjasama.mou | create_date | tb_kerjasama | created_at | transformasi | Tanggal dibuat SQL Server |
| dbsikerma.tb_kerjasama | update_on | tb_kerjasama | updated_at | transformasi | Tanggal diperbarui |
| kerjasama.mou | last_update | tb_kerjasama | updated_at | transformasi | Tanggal diperbarui SQL Server |
| Sistem lokal | - | tb_kerjasama | crud_status | default | draft, submitted, approved, rejected |
| Sistem lokal | - | tb_kerjasama | sync_status | default | pending, synced, failed |
| Sistem lokal | - | tb_kerjasama | synced_at | input_baru | Waktu sinkron ke SQL Server |
| Sistem lokal | - | tb_kerjasama | sync_error | input_baru | Pesan error sinkronisasi |

Catatan: pada PostgreSQL, id_kerjasama sebaiknya menjadi UUID internal. ID lama disimpan pada legacy_id dan sqlserver_reference_id.

## 11. Mapping Usulan Kerja Sama

Usulan kerja sama pada PostgreSQL berasal dari data lama dbsikerma.tb_kersama_usulan dan input baru aplikasi.

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kersama_usulan | id | tb_kerjasama_usulan | legacy_id | referensi | ID usulan lama |
| dbsikerma.tb_kersama_usulan | id_user_pengusul | tb_kerjasama_usulan | id_user | referensi | User pengusul |
| dbsikerma.tb_kersama_usulan | unit_kerja | tb_kerjasama_usulan | id_unit_kerja | transformasi | Dicocokkan ke master unit kerja |
| dbsikerma.tb_kersama_usulan | mitra | tb_kerjasama_usulan | id_mitra | transformasi | Dicocokkan atau dibuat mitra baru |
| dbsikerma.tb_kersama_usulan | id_country | tb_kerjasama_usulan | id_country | referensi | Negara |
| dbsikerma.tb_kersama_usulan | id_bentuk | tb_kerjasama_usulan | id_bentuk_kegiatan | referensi | Bentuk kegiatan |
| dbsikerma.tb_kersama_usulan | id_bidang | tb_kerjasama_usulan | id_bidang_usaha | referensi | Bidang |
| dbsikerma.tb_kersama_usulan | judul | tb_kerjasama_usulan | judul | langsung | Judul usulan |
| dbsikerma.tb_kersama_usulan | status | tb_kerjasama_usulan | status_usulan | langsung | Status usulan |
| dbsikerma.tb_kersama_usulan | nama_pengusul | tb_kerjasama_usulan | nama_usulan | langsung | Nama pengusul |
| dbsikerma.tb_kersama_usulan | email | tb_kerjasama_usulan | email_pengusul | langsung | Email pengusul |
| dbsikerma.tb_kersama_usulan | deskripsi | tb_kerjasama_usulan | deskripsi | langsung | Deskripsi usulan |
| dbsikerma.tb_kersama_usulan | create_at | tb_kerjasama_usulan | created_at | transformasi | Tanggal dibuat |

## 12. Mapping Bentuk, Anggota, Penggiat, Termin, dan Lampiran Kerja Sama

### 12.1 Bentuk Kerja Sama

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kerjasama_bentuk | id | tb_kerjasama_bentuk | legacy_id | referensi | ID lama |
| dbsikerma.tb_kerjasama_bentuk | id_kerjasama | tb_kerjasama_bentuk | id_kerjasama | referensi | Relasi kerja sama |
| dbsikerma.tb_kerjasama_bentuk | id_bentuk | tb_kerjasama_bentuk | id_bentuk_kegiatan | referensi | Bentuk kegiatan |
| dbsikerma.tb_kerjasama_bentuk | id_sasaran | tb_kerjasama_bentuk | id_sasaran_program | referensi | Sasaran program |
| dbsikerma.tb_kerjasama_bentuk | id_indikator | tb_kerjasama_bentuk | id_indikator | referensi | Indikator |
| dbsikerma.tb_kerjasama_bentuk | penerimaan | tb_kerjasama_bentuk | penerimaan | langsung | Nilai penerimaan |
| dbsikerma.tb_kerjasama_bentuk | volume | tb_kerjasama_bentuk | volume | langsung | Volume |
| dbsikerma.tb_kerjasama_bentuk | satuan | tb_kerjasama_bentuk | satuan | langsung | Satuan |
| kerjasama.sms_kerjasama | id_bntk_giat_kerjasama | tb_kerjasama_bentuk | id_bentuk_kegiatan | referensi | Bentuk kegiatan SQL Server |
| kerjasama.sms_kerjasama | besaran_kerjasama | tb_kerjasama_bentuk | penerimaan | langsung | Nilai kerja sama |

### 12.2 Anggota Kerja Sama

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kerjasama_unit | id_kerjasama | tb_kerjasama_anggota | id_kerjasama | referensi | Relasi kerja sama |
| dbsikerma.tb_kerjasama_unit | id_unit_pelaksana | tb_kerjasama_anggota | id_unit_kerja | referensi | Unit pelaksana |
| dbsikerma.tb_kerjasama_unit | id_unit_utama | tb_kerjasama_anggota | id_unit_kerja | referensi | Unit utama jika diperlukan |
| dbsikerma.tb_kerjasama | dosen_anggota | tb_kerjasama_anggota | nama | split | Dipecah menjadi anggota bertipe dosen |
| dbsikerma.tb_kerjasama | mhs_anggota | tb_kerjasama_anggota | nama | split | Dipecah menjadi anggota bertipe mahasiswa |
| kerjasama.sms_kerjasama | id_sms | tb_kerjasama_anggota | id_unit_kerja | referensi | Unit/prodi dari SQL Server |

### 12.3 Penggiat Kerja Sama

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kerjasama_penggiat | id | tb_kerjasama_penggiat | legacy_id | referensi | ID lama |
| dbsikerma.tb_kerjasama_penggiat | id_kerjasama | tb_kerjasama_penggiat | id_kerjasama | referensi | Relasi kerja sama |
| dbsikerma.tb_kerjasama_penggiat | id_mitra | tb_kerjasama_penggiat | id_mitra | referensi | Relasi mitra |
| dbsikerma.tb_kerjasama_penggiat | pihak | tb_kerjasama_penggiat | pihak | langsung | Pihak kerja sama |
| dbsikerma.tb_kerjasama_penggiat | nama_penandatangan | tb_kerjasama_penggiat | nama_penandatangan | langsung | Nama penandatangan |
| dbsikerma.tb_kerjasama_penggiat | jabatan_penandatangan | tb_kerjasama_penggiat | jabatan_penandatangan | langsung | Jabatan penandatangan |
| dbsikerma.tb_kerjasama_penggiat | nama_pj | tb_kerjasama_penggiat | nama_pj | langsung | Nama penanggung jawab |
| dbsikerma.tb_kerjasama_penggiat | jabatan_pj | tb_kerjasama_penggiat | jabatan_pj | langsung | Jabatan penanggung jawab |
| kerjasama.mou | cp | tb_kerjasama_penggiat | nama_pj | cadangan | Contact person dari MOU |
| kerjasama.mou | jab_cp | tb_kerjasama_penggiat | jabatan_pj | cadangan | Jabatan contact person |

### 12.4 Termin Kerja Sama

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kerjasama | bulan_termin1 | tb_kerjasama_termin | bulan | split | Menjadi termin_ke 1 |
| dbsikerma.tb_kerjasama | tahun_termin1 | tb_kerjasama_termin | tahun | split | Menjadi termin_ke 1 |
| dbsikerma.tb_kerjasama | anggaran_termin1 | tb_kerjasama_termin | anggaran | split | Menjadi termin_ke 1 |
| dbsikerma.tb_kerjasama | bulan_termin2 | tb_kerjasama_termin | bulan | split | Menjadi termin_ke 2 |
| dbsikerma.tb_kerjasama | tahun_termin2 | tb_kerjasama_termin | tahun | split | Menjadi termin_ke 2 |
| dbsikerma.tb_kerjasama | anggaran_termin2 | tb_kerjasama_termin | anggaran | split | Menjadi termin_ke 2 |
| dbsikerma.tb_kerjasama | bulan_termin3 | tb_kerjasama_termin | bulan | split | Menjadi termin_ke 3 |
| dbsikerma.tb_kerjasama | tahun_termin3 | tb_kerjasama_termin | tahun | split | Menjadi termin_ke 3 |
| dbsikerma.tb_kerjasama | anggaran_termin3 | tb_kerjasama_termin | anggaran | split | Menjadi termin_ke 3 |

### 12.5 Lampiran Kerja Sama

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kerjasama | file_dokumen | tb_kerjasama_lampiran | file_path | split | Lampiran dokumen utama |
| dbsikerma.tb_kerjasama | file_kontrak | tb_kerjasama_lampiran | file_path | split | Lampiran kontrak |
| dbsikerma.tb_kerjasama | file_kak | tb_kerjasama_lampiran | file_path | split | Lampiran KAK |
| dbsikerma.tb_kerjasama | file_rab | tb_kerjasama_lampiran | file_path | split | Lampiran RAB |
| dbsikerma.tb_kerjasama | link_dokumen | tb_kerjasama_lampiran | link_url | split | Link dokumen |
| Sistem baru | - | tb_kerjasama_lampiran | uploaded_by | input_baru | User yang upload |

## 13. Mapping Kegiatan

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_kegiatan | id_kegiatan | tb_kegiatan | legacy_id | referensi | ID kegiatan lama |
| dbsikerma.tb_kegiatan | id_kerjasama | tb_kegiatan | id_kerjasama | referensi | Relasi kerja sama |
| dbsikerma.tb_kegiatan | id_bentuk_kegiatan | tb_kegiatan | id_bentuk_kegiatan | referensi | Bentuk kegiatan |
| dbsikerma.tb_kegiatan | id_unit | tb_kegiatan | id_unit_kerja | referensi | Unit kerja |
| dbsikerma.tb_kegiatan | judul_kegiatan | tb_kegiatan | judul_kegiatan | langsung | Judul kegiatan |
| dbsikerma.tb_kegiatan | tgl_kegiatan | tb_kegiatan | tgl_kegiatan | langsung | Tanggal kegiatan |
| dbsikerma.tb_kegiatan | jumlah_anggaran | tb_kegiatan | jumlah_anggaran | langsung | Anggaran kegiatan |
| dbsikerma.tb_kegiatan | status_validasi | tb_kegiatan | status_validasi | langsung | Status validasi |
| dbsikerma.tb_kegiatan | file_laporan | tb_kegiatan_lampiran | file_path | split | Lampiran laporan kegiatan |

## 14. Mapping Pencairan

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_pencairan | id_pencairan | tb_pencairan | legacy_id | referensi | ID pencairan lama |
| dbsikerma.tb_pencairan | id_unit | tb_pencairan | id_unit_kerja | referensi | Unit kerja |
| dbsikerma.tb_pencairan | id_kerjasama | tb_pencairan | id_kerjasama | referensi | Relasi kerja sama |
| dbsikerma.tb_pencairan | penanggungjawab | tb_pencairan | penanggung_jawab | langsung | Penanggung jawab |
| dbsikerma.tb_pencairan | jml_trf_mitra | tb_pencairan | jml_trf_mitra | langsung | Jumlah transfer mitra |
| dbsikerma.tb_pencairan | jml_dicairkan | tb_pencairan | jml_dicairkan | langsung | Jumlah dicairkan |
| dbsikerma.tb_pencairan | status | tb_pencairan | status | langsung | Status pencairan |
| dbsikerma.tb_pencairan | surat_pengajuan | tb_pencairan_dokumen | file_path | split | Dokumen surat pengajuan |
| dbsikerma.tb_pencairan | sptjm | tb_pencairan_dokumen | file_path | split | Dokumen SPTJM |
| dbsikerma.tb_pencairan | bukti_trf | tb_pencairan_dokumen | file_path | split | Bukti transfer |
| dbsikerma.tb_pencairan | buku_rekening | tb_pencairan_dokumen | file_path | split | Buku rekening |
| dbsikerma.tb_pencairan | rab | tb_pencairan_dokumen | file_path | split | RAB |
| dbsikerma.tb_pencairan | laporan | tb_pencairan_dokumen | file_path | split | Laporan |
| dbsikerma.tb_pencairan | no_sp2d | tb_pencairan_dokumen | nomor_dokumen | split | Nomor SP2D |
| dbsikerma.tb_pencairan | tgl_sp2d | tb_pencairan_dokumen | tanggal_dokumen | split | Tanggal SP2D |
| dbsikerma.tb_pencairan | no_spp | tb_pencairan_dokumen | nomor_dokumen | split | Nomor SPP |
| dbsikerma.tb_pencairan | tgl_spp | tb_pencairan_dokumen | tanggal_dokumen | split | Tanggal SPP |

## 15. Mapping Target

Tabel target lama menyimpan beberapa jenis target dalam kolom berbeda. Pada rancangan PostgreSQL, data ini lebih baik dinormalisasi menjadi tb_target dan tb_target_detail.

| Sumber | Kolom Sumber | Target PostgreSQL | Kolom Target | Jenis | Keterangan |
|---|---|---|---|---|---|
| dbsikerma.tb_target | id | tb_target | legacy_id | referensi | ID target lama |
| dbsikerma.tb_target | id_unit | tb_target | id_unit_kerja | referensi | Unit kerja |
| dbsikerma.tb_target | tahun | tb_target | tahun | langsung | Tahun target |
| dbsikerma.tb_target | status | tb_target | status | langsung | Status target |
| dbsikerma.tb_target | create_by | tb_target | created_by | referensi | Pembuat target |
| dbsikerma.tb_target | mou | tb_target_detail | nilai_target | split | Kategori target MOU |
| dbsikerma.tb_target | moa | tb_target_detail | nilai_target | split | Kategori target MOA |
| dbsikerma.tb_target | ia | tb_target_detail | nilai_target | split | Kategori target IA |
| dbsikerma.tb_target | aktif | tb_target_detail | nilai_target | split | Kategori aktif |
| dbsikerma.tb_target | kadaluarsa | tb_target_detail | nilai_target | split | Kategori kadaluarsa |
| dbsikerma.tb_target | perpanjangan | tb_target_detail | nilai_target | split | Kategori perpanjangan |
| dbsikerma.tb_target | tidak_aktif | tb_target_detail | nilai_target | split | Kategori tidak aktif |

Kategori target yang perlu dibuat di tb_target_kategori:

- MOU.
- MOA.
- IA.
- Aktif.
- Kadaluarsa.
- Perpanjangan.
- Tidak Aktif.

## 16. Mapping PostgreSQL Ke SQL Server Final

Saat data di PostgreSQL sudah approved, Laravel mengirim data final ke SQL Server.

### 16.1 Mapping Kerja Sama Final

| Sumber PostgreSQL | Target SQL Server | Keterangan |
|---|---|---|
| tb_kerjasama.sqlserver_reference_id | kerjasama.mou.id_mou | Dipakai untuk update jika data sudah ada |
| tb_kerjasama.nomor_dokumen | kerjasama.mou.sk_mou | Nomor dokumen |
| tb_kerjasama.judul_kerjasama | kerjasama.mou.judul_mou | Judul MOU |
| tb_kerjasama.deskripsi | kerjasama.mou.uraian_mou | Uraian |
| tb_kerjasama.tgl_awal | kerjasama.mou.tgl_mulai | Tanggal mulai |
| tb_kerjasama.tgl_berakhir | kerjasama.mou.tgl_selesai | Tanggal selesai |
| tb_kerjasama.id_jenis_dokumen | kerjasama.mou.id_jenis_dokumen | Jenis dokumen |
| tb_kerjasama.created_at | kerjasama.mou.create_date | Tanggal dibuat |
| tb_kerjasama.updated_at | kerjasama.mou.last_update | Tanggal diperbarui |
| tb_kerjasama.id_status_kerjasama | kerjasama.sms_kerjasama.id_stat_kerjasama | Status kerja sama |
| tb_kerjasama.id_sumber_dana | kerjasama.sms_kerjasama.id_sumber_dana | Sumber dana |
| tb_kerjasama.anggaran | kerjasama.sms_kerjasama.besaran_kerjasama | Nilai kerja sama |
| tb_kerjasama_bentuk.id_bentuk_kegiatan | kerjasama.sms_kerjasama.id_bntk_giat_kerjasama | Bentuk kegiatan |

### 16.2 Aturan Sinkronisasi

Aturan yang disarankan:

1. Data di PostgreSQL harus berstatus approved sebelum dikirim ke SQL Server.
2. Jika data baru, Laravel membuat record baru di SQL Server.
3. Jika data lama, Laravel melakukan update berdasarkan sqlserver_reference_id.
4. Jika sinkronisasi berhasil, sync_status di PostgreSQL menjadi synced.
5. Jika gagal, sync_status menjadi failed dan sync_error diisi pesan error.

## 17. Rekomendasi Tambahan Untuk ERD PostgreSQL

Agar sesuai dengan konsep PostgreSQL sebagai database kerja CRUD, tabel transaksi utama sebaiknya memiliki kolom tambahan:

- legacy_id.
- legacy_table.
- sqlserver_reference_id.
- source_last_sync.
- crud_status.
- sync_status.
- synced_at.
- sync_error.
- created_by.
- updated_by.

Tabel yang perlu memiliki atribut tersebut:

- tb_kerjasama.
- tb_kerjasama_usulan.
- tb_mitra.
- tb_kegiatan.
- tb_pencairan.
- tb_target.

## 18. Kesimpulan

Table mapping SIKERMA harus mengikuti posisi sistem terbaru:

- dbsikerma.sql adalah sumber historis database lama.
- SQL Server adalah hasil penyederhanaan sekaligus penyimpanan final.
- PostgreSQL adalah database kerja CRUD lokal.
- User berasal dari SSO ID Unila dan terhubung ke unit kerja.
- Data baru diproses di PostgreSQL, lalu dikirim ke SQL Server setelah final.

Dengan mapping ini, rancangan ERD PostgreSQL dapat disusun lebih tepat karena tidak hanya menyalin database lama, tetapi menyesuaikan fungsi PostgreSQL sebagai database proses aplikasi SIKERMA lokal sebelum digabung ke MyUnila.
