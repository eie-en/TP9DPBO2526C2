# ⡞⠳⣄⣀⣠⠞⢷ ֹ۪
<p align="center">
  <✦•┈๑⋅⋯ ⋯⋅๑┈•✦>
</p>
    
Saya Aghni Lutvia Sari dengan NIM 2508921 mengerjakan TP9 dalam mata kuliah DPBO untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## .✦ ݁˖ Penjelasan Design 

- **Design Program**
  
  Seperti yang udah ditugasin, project ini pakai MVP restrict. Di mana presenters jadi penengah antara view dan model, sehingga kedua bagian tersebut tidak interaksi secara langsung. 
  
  struktur direktorinya sebagai berikut :
  
```text
project/
├── index.php
├── indexJadwal.php
├── models/
│   ├── DB.php
│   ├── Jadwal.php
│   ├── Kandidat.php
│   ├── KontrakModel.php
│   ├── KontrakModelJadwal.php
│   ├── TabelJadwal.php
│   └── TabelKandidat.php
├── presenters/
│   ├── KontrakPresenter.php
│   ├── KontrakPresenterJadwal.php
│   ├── PresenterJadwal.php
│   └── PresenterKandidat.php
├── template/
│   ├── form.html
│   ├── formJadwal.html
│   ├── skin.html
│   └── skinJadwal.html
└── views/
    ├── KontrakView.php
    ├── ViewJadwal.php
    └── ViewKandidat.php
```


1. **Entry Point (`index.php` & `indexJadwal.php`):** Berperan sebagai pintu masuk utama yang menerima setiap request dari pengguna (baik `GET` untuk perpindahan halaman maupun `POST` untuk pengiriman form), lalu meneruskannya ke Presenter yang sesuai.


2. **Model (`models/`):** Mengelola seluruh urusan data dan database. File `DB.php` menangani koneksi PDO MariaDB dan eksekusi *prepared statement*. Class `Kandidat.php` dan `Jadwal.php` berfungsi sebagai representasi objek entitas, sedangkan `TabelKandidat.php` dan `TabelJadwal.php` berisi operasi CRUD ke database serta pemetaan hasil query menjadi objek.


3. **View (`views/` & `template/`):** Didesain sebagai *passive view* yang murni mengurus tampilan antarmuka tanpa logika bisnis maupun query database. `ViewKandidat.php` dan `ViewJadwal.php` membaca kerangka HTML dari folder `template/` (`skin*.html` untuk halaman tabel dan `form*.html` untuk halaman input), lalu mengganti token placeholder (`{{...}}`) dengan data yang sudah disiapkan Presenter.


4. **Presenter (`presenters/`):** Menjadi satu-satunya penghubung antara Model dan View. `PresenterKandidat.php` dan `PresenterJadwal.php` mengambil data mentah dari Model, mengolah logika tampilan (seperti merakit baris tabel HTML, menghitung total data, dan menyusun opsi dropdown kandidat), lalu mengirimkannya ke View untuk dirender.


5. **Kontrak Interface (`KontrakModel*`, `KontrakPresenter*`, `KontrakView`):** Setiap lapisan diikat oleh interface kontrak yang memisahkan spesifikasi antara modul Kandidat dan Jadwal (khusus `KontrakView` digunakan bersama karena method rendernya bersifat umum), sehingga struktur method pada setiap class tetap konsisten.

- **Database**
  
  Untuk tabel di sini ada dua, yaitu bawaan dari modul (tabel kandidat) dan yang saya tambah adalah tabel jadwal_interview. Atributnya standar ada `id` sebagai primary key, `kandidat` foreign key yang disambungkan dengan atribut id dari tabel kandidat constraint DELETE ON CASCADE dan UPDATE ON CASCADE, `tanggal` dimaksudkan tanggal interview dengan tipe data DATE, dan `waktu` berisi jam interview dengan tipe data TIME. 

## .✦ ݁˖ Flow Code

1. **Menampilkan Daftar Data (GET Default):** Ketika halaman `index.php` atau `indexJadwal.php` diakses tanpa parameter `screen`, file *entry point* akan langsung memanggil fungsi tampil data pada Presenter. Presenter kemudian meminta seluruh data dari Model (khusus jadwal menggunakan `JOIN` agar yang ditampilkan adalah nama kandidat, bukan ID-nya), merakit baris tabel HTML beserta tombol aksi, lalu mengirimkannya ke View untuk dirender ke template utama.

2. **Menampilkan Halaman Form (GET Screen):** Saat pengguna menekan tombol tambah (`?screen=add`) atau edit (`?screen=edit&id=...`), *entry point* meneruskannya ke fungsi tampil form di Presenter. Khusus pada mode edit, Presenter mengambil data lama berdasarkan ID melalui Model (serta menyiapkan opsi dropdown kandidat pada form jadwal), lalu mengirimkannya ke View untuk mengisi placeholder pada template form sebelum ditampilkan.

3. **Menyimpan, Mengubah, dan Menghapus Data (POST Action):** Ketika form disubmit atau tombol hapus ditekan, request masuk menggunakan metode `POST` dengan membawa parameter `action` (`tambah`, `ubah`, atau `hapus`). File *entry point* menangkap seluruh input dari `$_POST` dan meneruskannya ke Presenter untuk diproses ke database oleh Model menggunakan *prepared statement*, lalu melakukan *redirect* kembali ke halaman utama agar tabel langsung memperbarui data terbaru.


## Dokumentasi

https://github.com/user-attachments/assets/8cb744a7-f3be-482e-acd1-81d96dbcdf12 

<img width="1920" height="1080" alt="Screenshot (726)" src="https://github.com/user-attachments/assets/0ac32547-f6d3-46ad-b79d-413fbb4954e7" />

<img width="1920" height="1080" alt="Screenshot (725)" src="https://github.com/user-attachments/assets/fdaa17ac-4d71-4875-a391-592eeb7d6656" />

<img width="1920" height="1080" alt="Screenshot (724)" src="https://github.com/user-attachments/assets/7d79fb9e-cc99-4531-9438-06fc5f4f1e97" />

<img width="1920" height="1080" alt="Screenshot (723)" src="https://github.com/user-attachments/assets/030458e3-28ec-4e67-a704-058e0779d03d" />

<img width="1920" height="1080" alt="Screenshot (722)" src="https://github.com/user-attachments/assets/cbd2c30b-db3d-4e59-91b6-1663e44198a7" />

<img width="1920" height="1080" alt="Screenshot (721)" src="https://github.com/user-attachments/assets/4f1f8cd2-4804-4a9c-87c2-7e857f953de1" />


<p align="center">
  <✦•┈๑⋅⋯ ⋯⋅๑┈•✦>
</p>


