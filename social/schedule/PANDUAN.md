# Panduan penuh: jadual Instagram automatik

Dari kod di GitHub sampai post keluar sendiri di Instagram. Semua langkah boleh dibuat dari
telefon (cPanel dan admin cucikarpet.co), kecuali langkah pilihan yang guna Terminal.

```
GitHub (commit)  →  cPanel: Deploy  →  Admin › Instagram: Import jadual  →  cron setiap minit  →  Instagram
```

---

## Langkah 1 · Commit & push (dibuat oleh Claude)

Butang **Import jadual** dan fail jadual (`social/schedule/`) mesti ada di GitHub dulu.
Beritahu Claude **"Commit & push"**. Selepas itu, `git log` di GitHub menunjukkan commit
"Add an Import jadual button…".

## Langkah 2 · Deploy ke server (cPanel)

1. Log masuk cPanel, kemudian buka **Git Version Control**.
2. Pada repo `cucikarpet.co`, tekan **Manage**, kemudian tab **Pull or Deploy**.
3. Tekan **Update from Remote** dan tunggu sehingga "HEAD Commit" menunjukkan commit terbaru.
4. Tekan **Deploy HEAD Commit**. Tunggu 1–3 minit sehingga log deploy selesai tanpa `ERROR`.

> Kalau **Deploy HEAD Commit** kelabu, tekan **Update from Remote** dulu. Jangan edit apa-apa
> fail dalam `~/repositories/cucikarpet.co`; cPanel hanya deploy dari klon yang bersih.

## Langkah 3 · Pastikan cron berjalan (sekali sahaja)

Post dihantar ke Instagram oleh cron, bukan oleh butang. Tanpa cron, post kekal "Dijadualkan".

1. cPanel, kemudian **Cron Jobs**.
2. Mesti ada satu cron **Once Per Minute** (`* * * * *`) yang menjalankan `artisan schedule:run`,
   contohnya:
   ```
   cd /home/<akaun>/cucikarpet && /opt/cpanel/ea-php84/root/usr/bin/php artisan schedule:run >> /dev/null 2>&1
   ```
   Baris yang tepat untuk server anda ada di hujung log deploy (lihat DEPLOY-CPANEL.md, langkah 9).
3. Kalau emel tempahan sudah sampai kepada pelanggan, cron ini memang sudah berjalan.

## Langkah 4 · Pastikan Instagram disambung

Buka **cucikarpet.co/admin**, kemudian **Instagram** (Jadual Instagram). Baca ayat di bawah tajuk:

| Ayat | Maksud |
|---|---|
| "Post diterbitkan sendiri pada masa yang dijadualkan" | Disambung. Teruskan. |
| "Instagram belum disambung…" | `INSTAGRAM_USER_ID` dan `INSTAGRAM_ACCESS_TOKEN` belum diisi dalam `.env` di server. Post boleh diimport, tetapi tak akan keluar. |

**Ujian sebenar:** post "test" (Story, Jumaat 11 Dis 12:01 pagi). Pusingkan telefon ke landskap
untuk lihat lajur **Status**:

| Status | Maksud |
|---|---|
| **Diterbitkan** | Semuanya berfungsi: cron, sambungan dan muat naik fail. |
| **Gagal** | Baca mesej ralat di bawah status (lihat jadual masalah di bawah). |
| **Dijadualkan** (masa sudah lepas) | Cron tak berjalan. Semak langkah 3. |

Selepas semakan, padam post "test" (ikon tong sampah) supaya senarai kemas.

## Langkah 5 · Import jadual

1. Di halaman **Jadual Instagram**, tekan **Import jadual** (sebelah "Post baru").
2. Tetingkap kecil menunjukkan: *"31 post dari social/schedule/posts.json, 2026-12-14 20:30
   hingga 2027-01-13 21:00"*. Kalau ia kata *"Fail jadual belum ada di server"*, ulang langkah 2.
3. Pilih:
   - **Terus jadualkan** dihidupkan (disyorkan): 30 post terus dijadual, dan Banjir masuk
     sebagai draf.
   - Dimatikan: semua masuk sebagai **draf** untuk disemak dulu. Bila puas hati, tekan
     **Import jadual** sekali lagi dengan suis dihidupkan; draf itu akan dijadualkan, tanpa pendua.
4. Tekan **Import**. Notifikasi hijau: *"30 dijadual, 1 draf, 0 sudah ada."*

Kalau notifikasi merah *"Import gagal, tiada post ditambah"*, tiada apa-apa yang separuh masuk.
Hantar mesej ralatnya kepada Claude.

## Langkah 6 · Semak senarai

Senarai kini tersusun ikut **Masa** (paling awal di atas):

- **Isnin 14 Dis 8:30 PM**: Feed, K01 Hero (post pertama)
- **Isnin 14 Dis 9:00 PM**: Story, Hero
- **Rabu 16 Dis 8:30 PM**: Reel, Explainer 30s
- … hingga **Rabu 13 Jan 9:00 PM**
- **Draf**: K03 Banjir (tiada masa)

Tekan mana-mana post untuk lihat caption dan fail. Post yang dijadual boleh diubah masa atau
caption sebelum ia keluar.

## Langkah 7 · Pada hari post pertama (Isnin 14 Dis)

1. Sekitar 8:35 malam, buka Jadual Instagram. Post Hero patut berstatus **Diterbitkan** dengan
   butang **Buka di IG**.
2. Reel ambil masa lebih lama: status **Sedang diterbitkan** selama beberapa minit (paling lama 30 minit) (Instagram
   memproses video), kemudian **Diterbitkan**.
3. Kalau post pertama berjaya, yang lain akan ikut cara yang sama.

## Langkah 8 · Story manual (API tak boleh buat)

API Instagram tak boleh letak sticker. Buat yang ini terus dalam app Instagram (senarai penuh
dalam `JADUAL.md`):

| Tarikh | Masa | Story |
|---|---|---|
| Sel 15 Dis | 12:30 | Poll: "Karpet anda saiz berapa?" |
| Kha 17 Dis | 12:30 | Di sebalik tabir: pickup dan pasang tag (klip sebenar) |
| Sab 19 Dis | 12:30 | Kotak soalan: "Tanya apa-apa pasal cuci karpet" |
| Isn 21 Dis | 12:30 | Jawab 2–3 soalan |
| Rab 23 Dis | 12:30 | Slot kosong minggu ini, waktu operasi Krismas |
| Sab 26 Dis | 12:30 | Karpet siap minggu ini (klip sebenar) |

Selepas Story automatik keluar (contohnya Story "POST BARU"), anda boleh tambah sticker pautan
dengan memuat naik Story baharu dari app. Story automatik sendiri tiada sticker.

## Langkah 9 · Mengubah jadual

| Nak buat | Cara |
|---|---|
| Ubah masa satu post | Tekan post, tukar **Masa terbit**, simpan |
| Tangguh satu post | Kosongkan **Masa terbit**; ia jadi draf |
| Post Banjir bila banjir berlaku | Tekan K03 Banjir, isi **Masa terbit**, simpan |
| Terbit sekarang juga | Butang **Terbit sekarang** pada baris post |
| Buang post | Ikon tong sampah (post yang "Sedang diterbitkan" tak boleh dipadam) |
| Tambah post baharu ke jadual induk | Minta Claude kemas kini `posts.json`, commit, deploy, kemudian **Import jadual** semula (post lama dilangkau) |

---

## Masalah biasa

| Apa yang anda nampak | Punca | Penyelesaian |
|---|---|---|
| "Fail jadual belum ada di server" | Commit terbaru belum di-deploy | Langkah 2 |
| Post kekal **Dijadualkan** selepas masanya | Cron tiada atau guna PHP yang salah | Langkah 3 |
| **Gagal**: "Fail tiada: social/…" | Fail media terpadam dari storage | Import jadual semula tak membantu (tajuk sama dilangkau). Padam post itu, kemudian **Import jadual** semula |
| **Gagal**: ralat token / "access token" / "session has expired" | Token Instagram tamat tempoh (token jangka panjang lebih kurang 60 hari) | Jana token baharu di Meta, letak dalam `.env` di server. **Jangan tampal token dalam chat.** Kemudian edit post yang gagal dan simpan semula |
| **Gagal**: "Instagram tak dapat proses media" | Format fail | Video mesti MP4 H.264; gambar JPEG atau PNG. Fail dalam `social/schedule/reels/` sudah ikut format ini |
| Status "Cuba lagi: …" | Ralat sementara dari Instagram | Biarkan; cron cuba semula sendiri, sehingga 3 kali, sebelum menanda Gagal |
| Post **Gagal**, nak cuba lagi | | Tekan post, simpan semula (atau tukar masa); status kembali Dijadualkan |

## Pilihan: semakan dari Terminal (cPanel › Terminal)

```bash
cd ~/cucikarpet
php artisan social:check
php artisan social:import ~/repositories/cucikarpet.co/social/schedule/posts.json --schedule --dry-run
```

- `social:check` hanya membaca sambungan Instagram: tiada post dihantar, dan token tidak dipaparkan.
- `--dry-run` menunjukkan apa yang akan diimport tanpa menyimpan apa-apa.

## Selepas 2 minggu

Buka Instagram › **Insights** › **Total followers** › **Most active times**. Kalau pengikut anda
paling aktif pada waktu lain daripada 8:30 malam, minta Claude alihkan masa dalam `posts.json`
untuk minggu seterusnya.
