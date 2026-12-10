# Kempen 01: "Harga ikut ukuran"

**Idea:** turn the website hero into a campaign. Most people guess what rug cleaning
will cost and then hesitate. cucikarpet.co's edge is that the price can be worked
out before booking: width × length × rate. Every post shows it the same way, in
the blueprint look from the website hero (brand blue, sky-blue dimension lines,
the rug and its price tag).

**Goal for 2 weeks:** comments with the word HARGA (people asking for a quote),
which turn into WhatsApp chats and bookings. Measure: HARGA comments, DMs, bookings
from the site. No targets are set because there is no past data yet.

**Pinned 3 (after week 2):** Hero post · Carousel Harga · Carousel Proses

## Files

| Post | Files | Caption |
|---|---|---|
| Hero post | `post-hero/hero.png` | `captions/3-post-hero.txt` |
| Carousel Harga (8 slides) | `carousel-harga/01–08.png` | `captions/1-carousel-harga.txt` |
| Carousel Proses (7 slides) | `carousel-proses/01–07.png` | `captions/2-carousel-proses.txt` |
| Reel 2 "Ukur" | cover `reel-covers/reel-2-ukur.png` | `captions/4-reel-ukur.txt` |
| Reel 3 "Bilik air" | cover `reel-covers/reel-3-bilik-air.png` | `captions/5-reel-bilik-air.txt` |
| Reel 1 "Hampir dibuang" | cover `reel-covers/reel-1-hampir-dibuang.png` | `captions/6-reel-hampir-dibuang.txt` |

Rebuild every image after a copy change: `node social/kempen-01/build.mjs`

## Schedule

Times are a starting point to test, not data. After two weeks, check the
insights (ig-audit) and move the slots.

| Day | Post | Why here |
|---|---|---|
| W1 Mon 8.30pm | Hero post | Says what the business is, for anyone who lands on the profile |
| W1 Wed 8.30pm | Reel 2 "Ukur" | The strongest hook (scored 83); reach |
| W1 Fri 8.30pm | Carousel Harga | Saves and shares; the full rate card |
| W1 Sun 10am | Reel 3 "Bilik air" | Opinion reel; comments |
| W2 Tue 8.30pm | Carousel Proses | Removes doubt about how it works and how to pay |
| W2 Thu 8.30pm | Reel 1 "Hampir dibuang" | Proof. **Only once there is real before/after footage** |
| Daily | Stories | Behind the scenes: pickup, tags, drying. Poll: "Karpet anda saiz berapa?" |

## Reel scripts

Timed with `beats.py` at 165 wpm. Hooks were scored with `hookscore.py` (see note).
Faceless voiceover, shot vertically, text kept inside the safe zone (y 230–1440, right 230px clear).

### Reel 2 — "Jangan agak. Ukur je." (Teach, ~21s)

| Time | Voiceover | On screen (≤6 words) | Shot |
|---|---|---|---|
| 0:00 | Jangan agak harga karpet. Ukur je. | Jangan agak. Ukur je. | Hand pulls measuring tape across rug |
| 0:02 | Dua nombor. Sepuluh saat. | 2 nombor · 10 saat | Tape snaps back |
| 0:04 | Ukur lebar dalam kaki. Lepas tu panjang. | Lebar × panjang | Tape along each side |
| 0:07 | Contoh, 6 kali 9 kaki. Dapat 54 kaki persegi. | 6 × 9 = 54 sqft | Numbers over the rug |
| 0:10 | Darab dengan kadar jenis karpet. Standard, RM3.20. | × RM3.20 | Rate card (carousel slide 5) |
| 0:13 | Jadi RM172.80. Tak payah agak. | RM172.80 | Care tag close-up |
| 0:15 | Pickup dan hantar percuma dari RM150. | Pickup percuma ≥RM150 | Van / rug rolled at door |
| 0:17 | Nak kami kirakan karpet anda? Komen HARGA. | Komen HARGA | Rug, wide |
| 0:20 | Dua nombor. Itu je. | — | Loop back to the tape |

### Reel 3 — "Jangan cuci dalam bilik air." (Opinion, ~25s)

| Time | Voiceover | On screen | Shot |
|---|---|---|---|
| 0:00 | Jangan cuci karpet shaggy dalam bilik air. | Shaggy + bilik air = ✗ | Wet shaggy rug on bathroom floor |
| 0:02 | Ia susah kering. Lepas tu berbau. | Susah kering. Berbau. | Close-up of damp pile |
| 0:05 | Air masuk sampai ke tapak. Kipas tak sampai ke situ. | Air sampai ke tapak | Hand presses pile, water shows |
| 0:08 | Luar nampak kering. Dalam masih lembap. | Luar kering. Dalam lembap. | Split: top vs underside |
| 0:10 | Sebab tu kami keringkan sepenuhnya dulu, baru periksa. | Kering dulu. Baru periksa. | Drying area |
| 0:13 | Biasanya 5 hingga 7 hari bekerja. Shaggy tebal, lebih sikit. | 5–7 hari · shaggy tebal lebih | Clean rug rolled |
| 0:17 | Kami ambil di rumah, hantar balik ke pintu. | Ambil & hantar | Delivery at door |
| 0:20 | Nak anggaran harga? Komen HARGA. | Komen HARGA | Rug, wide |
| 0:22 | Bilik air untuk mandi. Bukan untuk karpet shaggy. | — | Back to the bathroom (loop) |

### Reel 1 — "Hampir dibuang." (Proof, ~19s) · needs real footage

Every `{{...}}` must come from a real job. Do not post until they are filled.

Before filming:
- **Ask the customer** if you may film their rug, and their home if it shows. Keep house numbers, faces and family photos out of frame.
- **Take the numbers from the order** in the admin panel: size and type from the carpets, `{{harga}}` from the total after measuring, `{{N}}` = days from pickup to delivery.
- **Only say "hampir dibuang" if the customer actually said they nearly threw it away.** If not, open with "Sebelum dan selepas. RM{{harga}}." and make a new cover (the current one says "Hampir dibuang").
- **Film 0:00 and 0:12 from the same spot and angle**, so the reveal is a fair before-and-after. Same light if you can; no filters on the "after" only.

| Time | Voiceover | On screen | Shot |
|---|---|---|---|
| 0:00 | Karpet ni hampir dibuang. Kosnya RM{{harga}}. | Hampir dibuang. RM{{harga}} | Dirty rug at pickup |
| 0:02 | Ini masa pickup. {{saiz}} kaki, jenis {{jenis}}. | {{saiz}} kaki · {{jenis}} | Measuring |
| 0:05 | Team kami ukur dan pasang tag, supaya tak tertukar. | Ukur + tag | Tag close-up |
| 0:08 | Dicuci ikut jenis fabrik. | Ikut fabrik | Washing |
| 0:10 | Lepas tu dikeringkan sepenuhnya, baru diperiksa. | Kering sepenuhnya | Drying / check |
| 0:12 | {{N}} hari kemudian, dia balik macam ni. | {{N}} hari kemudian | Reveal, same angle as 0:00 |
| 0:15 | Nak tahu harga karpet anda? Komen HARGA. | Komen HARGA | Clean rug in the home |
| 0:17 | Masih nak buang? | — | Hold |

## When someone comments HARGA

Reply to the comment in public ("Dah DM 👍") so others see that it works, then DM:

> Hai! Terima kasih komen. Boleh bagi saiz karpet (lebar × panjang, dalam kaki) dan jenisnya? Kalau tak pasti jenis, hantar gambar pun boleh. Kami kirakan harga terus.
> Tempah online dengan deposit 40% daripada anggaran (contoh: karpet RM172.80, deposit RM69.12). Baki bayar masa kami hantar.
> Nak tempah terus: cucikarpet.co · WhatsApp: cucikarpet.co/whatsapp

## Honest notes

- **Hook scores:** `hookscore.py` only knows English words for stakes, numbers and money, so Malay hooks score low no matter what. I scored English versions with the same meaning and structure (83, 86.8, 72.4), then wrote the Malay. Treat the scores as a guide.
- **Caption checks:** all six pass `caption.py` with no FAIL. Its "one ask" check only looks for the English word "comment", so it warns on "Komen HARGA"; each caption has exactly one ask. The `detect.py` VOICE signal counts English contractions and pronouns, so Malay text scores lower on it.
- **No invented proof:** no customer counts, reviews or before/after claims. Reel 1 waits for real footage.
- **Instagram handle** is not on the website, so slides carry `cucikarpet.co`. Fill in `{{instagram handle}}` in `~/.claude/instagram/voice.md`.
