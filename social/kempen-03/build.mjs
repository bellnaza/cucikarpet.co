// Kempen 03 — "Musim tengkujuh". Three carousels on damp carpets in the rainy season:
// why they smell, what to do after a flood, and how to dry a carpet at home.
//   node social/kempen-03/build.mjs
//
// Every mould and flood claim stays inside EPA and CDC guidance (see CAMPAIGN.md):
// dry wet carpet within 24–48 hours; carpet soaked by flood water that cannot be cleaned
// and dried in that time is best thrown away; dirty water needs care, not fans first.
import { dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { rug, page, renderer } from "../shared/brand.mjs";

const HERE = dirname(fileURLToPath(import.meta.url));
const render = renderer(HERE);

const EXTRA = `<style>
.scene{position:relative;margin-top:50px;width:840px;height:700px}
.scene .rugbox{position:absolute;left:110px;top:330px;width:620px}
.drop{position:absolute;width:var(--s);height:calc(var(--s)*1.35);background:var(--sky);
  border-radius:50% 50% 50% 50% / 62% 62% 38% 38%;clip-path:polygon(50% 0,100% 62%,92% 85%,70% 100%,30% 100%,8% 85%,0 62%);opacity:.9}
.cloud{position:absolute;left:150px;top:0;width:520px;height:170px}
.cloud i{position:absolute;background:#fff;border-radius:999px}
.big2{font:700 150px/1 Lexend;letter-spacing:-.03em;margin-top:44px}
.big2 em{font-style:normal;color:var(--sky)}
.big2 small{font:600 48px/1 Lexend;color:#DCEBFF;margin-left:14px}
.warn{margin-top:44px;border:2px solid var(--sky);border-radius:24px;padding:28px 34px;font:500 34px/1.4 Figtree;color:#DCEBFF}
.warn b{color:#fff}
.src{font:500 28px/1.4 Figtree;color:rgba(220,235,255,.75);margin-top:40px}
.vs{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:50px}
.vs div{border-radius:24px;padding:30px 32px;font:500 34px/1.35 Figtree}
.vs .ok{background:var(--rug);color:var(--brand-deep)}
.vs .no{border:2px solid var(--sky);color:#DCEBFF}
.vs b{display:block;font:700 38px/1.1 Lexend;margin-bottom:14px}
.vs .ok b{color:var(--brand)}
.vs .no b{color:#fff}
</style>`;

const drops = [[60, 20, 34], [210, 90, 26], [330, 10, 40], [480, 70, 30], [620, 0, 36], [720, 110, 24], [140, 160, 22], [560, 170, 28]];
const rainScene = `<div class="scene">
  <div class="cloud"><i style="left:0;top:60px;width:300px;height:110px"></i><i style="left:120px;top:0;width:240px;height:170px"></i><i style="left:260px;top:40px;width:260px;height:130px"></i></div>
  ${drops.map(([x, y, s]) => `<div class="drop" style="left:${x}px;top:${y + 160}px;--s:${s}px"></div>`).join("")}
  <div class="rugbox">${rug({ dirty: true, tag: false, roll: false })}</div></div>`;

// ── Carousel A: Bau hapak musim hujan ──────────────────────────────────────────
const hapak = [
  `${EXTRA}<div class="kick">Musim tengkujuh</div>
   <h1>Karpet berbau <em>lepas hujan?</em></h1>${rainScene}`,
  `${EXTRA}<div class="kick">Puncanya</div>
   <h2>Bau hapak = <em>lembap yang terperangkap.</em></h2>
   <p class="body">Udara lembap, kaki basah, tingkap terbuka masa hujan. Air masuk ke dalam serat dan <b>sampai ke tapak karpet.</b></p>
   <p class="body">Permukaan cepat kering. Tapak tak.</p>`,
  `${EXTRA}<div class="kick">Apa yang membiak</div>
   <h2>Lembap lama jadi <em>kulat dan bakteria.</em></h2>
   <p class="body">Kulat suka bahan yang basah dan ada habuk atau sisa makanan untuk dimakan. Karpet ada kedua-duanya.</p>
   <p class="body">Bau hapak ialah <b>tanda awal.</b> Tompok hitam atau hijau datang kemudian.</p>`,
  `${EXTRA}<div class="kick">Garis masa</div>
   <h2>Karpet basah, <em>keringkan dalam</em></h2>
   <div class="big2"><em>24–48</em><small>jam</small></div>
   <p class="body">Itu panduan EPA untuk karpet yang basah dengan air bersih. Lebih lama dari itu, risiko kulat naik.</p>
   <p class="src">Sumber: US EPA, panduan kulat dan kelembapan</p>`,
  `${EXTRA}<div class="kick">Silap biasa</div>
   <h2>Jangan <em>gulung</em> karpet yang masih lembap.</h2>
   <ul class="ticks">
     <li>Gulung atau lipat masa lembap: tapak tak dapat udara</li>
     <li>Letak balik atas lantai simen yang sejuk dan basah</li>
     <li>Tutup bau dengan pewangi, bukan keringkan</li></ul>`,
  `${EXTRA}<div class="kick">Bila perlu cuci dalam</div>
   <h2>Dah kering, <em>bau masih ada?</em></h2>
   <p class="body">Bau yang kekal lepas karpet kering biasanya datang dari kotoran dan sisa dalam serat dan tapak. <b>Pewangi tak buang puncanya.</b></p>
   <p class="body">Kami cuci ikut jenis fabrik, keringkan sepenuhnya dulu, baru periksa.</p>`,
  `${EXTRA}<div class="kick">Musim hujan ni</div>
   <h2>Karpet berbau? <em>Kami ambil dari rumah.</em></h2>
   <p class="body" style="margin-top:50px">Harga dari <b>RM2 sekaki persegi.</b> Pickup &amp; hantar percuma dari RM150. Kawasan KL &amp; Selangor.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

// ── Carousel B: Karpet kena banjir ─────────────────────────────────────────────
const banjir = [
  `${EXTRA}<div class="kick">Lepas banjir</div>
   <h1>Karpet kena banjir. <em>Simpan atau buang?</em></h1>
   <p class="body">Jawapan jujur, ikut panduan kesihatan awam.</p>${rainScene.replace('class="scene"', 'class="scene" style="zoom:.72;margin-top:30px"')}`,
  `${EXTRA}<div class="kick">Air banjir lain</div>
   <h2>Air banjir <em>bukan air bersih.</em></h2>
   <p class="body">Ia boleh bawa lumpur, sisa kumbahan, bahan kimia dan bakteria. Semuanya meresap ke dalam serat dan span alas.</p>
   <p class="body">Sebab tu panduan untuk banjir <b>lebih ketat</b> daripada karpet yang tertumpah air.</p>`,
  `${EXTRA}<div class="kick">Panduan CDC</div>
   <h2>Tak boleh dicuci dan dikeringkan dalam <em>24–48 jam?</em></h2>
   <p class="body">CDC cadangkan <b>buang</b> barang yang basah dengan air banjir kalau tak boleh dibersihkan dan dikeringkan sepenuhnya dalam tempoh tu.</p>
   <p class="src">Sumber: US CDC, panduan pembersihan kulat</p>`,
  `${EXTRA}<div class="kick">Span alas karpet</div>
   <h2>Span alas yang kena banjir: <em>buang.</em></h2>
   <p class="body">Span di bawah karpet macam sponge. Ia serap air kotor dan hampir mustahil dibersihkan sampai ke dalam.</p>`,
  `${EXTRA}<div class="kick">Keselamatan dulu</div>
   <h2>Sebelum <em>sentuh</em> karpet banjir.</h2>
   <ul class="ticks">
     <li>Pakai sarung tangan getah dan but</li>
     <li>Pakai pelitup muka kalau ada kulat</li>
     <li>Jangan pasang kipas dulu kalau air tu kotor: ia tiup spora</li>
     <li>Ambil gambar untuk insurans sebelum buang</li></ul>`,
  `${EXTRA}<div class="kick">Ringkasnya</div>
   <h2>Kebanyakan karpet banjir, <em>lebih selamat dibuang.</em></h2>
   <div class="vs">
     <div class="ok"><b>Mungkin boleh diselamatkan</b>Basah sekejap, air tak kotor, boleh dicuci dan dikeringkan dalam 48 jam</div>
     <div class="no"><b>Lebih baik buang</b>Terendam lama, air kumbahan, span alas, dah ada kulat</div></div>`,
  `${EXTRA}<div class="kick">Tak pasti?</div>
   <h2>WhatsApp gambar karpet anda. <em>Kami beritahu jujur.</em></h2>
   <p class="body" style="margin-top:50px">Kalau tak berbaloi dicuci, kami akan cakap. Kawasan KL &amp; Selangor.</p>
   <div style="margin-top:50px"><span class="pill">WhatsApp 011-7449 3244</span></div>`,
];

// ── Carousel C: Keringkan karpet di musim hujan ────────────────────────────────
const step = (n, title, body) => `${EXTRA}<div class="step">0${n}</div><h2>${title}</h2>${body}`;
const kering = [
  `${EXTRA}<div class="kick">Musim hujan</div>
   <h1>Karpet tertumpah air? <em>5 langkah keringkan.</em></h1>
   <div style="margin-top:50px;width:780px">${rug({ tag: false })}</div>`,
  step(1, "Tekap, <em>jangan gosok.</em>",
    `<p class="body">Guna tuala kering dan tekan kuat. Gosok tolak air lebih dalam ke serat dan <b>sebar kotoran.</b></p>`),
  step(2, "Angkat dari <em>lantai.</em>",
    `<p class="body">Sandarkan pada kerusi atau sidai, supaya <b>tapak dapat udara.</b> Lantai simen yang sejuk perlahankan pengeringan.</p>`),
  step(3, "Kipas dan <em>udara kering.</em>",
    `<p class="body">Kipas terus ke tapak. Tutup tingkap masa hujan dan pasang aircond atau dehumidifier untuk <b>tarik lembap dari udara.</b></p>`),
  step(4, "Panas matahari, <em>sekejap saja.</em>",
    `<p class="body">Kalau ada cerah, jemur sejam dua. Terlalu lama boleh <b>pudarkan warna,</b> terutama wol dan sutera.</p>`),
  step(5, "Periksa <em>tapak</em>, bukan permukaan.",
    `<p class="body">Rasa bahagian bawah dan tengah. Kalau masih sejuk atau lembap, ia belum kering. <b>Jangan gulung atau simpan</b> lagi.</p>`),
  `${EXTRA}<div class="kick">Karpet besar atau tebal?</div>
   <h2>Susah kering di rumah? <em>Biar kami buat.</em></h2>
   <p class="body" style="margin-top:50px">Kami ambil, cuci ikut jenis fabrik, <b>keringkan sepenuhnya,</b> periksa, dan hantar balik. Pickup &amp; hantar percuma dari RM150.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

for (const [dir, slides] of [["carousel-hapak", hapak], ["carousel-banjir", banjir], ["carousel-kering", kering]]) {
  slides.forEach((b, i) => render(String(i + 1).padStart(2, "0"),
    page({ body: b, n: i + 1, total: slides.length, logo: i === 0 || i === slides.length - 1, mid: i > 0 }), 1080, 1350, dir));
}
