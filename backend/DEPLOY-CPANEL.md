# Pasang cucikarpet.co di cPanel (dengan Cloudflare)

Satu aplikasi Laravel untuk semuanya:

| Alamat | Untuk |
|---|---|
| `https://cucikarpet.co/` | Laman web pelanggan + borang tempahan |
| `https://cucikarpet.co/admin` | Dashboard admin (order, pelanggan, analitik, emel) |
| `https://cucikarpet.co/driver` | App team pickup & delivery (buka di telefon) |

Setup hosting semasa (Disember 2026): cPanel dengan **LiteSpeed**, domain melalui **Cloudflare**
(proxy oren + Email Routing). Panduan ini ditulis untuk setup itu.

Akaun cPanel: `industre`. `cucikarpet.co` ialah **addon domain**; folder webnya sekarang
`/home/industre/public_html/cucikarpet.co`. Di bawah, `USER` = `industre`.

## Susun atur di server

```
/home/industre/
├── repositories/cucikarpet.co/   ← salinan Git (cPanel urus; JANGAN edit fail di sini)
├── cucikarpet/                   ← aplikasi yang berjalan (.env, vendor/, storage/ di sini)
│   └── public/                   ← Document Root untuk cucikarpet.co (langkah 8)
└── public_html/                  ← domain utama akaun; JANGAN letak aplikasi di sini
```

Aplikasi sengaja diletak **di luar** `public_html`. Jika ia berada di dalam, `.env` dan kod
boleh dibuka melalui domain utama akaun.

Setiap kali anda tekan **Deploy**, skrip `backend/deploy/cpanel-deploy.sh` menyalin kod dari
`repositories/` ke `cucikarpet/`, pasang pakej, kemas kini database dan cache.
`.env`, foto karpet dan log **tidak pernah** disentuh oleh deploy.

---

## 1. Semak hosting

1. **MultiPHP Manager** → tanda `cucikarpet.co` → PHP **8.4** (atau 8.3 / 8.2) → Apply.
   (Hanya domain ini; domain lain dalam akaun tidak terjejas.)
2. **Select PHP Version** (jika ada) → pastikan extension aktif:
   `intl`, `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `zip`, `bcmath`, `openssl`, `curl`, `sodium`.
3. **MultiPHP INI Editor** → `cucikarpet.co`:

   | Tetapan | Nilai |
   |---|---|
   | `upload_max_filesize` | `16M` (foto karpet sehingga 8 MB) |
   | `post_max_size` | `20M` |
   | `memory_limit` | `256M` |
   | `max_execution_time` | `60` |

4. **Terminal** (atau SSH) mesti ada. Jika tiada, minta hosting aktifkan.
5. Dalam Terminal, semak Composer:

   ```bash
   ls /opt/cpanel/composer/bin/composer || composer --version
   ```

   Jika kedua-duanya tiada, pasang dalam folder home anda:

   ```bash
   cd ~ && curl -sS https://getcomposer.org/installer | php -- --filename=composer.phar
   ```

## 2. Cloudflare (buat dahulu)

Dalam dashboard Cloudflare → `cucikarpet.co`:

1. **SSL/TLS → Overview** → **Full** (buat sementara; tukar ke *Full (strict)* di langkah 8).
   Jangan guna **Flexible**: ia menyebabkan "too many redirects".
2. **SSL/TLS → Edge Certificates** → **Always Use HTTPS**: On.
3. **Speed → Optimization** → **Rocket Loader**: Off (ia merosakkan butang admin/driver).
4. **Security → Bots** → **Bot Fight Mode**: Off (ia boleh menyekat upload foto driver).
5. **DNS**: rekod `A` untuk `cucikarpet.co` dan `www` ke IP server cPanel, **Proxied** (oren).

## 3. Database

cPanel → **MySQL Databases**:

1. Cipta database, contoh `industre_cucikarpet`
2. Cipta user database, contoh `industre_ck`, dengan kata laluan yang kuat (simpan dalam password manager)
3. **Add User To Database** → **ALL PRIVILEGES**

## 4. Clone repo

cPanel → **Git Version Control** → **Create**:

| Medan | Isi |
|---|---|
| Clone a Repository | On |
| Clone URL | `https://github.com/bellnaza/cucikarpet.co.git` |
| Repository Path | `repositories/cucikarpet.co` |
| Repository Name | `cucikarpet.co` |

Tekan **Create**. Repo ini public, jadi tiada kunci diperlukan.
(Jika repo dijadikan private kelak: cPanel → **SSH Access** → buat kunci, tambah sebagai
**Deploy key** di GitHub, dan tukar URL kepada `git@github.com:bellnaza/cucikarpet.co.git`.)

## 5. Deploy pertama

Git Version Control → **Manage** → tab **Pull or Deploy** → **Deploy HEAD Commit**.

Kali pertama, skrip menyalin kod ke `~/cucikarpet`, memasang pakej, mencipta
`~/cucikarpet/.env` dengan kunci aplikasi baru, kemudian **berhenti** supaya anda boleh isi `.env`.

Log deploy: `~/.cpanel/logs/` (nama fail bermula `vc_`). Atau jalankan sendiri dalam Terminal
untuk lihat output terus:

```bash
bash ~/repositories/cucikarpet.co/backend/deploy/cpanel-deploy.sh
```

## 6. Isi `.env`

**File Manager** → tunjukkan fail tersembunyi (Settings → *Show Hidden Files*) →
`cucikarpet/.env` → Edit. Tukar baris ini:

```
APP_URL=https://cucikarpet.co

DB_DATABASE=industre_cucikarpet
DB_USERNAME=industre_ck
DB_PASSWORD=kata-laluan-database

TRUSTED_PROXIES=cloudflare

MAIL_FROM_ADDRESS="order@cucikarpet.co"
RESEND_API_KEY=re_xxxxxxxx          # dari langkah 10; boleh isi kemudian

ADMIN_EMAIL=emel-anda@gmail.com
ADMIN_PASSWORD=kata-laluan-admin-yang-kuat
```

Biarkan seperti asal: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`.
**Jangan sekali-kali** set `APP_DEBUG=true` di server: ia mendedahkan kata laluan bila ada ralat.

`TRUSTED_PROXIES=cloudflare` penting: tanpanya semua pelanggan kelihatan datang dari IP
Cloudflare yang sama, dan had 5 tempahan seminit dikongsi oleh semua orang.

## 7. Deploy kali kedua

**Deploy HEAD Commit** sekali lagi. Kali ini skrip:

- menjalankan migration database
- mengisi harga karpet, Team A/B dan akaun admin pertama (hanya bila database kosong)
- menyambung folder foto (`public/storage`)
- membina cache

Di hujung log ada baris cron yang tepat untuk server anda (langkah 9).

## 8. Halakan domain ke aplikasi

`cucikarpet.co` ialah addon domain dengan folder web `public_html/cucikarpet.co`.
Tukar folder itu kepada `cucikarpet/public`:

**Cara A (disyorkan): tukar Document Root**

1. cPanel → **Domains** → `cucikarpet.co` → **Manage**
2. **New Document Root**: `/home/industre/cucikarpet/public` → **Update**
3. Folder lama tidak digunakan lagi. Dalam Terminal, alihkan sebagai simpanan:

   ```bash
   mv ~/public_html/cucikarpet.co ~/cucikarpet.co.lama
   ```

   Ini juga mengelakkan salinan lama terbuka di `domain-utama/cucikarpet.co/`.

**Cara B (jika cPanel tidak benarkan Document Root di luar `public_html`): symlink**

```bash
mv ~/public_html/cucikarpet.co ~/cucikarpet.co.lama
ln -s ~/cucikarpet/public ~/public_html/cucikarpet.co
```

Kemudian, untuk kedua-dua cara:

1. **MultiPHP Manager** → `cucikarpet.co` → pilih PHP 8.4 sekali lagi → Apply.
   cPanel menulis tetapan PHP ke `.htaccess` folder web; skrip deploy mengekalkannya.
2. **MultiPHP INI Editor** → `cucikarpet.co` → simpan semula tetapan langkah 1.3.
   `php.ini` yang terhasil disekat dari web dan tidak disentuh deploy.
3. **SSL/TLS Status** → **Run AutoSSL**. Tunggu `cucikarpet.co` dan `www.cucikarpet.co` hijau.
4. Cloudflare → **SSL/TLS** → tukar ke **Full (strict)**.

Buka `https://cucikarpet.co`: laman web pelanggan sepatutnya muncul.
Padam `~/cucikarpet.co.lama` selepas semuanya berjalan.

## 9. Cron (wajib)

cPanel → **Cron Jobs** → **Once Per Minute** (`* * * * *`). Command (salin dari hujung log deploy;
contoh untuk PHP 8.4):

```
cd /home/industre/cucikarpet && /opt/cpanel/ea-php84/root/usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Cron ini menghantar emel dalam baris gilir setiap minit. Tanpanya, emel kekal "Dalam baris gilir".

## 10. Emel: Resend (hantar) + Cloudflare Email Routing (terima)

**Menghantar** (resit, notifikasi order) melalui Resend:

1. resend.com → **Domains** → **Add Domain** → `cucikarpet.co`, region terdekat (contoh Tokyo/Singapore)
2. Resend beri beberapa rekod DNS (TXT `resend._domainkey`, MX dan TXT untuk `send`).
   Masukkan dalam **Cloudflare → DNS**, bukan cPanel Zone Editor (Cloudflare yang menjawab DNS anda).
   Set setiap rekod **DNS only** (awan kelabu).
   Rekod ini di subdomain `send`, jadi ia tidak mengganggu Email Routing di domain utama.
3. Tunggu status **Verified** di Resend
4. **API Keys** → Create → kebenaran **Sending access**, domain `cucikarpet.co`
5. Salin ke `RESEND_API_KEY` dalam `~/cucikarpet/.env`, kemudian dalam Terminal:

   ```bash
   cd ~/cucikarpet && php artisan config:cache
   ```

**Menerima** (pelanggan balas emel ke `order@cucikarpet.co`):
Cloudflare → **Email → Email Routing** → **Routing rules** → tambah `order@cucikarpet.co` →
hantar ke Gmail anda. Ulang untuk `admin@cucikarpet.co` jika perlu.

## 11. Senarai semak selepas pasang

- [ ] `https://cucikarpet.co` dibuka, gembok hijau, tiada amaran
- [ ] `http://cucikarpet.co` dan `https://www.cucikarpet.co` terus ke `https://cucikarpet.co`
- [ ] Hantar satu tempahan ujian dari borang dengan emel anda sendiri
- [ ] `/admin` → log masuk dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD`
- [ ] Tukar kata laluan admin (menu pengguna → profil), kemudian **padam `ADMIN_PASSWORD`** dari `.env`
- [ ] Admin → **Emel pelanggan**: emel tempahan ujian bertanda **Dihantar** dalam masa 1–2 minit
- [ ] Admin → **Pengguna & driver** → cipta akaun driver dengan peranan *Team pickup/delivery* dan pilih team
- [ ] Driver log masuk di telefon di `https://cucikarpet.co/driver`, tambah ke Home Screen
- [ ] Driver ambil karpet ujian dengan foto; foto kelihatan dalam order di admin
- [ ] Padam tempahan ujian dari admin

## Kemas kini kod kemudian

1. Di Mac: commit dan push ke GitHub (`main`)
2. cPanel → **Git Version Control** → **Manage** → **Pull or Deploy**
3. **Update from Remote**, kemudian **Deploy HEAD Commit**

Semasa deploy, laman masuk mod penyelenggaraan beberapa saat dan kembali sendiri.

## Backup

- cPanel → **Backup** (atau **JetBackup**): muat turun backup database setiap minggu
- Foto karpet: `~/cucikarpet/storage/app/public/order-photos`
- Simpan salinan `~/cucikarpet/.env` di tempat selamat (password manager), bukan di GitHub

## Masalah biasa

| Masalah | Punca & penyelesaian |
|---|---|
| "Too many redirects" | Cloudflare SSL pada **Flexible**. Tukar ke **Full (strict)**. |
| Ralat 526 / 525 dari Cloudflare | Sijil server belum ada. Tukar sementara ke **Full**, Run AutoSSL, kemudian **Full (strict)**. |
| Ralat 500 | Lihat `~/cucikarpet/storage/logs/laravel.log`. Biasanya `.env` salah (database). |
| "419 Page Expired" bila log masuk | Buka melalui `https://`, dan pastikan `APP_URL` betul. Kosongkan cookie dan cuba lagi. |
| Emel kekal "Dalam baris gilir" | Cron tiada atau salah PHP. Semak langkah 9. |
| Emel "Gagal" | `RESEND_API_KEY` salah, atau domain belum Verified di Resend. Butang **Hantar semula** ada di admin. |
| Foto tidak muncul | `ls -la ~/cucikarpet/public/storage` mesti symlink. Jika tiada: `cd ~/cucikarpet && php artisan storage:link` |
| Upload foto gagal | Naikkan `upload_max_filesize` / `post_max_size` (langkah 1.3); matikan Bot Fight Mode. |
| Butang admin/driver tidak berfungsi | Matikan Rocket Loader di Cloudflare, kemudian Purge Cache. |
| Driver nampak "403" | Akaun driver tiada team. Admin → Pengguna & driver → pilih team. |
| **Deploy HEAD Commit** kelabu | Tekan **Update from Remote** dahulu. Jangan edit fail dalam `~/repositories/cucikarpet.co`. |
| `composer` / PHP tidak dijumpai dalam deploy | Jalankan skrip dalam Terminal dengan `PHP_BIN=/opt/cpanel/ea-php84/root/usr/bin/php`, atau pasang `composer.phar` (langkah 1.5). |
