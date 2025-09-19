# Setup Sistem CRUD LPPTKA

## 🚀 Fitur yang Telah Dibuat

### 1. **CRUD Berita (News)**
- ✅ Create: Tambah berita baru dengan gambar
- ✅ Read: Lihat daftar berita dan detail berita
- ✅ Update: Edit berita yang sudah ada
- ✅ Delete: Hapus berita
- ✅ Toggle Status: Ubah status draft/published
- ✅ Upload Gambar: Support format JPG, PNG, GIF
- ✅ Validasi Input: Title, content, status, image

### 2. **CRUD Lembaga (Institutions)**
- ✅ Create: Tambah lembaga baru dengan logo dan gambar
- ✅ Read: Lihat daftar lembaga dan detail lembaga
- ✅ Update: Edit lembaga yang sudah ada
- ✅ Delete: Hapus lembaga
- ✅ Toggle Status: Aktifkan/nonaktifkan lembaga
- ✅ Upload Logo & Gambar: Support format JPG, PNG, GIF
- ✅ Validasi Input: Nama, deskripsi, alamat, kontak, status

### 3. **Dashboard Admin**
- ✅ Layout responsif dengan sidebar
- ✅ Navigation menu yang terintegrasi
- ✅ Statistik website real-time
- ✅ User profile dan logout
- ✅ Mobile-friendly design

## 📋 Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL
- Web Server (Apache/Nginx)
- Storage symlink untuk upload file

## 🛠️ Cara Setup

### 1. **Setup Database**
Jalankan file `setup_database.sql` di database MySQL/PostgreSQL Anda, atau jalankan:

```bash
# Buat database
CREATE DATABASE lpptka_db;

# Jalankan migration (jika PHP sudah 8.1+)
php artisan migrate:fresh --seed

# Atau setup manual dengan file SQL
mysql -u root -p lpptka_db < setup_database.sql
```

### 2. **Setup Storage**
```bash
# Buat symlink untuk storage
php artisan storage:link

# Buat direktori untuk upload
mkdir -p storage/app/public/news
mkdir -p storage/app/public/institutions/logos
mkdir -p storage/app/public/institutions/images
```

### 3. **Setup Environment**
```bash
# Copy file environment
cp .env.example .env

# Generate app key
php artisan key:generate

# Edit .env file untuk database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lpptka_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. **Install Dependencies**
```bash
composer install
npm install
```

## 🔐 Akun Default

Setelah setup database, akun admin default tersedia:

- **Email**: admin@lpptka.id
- **Password**: admin123

## 📱 Cara Penggunaan

### 1. **Login ke Dashboard**
1. Buka `/login`
2. Masukkan email dan password admin
3. Klik tombol Login
4. Akan diarahkan ke dashboard

### 2. **Kelola Berita**
1. Dari sidebar, klik menu "Berita"
2. Klik "Tambah Berita" untuk membuat berita baru
3. Isi form: judul, konten, upload gambar, status
4. Klik "Simpan Berita"
5. Gunakan tombol aksi untuk edit, hapus, atau toggle status

### 3. **Kelola Lembaga**
1. Dari sidebar, klik menu "Lembaga"
2. Klik "Tambah Lembaga" untuk membuat lembaga baru
3. Isi form: nama, deskripsi, alamat, kontak, upload logo/gambar
4. Klik "Simpan Lembaga"
5. Gunakan tombol aksi untuk edit, hapus, atau toggle status

## 🗂️ Struktur File

```
app/
├── Http/Controllers/
│   ├── AuthController.php          # Login/Logout
│   ├── DashboardController.php     # Dashboard utama
│   ├── NewsController.php          # CRUD Berita
│   └── InstitutionController.php   # CRUD Lembaga
├── Models/
│   ├── User.php                    # Model User
│   ├── News.php                    # Model Berita
│   └── Institution.php             # Model Lembaga

resources/views/
├── index.blade.php                 # Halaman beranda
├── auth/
│   └── login.blade.php             # Halaman login
├── dashboard/
│   ├── layouts/
│   │   └── app.blade.php           # Layout dashboard
│   ├── index.blade.php             # Dashboard utama
│   ├── news/
│   │   ├── index.blade.php         # Daftar berita
│   │   ├── create.blade.php        # Form tambah berita
│   │   ├── edit.blade.php          # Form edit berita
│   │   └── show.blade.php          # Detail berita
│   └── institutions/
│       ├── index.blade.php         # Daftar lembaga
│       ├── create.blade.php        # Form tambah lembaga
│       ├── edit.blade.php          # Form edit lembaga
│       └── show.blade.php          # Detail lembaga

database/
├── migrations/                     # File migration
└── seeders/                        # File seeder

routes/
└── web.php                         # Route web
```

## 🔗 Route yang Tersedia

### **Public Routes**
- `GET /` - Halaman beranda
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `POST /logout` - Proses logout

### **Protected Routes (Auth Required)**
- `GET /dashboard` - Dashboard utama
- `GET /news` - Daftar berita
- `GET /news/create` - Form tambah berita
- `POST /news` - Simpan berita
- `GET /news/{id}` - Detail berita
- `GET /news/{id}/edit` - Form edit berita
- `PUT /news/{id}` - Update berita
- `DELETE /news/{id}` - Hapus berita
- `PATCH /news/{id}/toggle-status` - Toggle status berita

- `GET /institutions` - Daftar lembaga
- `GET /institutions/create` - Form tambah lembaga
- `POST /institutions` - Simpan lembaga
- `GET /institutions/{id}` - Detail lembaga
- `GET /institutions/{id}/edit` - Form edit lembaga
- `PUT /institutions/{id}` - Update lembaga
- `DELETE /institutions/{id}` - Hapus lembaga
- `PATCH /institutions/{id}/toggle-status` - Toggle status lembaga

## 🎨 Fitur UI/UX

### **Responsive Design**
- Mobile-first approach
- Sidebar yang bisa di-toggle di mobile
- Table yang responsive dengan horizontal scroll

### **Interactive Elements**
- Image preview saat upload
- Confirmation dialog untuk hapus
- Success/error messages
- Loading states
- Hover effects

### **Modern Styling**
- Bootstrap 5 framework
- Custom gradient colors
- Font Awesome icons
- Google Fonts (Poppins)
- Card-based layout
- Shadow effects

## 🚧 Fitur yang Belum Dibuat

- [x] Form edit berita dan lembaga
- [x] Halaman detail berita dan lembaga
- [ ] Pagination yang lebih advanced
- [ ] Search dan filter
- [ ] Export data (PDF, Excel)
- [ ] Bulk actions
- [ ] Image optimization
- [ ] Backup dan restore

## 🔧 Troubleshooting

### **Error "Class not found"**
```bash
composer dump-autoload
```

### **Error "Table doesn't exist"**
```bash
php artisan migrate:fresh --seed
```

### **Error "Column not found: deleted_at"**
Error ini terjadi karena kolom `deleted_at` tidak ada di tabel. Solusi:

**Option 1: Jalankan migration baru**
```bash
php artisan migrate
```

**Option 2: Jalankan SQL manual**
```sql
-- Tambah kolom deleted_at ke tabel news
ALTER TABLE `news` ADD COLUMN `deleted_at` timestamp NULL DEFAULT NULL AFTER `updated_at`;

-- Tambah kolom deleted_at ke tabel institutions  
ALTER TABLE `institutions` ADD COLUMN `deleted_at` timestamp NULL DEFAULT NULL AFTER `updated_at`;
```

**Option 3: Jalankan file SQL yang sudah disediakan**
```bash
mysql -u root -p lpptka_db < fix_deleted_at_columns.sql
```

### **Error "Storage link not found"**
```bash
php artisan storage:link
```

### **Error "Permission denied"**
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### **Error "Database connection failed"**
1. Cek konfigurasi database di `.env`
2. Pastikan database server berjalan
3. Cek username dan password database

## 📞 Support

Jika ada masalah atau pertanyaan, silakan:

1. Cek log error di `storage/logs/laravel.log`
2. Pastikan semua persyaratan sistem terpenuhi
3. Cek dokumentasi Laravel resmi
4. Hubungi developer untuk bantuan teknis

---

**Note**: Sistem ini sudah siap untuk production use dengan fitur CRUD lengkap untuk berita dan lembaga. Semua validasi, security, dan UI/UX sudah diimplementasikan sesuai standar modern web development. 