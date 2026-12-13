# 🚀 Panduan Setup Auto Deploy — AIRA

| | Frontend | Backend |
|---|---|---|
| **URL** | https://aira.zenx.my.id | https://api.example.com |
| **VPS User** | `zenx-aira` | `deploy-user` |
| **Path di VPS** | `/home/zenx-aira/htdocs/aira.zenx.my.id` | `/home/deploy-user/htdocs/api.example.com` |
| **Doc Root CloudPanel** | `frontend/dist` | `backend/public` |
| **SSH Key Secret** | `FRONTEND_SSH_KEY` | `BACKEND_SSH_KEY` |

---

## ⚡ Langkah Setup (lakukan sekali saja)

### Step 1 — Buat SSH Key untuk masing-masing user di VPS

Login ke VPS via **CloudPanel Terminal** atau SSH root, lalu jalankan untuk **masing-masing user**:

#### Untuk Frontend (user: zenx-aira)
```bash
# Switch ke user zenx-aira
sudo su - zenx-aira

# Buat SSH key (tanpa passphrase)
ssh-keygen -t ed25519 -C "github-actions-frontend" -f ~/.ssh/github_actions -N ""

# Izinkan key ini untuk login
cat ~/.ssh/github_actions.pub >> ~/.ssh/authorized_keys
chmod 700 ~/.ssh && chmod 600 ~/.ssh/authorized_keys

# Tampilkan PRIVATE KEY → copy isi ini untuk GitHub Secret FRONTEND_SSH_KEY
cat ~/.ssh/github_actions
```

#### Untuk Backend (user: deploy-user)
```bash
# Switch ke user deploy-user
sudo su - deploy-user

# Buat SSH key (tanpa passphrase)
ssh-keygen -t ed25519 -C "github-actions-backend" -f ~/.ssh/github_actions -N ""

# Izinkan key ini untuk login
cat ~/.ssh/github_actions.pub >> ~/.ssh/authorized_keys
chmod 700 ~/.ssh && chmod 600 ~/.ssh/authorized_keys

# Tampilkan PRIVATE KEY → copy isi ini untuk GitHub Secret BACKEND_SSH_KEY
cat ~/.ssh/github_actions
```

---

### Step 2 — Clone repo pertama kali di VPS

> **Catatan:** CloudPanel sudah membuat folder `htdocs/<domain>` secara otomatis.
> Gunakan titik (`.`) untuk clone ke direktori saat ini.

#### Frontend
```bash
sudo su - zenx-aira
cd ~/htdocs/aira.zenx.my.id

# Hapus file bawaan CloudPanel jika ada
rm -rf * .htaccess 2>/dev/null

# Clone repo ke direktori ini
git clone https://github.com/Buthzz/AIRA.git .
```

#### Backend
```bash
sudo su - deploy-user
cd ~/htdocs/api.example.com

# Hapus file bawaan CloudPanel jika ada
rm -rf * .htaccess 2>/dev/null

# Clone repo ke direktori ini
git clone https://github.com/Buthzz/AIRA.git .
```

> ⚠️ Jangan pakai path absolut `/htdocs/...` — harus `~/htdocs/...` atau gunakan `.` jika sudah berada di dalam folder.

---

### Step 3 — Setup .env Backend di VPS

```bash
sudo su - deploy-user
cd /home/deploy-user/htdocs/api.example.com/backend
cp .env.example .env

# Edit .env untuk production
nano .env
```

Ubah nilai berikut di `.env`:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.example.com
FRONTEND_URL=https://aira.zenx.my.id

# Jika pakai SQLite (default):
DB_CONNECTION=sqlite
# File database sudah ada di database/database.sqlite

# Jika pakai MySQL dari CloudPanel:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=nama_database
# DB_USERNAME=nama_user
# DB_PASSWORD=password
```

Generate APP_KEY (Opsional, GitHub Actions akan melakukan ini secara otomatis jika `APP_KEY` kosong, tapi jika ingin manual, kamu wajib install composer dependencies terlebih dahulu agar vendor/autoload.php terbuat):
```bash
# Install dependencies agar folder vendor terbuat
composer install

# Generate key
php artisan key:generate
```

---

### Step 3b — Migrasi Database & Seeding (Manual di VPS)

Jika kamu ingin menjalankan migrasi database dan mengisi data demo (seed) secara manual di VPS:

```bash
# Masuk ke folder backend
cd ~/htdocs/api.example.com/backend

# Jalankan migrasi database
php artisan migrate --force

# Jalankan seeder untuk mengisi data user demo (Super Admin, Dokter, Perawat)
php artisan db:seed --force
```

> **Note:** Seeder `StaffUsersSeeder` bersifat aman dijalankan berulang kali (menggunakan `updateOrCreate`), sehingga tidak akan menduplikasi user.

---

### Step 4 — Tambahkan GitHub Secrets

Buka: **https://github.com/Buthzz/AIRA** → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**

| Secret | Nilai |
|---|---|
| `VPS_HOST` | IP VPS kamu (cek di CloudPanel) |
| `VPS_PORT` | `22` (default SSH) |
| `FRONTEND_SSH_KEY` | Isi private key `~/.ssh/github_actions` user **zenx-aira** |
| `BACKEND_SSH_KEY` | Isi private key `~/.ssh/github_actions` user **deploy-user** |
| `VITE_API_BASE_URL` | `https://api.example.com` |

> **Cara copy private key:** Isi dari `-----BEGIN OPENSSH PRIVATE KEY-----` sampai `-----END OPENSSH PRIVATE KEY-----` termasuk baris awal dan akhirnya.

---

### Step 5 — Konfigurasi CloudPanel

#### Frontend Site (aira.zenx.my.id)
1. Buka CloudPanel → **Sites** → `aira.zenx.my.id`
2. **Vhost** → tambahkan rule ini agar Vue Router bisa bekerja:
   ```nginx
   location / {
       try_files $uri $uri/ /index.html;
   }
   ```
3. **Document Root** → ubah ke: `frontend/dist`

#### Backend Site (api.example.com)
1. Buka CloudPanel → **Sites** → `api.example.com`
2. **Document Root** → ubah ke: `backend/public`
3. **PHP Version** → pilih **8.3**

---

## 🔄 Cara Kerja Auto Deploy

```
git push origin main
        │
        ├─── Ada file berubah di frontend/** ?
        │     └─→ GitHub Actions: deploy-frontend.yml
        │           → npm ci → npm run build
        │           → SSH sebagai zenx-aira
        │           → git pull → npm ci → npm run build
        │
        └─── Ada file berubah di backend/** ?
              └─→ GitHub Actions: deploy-backend.yml
                    → SSH sebagai deploy-user
                    → git pull → composer install
                    → migrate → config:cache → route:cache
```

**Keduanya berjalan paralel** jika ada perubahan di kedua folder sekaligus.

---

## 🛠️ Manual Trigger

Kalau mau deploy manual tanpa push kode:
1. Buka **https://github.com/Buthzz/AIRA/actions**
2. Pilih workflow yang diinginkan (`Deploy Frontend` atau `Deploy Backend`)
3. Klik **Run workflow** → **Run workflow**

---

## 🔍 Troubleshooting

| Masalah | Solusi |
|---|---|
| `Permission denied (publickey)` | Pastikan public key sudah di `~/.ssh/authorized_keys` user yang benar |
| `git reset --hard` gagal | Ada file untracked di VPS, hapus manual atau `git clean -fd` |
| `composer: command not found` | Install: `curl -sS https://getcomposer.org/installer \| php && sudo mv composer.phar /usr/local/bin/composer` |
| Vue Router 404 di refresh | Cek konfigurasi `try_files` di Nginx CloudPanel |
| `.env` tidak ada di backend | Buat manual (Step 3), jangan commit `.env` ke repo! |
| Build gagal di Actions | Cek **Actions** tab → klik run yang gagal → lihat step yang merah |
