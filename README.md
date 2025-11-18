# Website Dinamis Program Studi Fisika FMIPA Universitas Mataram

Website CMS dinamis untuk Program Studi Fisika FMIPA Universitas Mataram yang dibangun dengan Laravel dan Filament untuk backend CMS, serta Mobirise untuk desain frontend.

## 🚀 Fitur Utama

### Backend CMS (Filament)
- **Manajemen Halaman** - Kelola halaman statis (Profil, Visi Misi, dll)
- **Manajemen Berita** - Publikasi berita, pengumuman, dan kegiatan
- **Manajemen Dosen & Staf** - Database dosen dan tenaga kependidikan
- **Manajemen Penelitian** - Showcase penelitian dan riset
- **Galeri Foto** - Upload dan kelola galeri kegiatan
- **Manajemen Fasilitas** - Informasi fasilitas laboratorium
- **Publikasi Ilmiah** - Database publikasi jurnal dan konferensi
- **Pengaturan Website** - Konfigurasi umum website

### Frontend
- Desain responsive menggunakan Mobirise
- Halaman beranda dengan berita featured
- Halaman berita dengan filter kategori
- Halaman detail berita dengan share button
- Halaman konten dinamis
- SEO friendly

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite
- Web Server (Apache/Nginx)

## 🛠️ Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd website_fisika_mobirise
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Konfigurasi Environment

```bash
# Copy file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan database Anda:

**MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fisika_website
DB_USERNAME=root
DB_PASSWORD=your_password
```

**PostgreSQL:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=fisika_website
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

**SQLite:**
```env
DB_CONNECTION=sqlite
# DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD tidak diperlukan
```

### 5. Buat Database

**MySQL:**
```bash
mysql -u root -p
CREATE DATABASE fisika_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;
```

**PostgreSQL:**
```bash
psql -U postgres
CREATE DATABASE fisika_website;
\q
```

**SQLite:**
```bash
touch database/database.sqlite
```

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Buat User Admin Filament

```bash
php artisan make:filament-user
```

Masukkan informasi:
- Name: Admin
- Email: admin@fisika.unram.ac.id
- Password: (password Anda)

### 8. Setup Storage Link

```bash
php artisan storage:link
```

### 9. Compile Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 10. Jalankan Server

```bash
php artisan serve
```

Website dapat diakses di:
- Frontend: http://localhost:8000
- Admin Panel: http://localhost:8000/admin

## 📁 Struktur Database

### Tables

#### `pages` - Halaman Statis
- title, slug, content
- meta_description, meta_keywords
- is_published, order

#### `news` - Berita & Pengumuman
- title, slug, excerpt, content
- featured_image, category
- is_published, is_featured
- published_at

#### `staff` - Dosen & Staf
- name, nip, nidn
- position, rank, education, expertise
- photo, email, phone
- research_interest, biography
- is_active, order

#### `research` - Penelitian
- title, slug, description, content
- category, research_year, funding_source
- featured_image, team_members
- is_published

#### `galleries` - Galeri Foto
- title, description, image
- category, order, is_published

#### `facilities` - Fasilitas
- name, description, details
- image, location
- order, is_published

#### `publications` - Publikasi Ilmiah
- title, authors, journal_name
- publication_type, year, volume, issue, pages
- doi, abstract, url
- is_published

#### `settings` - Pengaturan
- key, value, type, group

## 🎨 Integrasi Mobirise

### Cara Mengintegrasikan Template Mobirise Anda:

1. **Export project Mobirise**
   - Buka project Mobirise Anda
   - Export sebagai HTML

2. **Copy Assets**
   ```bash
   # Copy CSS files ke public/assets/css/
   # Copy JS files ke public/assets/js/
   # Copy images ke public/assets/images/
   ```

3. **Update Layout**
   - Edit `resources/views/layouts/app.blade.php`
   - Ganti link CSS dan JS dengan asset Mobirise Anda
   - Sesuaikan struktur HTML dengan template Mobirise

4. **Customize Views**
   - Edit file-file di `resources/views/` sesuai desain Mobirise
   - Gunakan Blade syntax untuk dynamic content

### Contoh Struktur Asset:

```
public/
├── assets/
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   ├── mobirise.min.css
│   │   └── style.css
│   ├── js/
│   │   ├── bootstrap.bundle.min.js
│   │   └── mobirise.min.js
│   └── images/
│       ├── logo-unram.png
│       ├── hero-image.jpg
│       └── ...
```

## 🔐 Akses Admin Panel

1. Buka http://localhost:8000/admin
2. Login dengan kredensial yang dibuat sebelumnya
3. Mulai kelola konten website

### Fitur Admin Panel:

- **Dashboard** - Statistik dan overview
- **Pages** - Kelola halaman statis
- **News** - Publikasi berita
- **Staff** - Data dosen dan staf
- **Research** - Manajemen penelitian
- **Gallery** - Upload foto galeri
- **Facilities** - Info fasilitas
- **Publications** - Database publikasi

## 📱 Fitur Frontend

### Halaman Utama
- Hero section
- Berita featured
- Berita terbaru
- Statistik program studi
- Galeri kegiatan

### Halaman Berita
- List semua berita
- Filter berdasarkan kategori
- Pagination
- Detail berita dengan share button

### Halaman Konten
- Profil (Visi Misi, Sejarah, Struktur Organisasi)
- Akademik
- Penelitian
- Dosen & Staf
- Kontak

## 🔧 Kustomisasi

### Mengubah Kategori Berita

Edit file `app/Filament/Resources/NewsResource.php`:

```php
Forms\Components\Select::make('category')
    ->options([
        'Pengumuman' => 'Pengumuman',
        'Berita' => 'Berita',
        'Kegiatan' => 'Kegiatan',
        'Prestasi' => 'Prestasi',
        'Kategori Baru' => 'Kategori Baru', // Tambahkan di sini
    ])
```

### Menambah Menu Navigasi

Edit file `resources/views/layouts/app.blade.php`:

```html
<li class="nav-item">
    <a class="nav-link" href="{{ route('page.show', 'menu-baru') }}">Menu Baru</a>
</li>
```

## 🐛 Troubleshooting

### Error: "could not find driver"
Install PHP database extension yang sesuai:
```bash
# MySQL
sudo apt-get install php8.2-mysql

# PostgreSQL
sudo apt-get install php8.2-pgsql

# SQLite
sudo apt-get install php8.2-sqlite3
```

### Error: "Class 'PDO' not found"
Install PHP PDO extension:
```bash
sudo apt-get install php8.2-pdo
```

### Permission Denied pada Storage
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Gambar Tidak Muncul
Pastikan storage link sudah dibuat:
```bash
php artisan storage:link
```

## 📄 License

Project ini dibuat untuk Program Studi Fisika FMIPA Universitas Mataram.

## 📞 Kontak

Untuk pertanyaan atau dukungan:
- Email: fisika@unram.ac.id
- Website: https://fisika.unram.ac.id
- Telp: (0370) 636126

---

**Program Studi Fisika**
Fakultas Matematika dan Ilmu Pengetahuan Alam
Universitas Mataram
