Perkenalkan kami dari kelompok berberbook yang beranggotakan : 
1. Alexander
2. Christian
3. Claresta
4. Yensen
   
Tugas ini digunakan untuk nilai SAS pada pelajaran PWL.

Aplikasi booking barbershop berbasis PHP dan MySQL untuk Rusdii BarberShop. Customer dapat memilih barber, layanan, gaya rambut, jadwal, dan cabang; sementara admin mengelola seluruh operasional melalui dashboard khusus.

Proyek ini dibuat untuk tugas Sumatif Akhir Semester


## Daftar Isi
- [Fitur](#fitur)
- [Akun Demo](#akun-demo)
- [Alur Penggunaan](#alur-penggunaan)
- [Keamanan](#keamanan)
- [Workflow GitHub](#workflow-github)
- [Troubleshooting](#troubleshooting)


## Fitur

### Halaman Publik

Situs publik memakai **satu halaman panjang** (`index.php`) yang bisa di-scroll atau dilompati lewat menu. Setiap bagian punya anchor sendiri sehingga terasa seperti slide, tetapi tetap satu halaman:

- **Home** (`#home`) dengan hero split-screen dan tombol langsung menuju booking.
- **Our Story** (`#our-story`) berisi cerita dan nilai barbershop.
- **Barber Choice** (`#barber-choice`) menampilkan 4 barber. Saat nama barber di-hover, foto dan informasi pratinjau berubah. Klik nama untuk membuka profil lengkap berisi statistik, grafik booking, layanan, ulasan, dan tombol booking.
- **Location** (`#location`) berisi daftar cabang dengan pencarian berdasarkan jalan/kota.
- **Contact** (`#contact`) berisi form pesan yang tersimpan ke database.
- **Profile** tetap menjadi halaman terpisah karena berisi data akun dan appointment.
- **Login & Register** dengan validasi dan password hashing.

### Area Customer

- **Profile** berisi ringkasan akun, statistik booking, dan appointment terdekat.
- **Edit Profile** untuk mengubah nama, email, nomor HP, gender, tanggal lahir, dan alamat.
- **Appointments** untuk melihat booking aktif dan membatalkannya.
- **History** untuk melihat booking selesai/dibatalkan serta memberi rating barber.
- **Settings** untuk mengatur notifikasi, privasi, mengganti password, dan menghapus akun.
- **Logout** dengan konfirmasi.
- **Booking** dengan pilihan barber, layanan, gaya rambut, tanggal, jam, lokasi, dan catatan.
- **Hasil Booking** menampilkan kode booking, harga, durasi, jadwal, barber, layanan, lokasi, dan status pembayaran.

### Area Admin

Admin masuk melalui dua lapis verifikasi: **email/username + admin code**, lalu melewati **loading screen** sebelum dashboard terbuka.

- **Dashboard**: ringkasan pendapatan, booking, barber, layanan terlaris, pesan customer, dan grafik 6 bulan.
- **Booking**: filter status/tanggal/pencarian, ubah status, ubah catatan, dan hapus booking.
- **Barbers**: CRUD barber, pilihan foto, status aktif/nonaktif, dan penugasan layanan.
- **Service**: CRUD layanan dan CRUD gaya rambut.
- **Customers**: pencarian, edit data customer, dan hapus customer.
- **Schedule**: CRUD jadwal barber per tanggal, termasuk status tersedia/off.
- **Payment**: CRUD pembayaran, filter status, dan ringkasan pendapatan.

## Akun Demo

| Peran | Email / Username | Password | Admin Code |
| --- | --- | --- | --- |
| Admin | `admin@rusdii.id` atau `admin` | `Admin123!` | `RUSDII2026` |
| Customer | `yensen@example.com` | `Customer123!` | - |
| Customer | `richard@example.com` | `Customer123!` | - |
| Customer | `clara@example.com` | `Customer123!` | - |
| Customer | `christian@example.com` | `Customer123!` | - |

> Tombol **Admin Access** hanya muncul di halaman Settings jika email customer terdaftar sebagai admin aktif pada tabel `admin`.

---

## Alur Penggunaan

### Customer

1. Buka **Home**, lalu scroll atau klik menu **Home / Our story / Barber Choice / Location / Contact** untuk melompat ke bagian yang diinginkan.
2. Hover nama barber untuk melihat foto dan ringkasannya.
3. Klik nama barber untuk melihat statistik dan memilih **Book**.
4. Login atau daftar jika belum punya akun.
5. Isi data booking: nama, nomor HP, barber, gaya rambut, layanan, tanggal, jam, dan lokasi.
6. Harga dan durasi muncul otomatis pada ringkasan.
7. Setelah submit, halaman hasil menampilkan kode booking dan detail appointment.
8. Kelola booking melalui **Profile → Appointments**, dan beri rating melalui **History**.

### Admin

1. Login sebagai customer admin, lalu buka **Profile → Settings**.
2. Klik **Masuk Admin Panel**.
3. Masukkan email/username admin dan admin code.
4. Tunggu loading screen selesai.
5. Kelola data melalui sidebar: Dashboard, Booking, Barbers, Service, Customers, Schedule, Payment.
6. Klik **Keluar Admin** untuk mengakhiri sesi admin tanpa menghapus sesi customer.


### Penjelasan Folder

- **`config/`** - `database.php` menyimpan koneksi PDO, konstanta, timezone, `BASE_URL`, session, token CSRF, dan fungsi umum (escape, URL, format Rupiah, tanggal, ikon, flash, CSRF).
- **`middleware/`** — `auth.php` menangani sesi customer, `admin.php` menangani sesi admin dan turunannya.
- **`repositories/`** — satu file per entitas, berisi fungsi query. Tidak ada HTML di folder ini.
- **`validations/`** — satu file per domain, mengembalikan array error agar mudah ditampilkan kembali.
- **`actions/`** — endpoint POST. Setiap action memanggil `requirePost()`, `requireCsrf()`, validasi, repository, lalu `redirect()`.
- **`pages/`** — halaman GET. Halaman admin dilindungi `requireAdmin()`, halaman customer dilindungi `requireAuth()`.
- **`pages/sections/`** — potongan section Home, Our Story, Barber Choice, Location, dan Contact yang dirangkai menjadi satu halaman oleh `index.php`.
- **`components/`** — header, footer, sidebar, banner, dan flash yang dipakai banyak halaman.
- **`styles/`** — `base.css` berisi design system, file lain berisi gaya spesifik halaman.
- **`scripts/`** — JavaScript vanilla untuk navigasi, hover barber, booking, modal, dan loading admin.


| Tabel | Fungsi | Relasi Penting |
| --- | --- | --- |
| `customer` | Akun customer dan admin customer | Primary key untuk booking, rating, admin |
| `admin` | Hak akses admin | `customer_id` → `customer.id` |
| `barber` | Data barber | Primary key untuk booking, jadwal, rating |
| `service` | Layanan dan harga | Primary key untuk booking |
| `hairstyle` | Pilihan gaya rambut | Primary key untuk booking |
| `location` | Cabang barbershop | Primary key untuk booking |
| `barber_service` | Relasi many-to-many barber & layanan | `barber_id`, `service_id` |
| `barber_schedule` | Jadwal kerja barber per tanggal | `barber_id` → `barber.id` |
| `booking` | Transaksi booking | `customer_id`, `barber_id`, `service_id`, `hairstyle_id`, `location_id` |
| `payment` | Pembayaran booking | `booking_id` → `booking.id` (one-to-one) |
| `rating` | Ulasan customer | `booking_id`, `barber_id`, `customer_id` |
| `contact_messages` | Pesan dari form kontak | Berdiri sendiri |

Fitur database yang dipakai:

- Foreign key dengan `ON DELETE CASCADE`, `RESTRICT`, dan `SET NULL`.
- Unique key untuk email, username admin, kode booking, pembayaran per booking, dan rating per booking.
- Check constraint untuk rating 1–5.
- Index untuk status, tanggal booking, dan pencarian.
- Seed data 4 barber, 8 layanan, 10 gaya rambut, 4 lokasi, 9 booking, dan pembayaran.

---

## Keamanan

- Password customer disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Admin code disimpan sebagai hash terpisah dari password customer.
- Semua form POST memakai **CSRF token** dan `hash_equals()`.
- Semua query memakai **PDO prepared statement**.
- Output di-escape melalui fungsi `e()`.
- Session di-regenerate setelah login/logout.
- Halaman customer dilindungi `requireAuth()`, halaman admin dilindungi `requireAdmin()`.
- Validasi dilakukan di server, bukan hanya atribut HTML.
- Aksi hapus dan perubahan status memakai konfirmasi JavaScript.
- Folder konfigurasi dan repository dapat ditutup dari akses langsung melalui `.htaccess`.


Proyek ini dibuat untuk pembelajaran **Pemrograman Web Lanjutan**. Seluruh data barber, layanan, dan booking pada file SQL adalah data demo.

