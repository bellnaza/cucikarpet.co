# Kempen 01 posting schedule -> JADUAL.ics (import into Google Calendar / Apple Calendar).
# Times are Malaysia time (UTC+8, no daylight saving). Each event has a 30-minute reminder.
#   python3 social/kempen-01/schedule.py
from datetime import datetime, timedelta
from pathlib import Path

# (date, time MYT, minutes, type, title, what to do)
PLAN = [
 ("2026-12-09","10:00",30,"PREP","Sediakan profil Instagram","Nama, bio, link cucikarpet.co, gambar profil logo. Isi {{instagram handle}} dalam voice.md."),
 ("2026-12-10","10:00",120,"PREP","Shoot Reel 2 (Ukur) & Reel 3 (Bilik air)","Ikut skrip dalam CAMPAIGN.md. Shoot menegak 9:16. Rakam juga klip pickup & tag untuk Stories."),
 ("2026-12-12","10:00",120,"PREP","Edit reels + jadualkan minggu 1","Edit dalam CapCut/Edits. Jadualkan post W1 dalam Meta Business Suite."),
 ("2026-12-14","20:30",15,"FEED","Post: Hero","post-hero/hero.png + captions/3-post-hero.txt"),
 ("2026-12-14","21:00",10,"STORY","Story: kongsi post Hero","Share post Hero ke Story."),
 ("2026-12-15","12:30",10,"STORY","Story: poll saiz karpet","Poll sticker: Karpet anda saiz berapa? Kecil / Besar."),
 ("2026-12-16","20:30",15,"REEL","Reel 2: Jangan agak. Ukur je.","Cover reel-covers/reel-2-ukur.png + captions/4-reel-ukur.txt"),
 ("2026-12-16","21:00",10,"STORY","Story: kongsi Reel 2","Share reel + sticker Link ke cucikarpet.co."),
 ("2026-12-17","12:30",10,"STORY","Story: belakang tabir pickup","Klip sebenar pickup / pasang tag (tanpa wajah/alamat pelanggan)."),
 ("2026-12-18","20:30",15,"FEED","Carousel Harga (8 slide)","carousel-harga/01-08.png + captions/1-carousel-harga.txt"),
 ("2026-12-18","21:00",10,"STORY","Story: kongsi Carousel Harga","Share + teks: Komen HARGA, kami kirakan."),
 ("2026-12-19","11:00",10,"STORY","Story: kotak soalan","Question sticker: Tanya apa-apa pasal cuci karpet."),
 ("2026-12-20","10:00",15,"REEL","Reel 3: Jangan cuci dalam bilik air","Cover reel-covers/reel-3-bilik-air.png + captions/5-reel-bilik-air.txt"),
 ("2026-12-20","10:30",10,"STORY","Story: kongsi Reel 3","Share reel ke Story."),
 ("2026-12-21","12:30",15,"STORY","Story: jawab soalan","Jawab 2-3 soalan dari kotak soalan Sabtu."),
 ("2026-12-22","20:30",15,"FEED","Carousel Proses (7 slide)","carousel-proses/01-07.png + captions/2-carousel-proses.txt. Lepas post: pin Hero, Harga, Proses."),
 ("2026-12-22","21:00",10,"STORY","Story: kongsi Carousel Proses","Share + sticker Link ke cucikarpet.co."),
 ("2026-12-23","12:30",10,"STORY","Story: slot minggu ini","Slot pickup yang masih kosong ({{slot sebenar}}). Waktu operasi cuti Krismas: {{sahkan}}."),
 ("2026-12-24","20:30",15,"REEL","Reel 1: Hampir dibuang (jika footage siap)","HANYA jika ada footage sebelum/selepas sebenar. Jika tiada, ganti dengan Story belakang tabir."),
 ("2026-12-26","11:00",10,"STORY","Story: karpet siap minggu ini","Klip sebenar karpet bersih digulung / dihantar."),
 ("2026-12-27","10:00",45,"REVIEW","Semak insights 2 minggu","Kira komen HARGA, DM, tempahan. Tampal insights dan minta ig-audit."),
]

def ics_time(d, t):  # MYT -> UTC
    return (datetime.fromisoformat(f"{d}T{t}") - timedelta(hours=8)).strftime("%Y%m%dT%H%M%SZ")
def esc(s): return s.replace("\\","\\\\").replace(",","\\,").replace(";","\\;")

out = ["BEGIN:VCALENDAR","VERSION:2.0","PRODID:-//cucikarpet.co//kempen-01//MS","CALSCALE:GREGORIAN","X-WR-CALNAME:cucikarpet.co IG Kempen 01"]
for i,(d,t,m,kind,title,what) in enumerate(PLAN):
    start = datetime.fromisoformat(f"{d}T{t}")
    end = (start + timedelta(minutes=m)).strftime("%H:%M")
    out += ["BEGIN:VEVENT", f"UID:kempen01-{i}@cucikarpet.co", "DTSTAMP:20261208T000000Z",
            f"DTSTART:{ics_time(d,t)}", f"DTEND:{ics_time(d,end)}",
            f"SUMMARY:{esc(f'[{kind}] {title}')}", f"DESCRIPTION:{esc(what)}",
            "BEGIN:VALARM","ACTION:DISPLAY","TRIGGER:-PT30M",f"DESCRIPTION:{esc(title)}","END:VALARM","END:VEVENT"]
out.append("END:VCALENDAR")
Path(__file__).with_name("JADUAL.ics").write_text("\r\n".join(out) + "\r\n")
print(len(PLAN), "events")
