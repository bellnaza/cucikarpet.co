// Kempen 04 — "Wangi sepanjang musim hujan". Brand awareness plus care tips:
// who we are and how it works, 5 habits for a fresh carpet, and a save-worthy care schedule.
//   node social/kempen-04/build.mjs
//
// Every business fact matches the website and config: rates per sqft, 40% deposit,
// free pickup from RM150, three slots, 5–7 working days, KL & Selangor.
// "Wangi" here means clean and dry, never a fragrance claim.
import { dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { rug, page, renderer } from "../shared/brand.mjs";

const HERE = dirname(fileURLToPath(import.meta.url));
const render = renderer(HERE);

const EXTRA = `<style>
.src{font:500 28px/1.4 Figtree;color:rgba(220,235,255,.75);margin-top:40px}
.flow{margin-top:50px;display:grid;gap:22px}
.flow div{display:flex;gap:28px;align-items:center;background:var(--rug);color:var(--brand-deep);border-radius:24px;padding:26px 32px;font:500 36px/1.3 Figtree}
.flow b{font:700 40px/1 Lexend;color:var(--brand);min-width:64px}
.flow strong{font-family:Lexend;font-weight:700}
.calc{margin-top:46px;background:var(--rug);color:var(--brand-deep);border-radius:28px;padding:36px 44px;font:500 38px/1.5 Figtree}
.calc .row{display:flex;justify-content:space-between}
.calc .row b{font:700 40px/1.5 Lexend;color:var(--brand)}
.calc hr{border:0;border-top:2px dashed rgba(11,59,168,.3);margin:14px 0}
.freq{display:inline-block;margin-top:34px;font:700 34px/1 Lexend;color:var(--brand);background:var(--sky);border-radius:999px;padding:18px 30px}
.grid4{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-top:50px}
.grid4 div{border:2px solid var(--sky);border-radius:24px;padding:28px 30px;font:500 32px/1.35 Figtree;color:#DCEBFF}
.grid4 b{display:block;font:700 36px/1.1 Lexend;color:#fff;margin-bottom:12px}
.fresh{position:relative;margin-top:60px;width:780px}
.fresh i{position:absolute;color:var(--sky);font:700 60px/1 Lexend;font-style:normal}
</style>`;

// A clean rug with sparkles and soft "fresh air" curls above it.
const freshRug = `<div class="fresh">
  <svg viewBox="0 0 780 150" width="780" height="150" fill="none" stroke="var(--sky)" stroke-width="8" stroke-linecap="round">
    <path d="M190 140c-30-30 30-50 0-80s30-50 0-60" opacity=".8"/><path d="M390 140c-30-30 30-50 0-80s30-50 0-60"/><path d="M590 140c-30-30 30-50 0-80s30-50 0-60" opacity=".8"/></svg>
  ${rug({ tag: false })}</div>`;

// ── Carousel A: Kenali kami (brand awareness) ──────────────────────────────────
const kami = [
  `${EXTRA}<div class="kick">Kenali cucikarpet.co</div>
   <h1>Karpet kotor? <em>Kami datang ambil.</em></h1>
   <p class="body">Cuci karpet tanpa angkat ke kedai. KL &amp; Selangor.</p>
   <div style="margin-top:50px;width:800px">${rug()}</div>`,
  `${EXTRA}<div class="kick">Macam mana ia berfungsi</div>
   <h2>4 langkah. <em>Anda cuma tempah.</em></h2>
   <div class="flow">
     <div><b>01</b><span><strong>Tempah</strong> dalam talian dan pilih slot</span></div>
     <div><b>02</b><span><strong>Kami ambil</strong> di rumah anda</span></div>
     <div><b>03</b><span><strong>Cuci ikut jenis fabrik,</strong> kering sepenuhnya, periksa</span></div>
     <div><b>04</b><span><strong>Hantar balik</strong> dalam 5–7 hari bekerja</span></div></div>`,
  `${EXTRA}<div class="kick">Slot pickup</div>
   <h2>Pilih masa yang <em>sesuai dengan anda.</em></h2>
   <div class="slots" style="margin-top:56px"><div>Pagi<small>9 – 12 tgh</small></div><div>Petang<small>2 – 5 ptg</small></div><div>Malam<small>8 – 10 mlm</small></div></div>
   <p class="body" style="margin-top:50px">Slot malam untuk yang bekerja siang.</p>`,
  `${EXTRA}<div class="kick">Harga jelas</div>
   <h2>Ikut saiz. <em>Ikut jenis.</em></h2>
   <div class="rates">
     <div class="rate"><span>Handmade, Wool, Silk</span><span class="p">RM5<span>/kps</span></span></div>
     <div class="rate"><span>Shaggy</span><span class="p">RM3.50<span>/kps</span></span></div>
     <div class="rate"><span>Standard, Turki</span><span class="p">RM3.20<span>/kps</span></span></div>
     <div class="rate"><span>Velvet, Tatami</span><span class="p">RM2<span>/kps</span></span></div></div>`,
  `${EXTRA}<div class="kick">Contoh sebenar</div>
   <h2>Karpet standard <em style="white-space:nowrap">6 × 9 kaki.</em></h2>
   <div class="calc">
     <div class="row"><span>54 kps × RM3.20</span><b>RM172.80</b></div>
     <div class="row"><span>Deposit 40% masa tempah</span><b>RM69.12</b></div>
     <hr><div class="row"><span>Baki masa hantar</span><b>RM103.68</b></div></div>
   <p class="body">Pickup &amp; hantar <b>percuma dari RM150.</b> Bawah tu, RM15.</p>`,
  `${EXTRA}<div class="kick">Senang hati</div>
   <h2>Tukar fikiran? <em>Tak apa.</em></h2>
   <ul class="ticks">
     <li>Batal sekurang-kurangnya 24 jam sebelum pickup, deposit dipulangkan</li>
     <li>Harga dikira ikut saiz sebenar karpet</li>
     <li>Shaggy tebal mungkin ambil masa lebih sikit untuk kering</li></ul>`,
  `${EXTRA}<div class="kick">Cuba sekali</div>
   <h2>Karpet bersih, <em>wangi, kering.</em><br>Terus ke pintu.</h2>
   <p class="body" style="margin-top:50px">Nak tahu kos karpet anda? <b>Komen HARGA</b> dengan saiz dan jenisnya.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

// ── Carousel B: 5 tabiat karpet wangi ──────────────────────────────────────────
const step = (n, title, body) => `${EXTRA}<div class="step">0${n}</div><h2>${title}</h2>${body}`;
const wangi = [
  `${EXTRA}<div class="kick">Musim hujan</div>
   <h1>Karpet kekal wangi? <em>5 tabiat mudah.</em></h1>${freshRug}`,
  step(1, "Kasut <em>tinggal di luar.</em>",
    `<p class="body">Musim hujan, kasut bawa masuk <b>lumpur, pasir dan air.</b> Letak keset di pintu dan rak kasut di luar.</p>`),
  step(2, "Vakum <em>lebih kerap.</em>",
    `<p class="body">Sekurang-kurangnya seminggu sekali, lebih kerap musim hujan. Vakum perlahan, <b>dua arah,</b> supaya habuk dalam serat ikut keluar.</p>`),
  step(3, "Soda bikarbonat, <em>sebulan sekali.</em>",
    `<p class="body">Tabur nipis pada karpet <b>yang kering,</b> biar 15 hingga 30 minit, kemudian vakum. Ia bantu serap bau.</p>
     <p class="body">Wol atau sutera? Uji dulu di sudut tersembunyi.</p>`),
  step(4, "Bagi karpet <em>bernafas.</em>",
    `<p class="body">Buka tingkap bila cerah. Bila hujan, tutup dan pasang aircond atau dehumidifier. Sekali-sekala <b>angkat karpet</b> supaya lantai bawahnya kering.</p>`),
  step(5, "Tumpah? <em>Keringkan hari tu juga.</em>",
    `<p class="body">Tekap, jangan gosok. Lembap yang tertinggal lebih 24 hingga 48 jam boleh jadi <b>kulat dan bau.</b></p>
     <p class="src">Sumber: US EPA, panduan kulat dan kelembapan</p>`),
  `${EXTRA}<div class="kick">Wangi sebenar</div>
   <h2>Wangi = <em>bersih dan kering.</em><br>Bukan pewangi.</h2>
   <p class="body" style="margin-top:50px">Bau yang tak hilang dengan tabiat ni biasanya perlukan <b>cuci dalam.</b> Kami ambil, cuci dan hantar balik.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

// ── Carousel C: Jadual jaga karpet musim hujan ─────────────────────────────────
const when = (kick, title, items, freq) => `${EXTRA}<div class="kick">${kick}</div><h2>${title}</h2>
   <ul class="ticks">${items.map((t) => `<li>${t}</li>`).join("")}</ul>${freq ? `<div class="freq">${freq}</div>` : ""}`;
const jadual = [
  `${EXTRA}<div class="kick">Simpan post ni</div>
   <h1>Jadual jaga karpet <em>musim hujan.</em></h1>
   <div class="grid4">
     <div><b>Setiap hari</b>Kasut, keset, tumpahan</div>
     <div><b>Setiap minggu</b>Vakum</div>
     <div><b>Setiap bulan</b>Soda, pusing, periksa</div>
     <div><b>Setahun sekali</b>Cuci dalam</div></div>`,
  when("Setiap hari", "Halang kotor <em>masuk.</em>",
    ["Kasut di luar, keset di pintu", "Lap tumpahan serta-merta: tekap, jangan gosok", "Kaki basah dari hujan? Lap dulu sebelum pijak karpet"]),
  when("Setiap minggu", "Vakum, <em>dua arah.</em>",
    ["Sekurang-kurangnya sekali seminggu", "Dua kali kalau ada haiwan peliharaan", "Goncang dan jemur keset pintu"]),
  when("Setiap bulan", "Segarkan <em>dan periksa.</em>",
    ["Tabur soda bikarbonat, biar 15 hingga 30 minit, vakum", "Pusing karpet supaya haus sekata", "Angkat dan rasa tapak: kering atau sejuk lembap?"]),
  when("Lepas hujan lebat", "Ada yang basah? <em>Keringkan dalam 24–48 jam.</em>",
    ["Angkat dari lantai dan sandarkan", "Kipas terus ke tapak", "Jangan gulung atau simpan selagi belum kering"]),
  when("Setahun sekali", "Cuci <em>dalam.</em>",
    ["Vakum tak sampai ke tapak karpet", "Lebih kerap kalau ada anak kecil, haiwan atau ahli keluarga yang ada alahan"], "Cadangan kami"),
  `${EXTRA}<div class="kick">Bahagian setahun sekali</div>
   <h2>Yang tu, <em>biar kami buat.</em></h2>
   <p class="body" style="margin-top:50px">Pickup dari rumah, cuci ikut jenis fabrik, <b>kering sepenuhnya,</b> hantar balik. KL &amp; Selangor.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

for (const [dir, slides] of [["carousel-kami", kami], ["carousel-wangi", wangi], ["carousel-jadual", jadual]]) {
  slides.forEach((b, i) => render(String(i + 1).padStart(2, "0"),
    page({ body: b, n: i + 1, total: slides.length, logo: i === 0 || i === slides.length - 1, mid: i > 0 }), 1080, 1350, dir));
}
