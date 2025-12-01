# TP10DPBO2425C1
TUGAS PRAKTIKUM 10 DPBO MVVM PHP  
Bintang Fajar Putra Pamungkas (2405073) – Ilmu Komputer C1  
Universitas Pendidikan Indonesia

Aplikasi berbasis web untuk mengelola data **Game**, **Tim**, **Pemain**, dan **Jadwal Pertandingan** pada sebuah **Turnamen Esports Kampus**.  
Program dibangun menggunakan bahasa pemrograman **PHP Native** dengan menerapkan pola arsitektur **MVVM (Model – View – ViewModel)** dan **CRUD lengkap** untuk seluruh tabel.

---

## JANJI
Saya Bintang Fajar Putra Pamungkas mengerjakan evaluasi Tugas Praktikum 10 dalam mata kuliah Desain Pemrograman Berbasis Objek untuk keberkahan-Nya. Oleh karena itu, saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## 🚀 Fitur Utama
✔ **CRUD Game**  
✔ **CRUD Tim**  
✔ **CRUD Pemain**  
✔ **CRUD Jadwal Pertandingan**  
✔ **Relasi Antar Tabel** (Primary Key – Foreign Key)  
✔ **UI/UX Modern Tema Esports (Dark Mode)**  
✔ **Data Binding (Live Preview) pada Form Matches**  
✔ **Routing Menu Navigasi**  
✔ **Dashboard Interaktif**

---

## 📂 Desain & Struktur Program
Program memisahkan komponen ke dalam **3 layer utama**:

| Layer | Peran |
|-------|-------|
| **Model** | Berisi query SQL & akses database |
| **View** | Menampilkan antarmuka ke pengguna |
| **ViewModel** | Menengahi komunikasi View ↔ Model |

### Struktur Folder
```
/TP10DPBO2425C1
│
├── Programs/                  # Isi aplikasi web (kode project utama)
│   │
│   ├── index.php
│   │
│   ├── config/
│   │   └── database.php       # Koneksi database (PDO)
│   │
│   ├── models/
│   ├── viewmodels/
│   ├── views/
│   │   ├── layout/
│   │   ├── dashboard.php
│   │   ├── games/
│   │   ├── teams/
│   │   ├── players/
│   │   └── matches/
│   ├── database/
│   └── assets/
│
└── Documentation/             # Video demo

```
---

## 🔄 Alur Program (Program Flow)

1. User membuka `index.php`
2. Routing membaca URL parameter `?page=`
   * `page=games` → halaman Game
   * `page=teams` → halaman Tim
   * `page=players` → halaman Pemain
   * `page=matches` → halaman Jadwal Pertandingan
   * jika kosong → masuk ke Dashboard
3. ViewModel menyiapkan data dari Model
4. View menampilkan UI sesuai data yang diberikan ViewModel
5. Untuk operasi CRUD:
   * Form → `POST` → `index.php` → ViewModel
   * ViewModel memanggil fungsi Model (create/update/delete)
   * Redirect ke halaman utama tabel setelah selesai

---

## 💿 Database
Aplikasi memerlukan database dengan **minimum 4 tabel**:

| Tabel | Kolom Minimum |
|-------|---------------|
| `games` | id, name, genre |
| `teams` | id, name, faculty |
| `players` | id, name, id_team |
| `matches` | id, id_game, id_team1, id_team2, match_date, venue |

Relasi utama:
- `players.id_team` → `teams.id`
- `matches.id_game` → `games.id`
- `matches.id_team1` & `matches.id_team2` → `teams.id`

<img width="863" height="299" alt="Screenshot 2025-12-01 at 19 28 47" src="https://github.com/user-attachments/assets/81fb31bd-5a65-44d1-97dd-6bdf97010466" />

---

## 📸 Demo

https://github.com/user-attachments/assets/a801e22a-6d88-483e-a75e-076187a1838c

---

## ✨ Kesimpulan
Tugas ini berhasil mempraktikkan:
- Arsitektur **MVVM**
- **CRUD + Relasi Database**
- **Separation of Concerns**
- **UI modern** dengan pengalaman pengguna yang baik
- **Data Binding** untuk meningkatkan interaktivitas form

---
