// Kempen 02 — "Apa ada dalam karpet anda". Three carousels on dust mites, allergies and
// carpet care, in the same brand style as kempen 01 (social/shared/brand.mjs).
//   node social/kempen-02/build.mjs
//
// Health claims stay inside what the sources say (see CAMPAIGN.md): mites live in carpets,
// thrive above 50% humidity, their allergen can trigger rhinitis and asthma and worsen
// eczema in sensitised people. Nothing here says cleaning cures anything.
import { dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { rug, mite, page, renderer } from "../shared/brand.mjs";

const HERE = dirname(fileURLToPath(import.meta.url));
const render = renderer(HERE);

const EXTRA = `<style>
.scene{position:relative;margin-top:60px;width:840px;height:620px}
.scene .rugbox{position:absolute;left:0;top:30px;width:720px}
.lens{position:absolute;right:0;top:0;width:420px;height:420px;border-radius:50%;border:16px solid var(--sky);
  background:radial-gradient(circle at 35% 30%, #1647B8, var(--brand-deep));overflow:hidden;box-shadow:0 30px 60px rgba(0,0,0,.25)}
.lens .m{position:absolute}
.handle{position:absolute;right:-6px;top:390px;width:44px;height:200px;border-radius:22px;background:var(--sky);rotate:-38deg;transform-origin:top center}
.dust{position:absolute;border-radius:50%;background:var(--sky);opacity:.35}
.num{font:700 30px/1 Lexend;color:var(--brand);background:var(--sky);border-radius:999px;width:72px;height:72px;display:grid;place-items:center}
.src{font:500 28px/1.4 Figtree;color:rgba(220,235,255,.75);margin-top:40px}
.big2{font:700 128px/1 Lexend;letter-spacing:-.03em;margin-top:40px}
.big2 em{font-style:normal;color:var(--sky)}
.warn{margin-top:44px;border:2px solid var(--sky);border-radius:24px;padding:28px 34px;font:500 34px/1.4 Figtree;color:#DCEBFF}
.warn b{color:#fff}
</style>`;

// Magnifying glass over a dirty rug, mites inside the lens.
const lensScene = `<div class="scene">
  <div class="rugbox">${rug({ dirty: true, tag: false, roll: false })}</div>
  <div class="handle"></div>
  <div class="lens">
    <div class="m" style="left:60px;top:70px">${mite({ size: 150, rotate: -20 })}</div>
    <div class="m" style="left:210px;top:170px">${mite({ size: 120, rotate: 25 })}</div>
    <div class="m" style="left:80px;top:240px">${mite({ size: 100, rotate: 170 })}</div>
    <div class="dust" style="left:250px;top:70px;width:16px;height:16px"></div>
    <div class="dust" style="left:300px;top:110px;width:10px;height:10px"></div>
    <div class="dust" style="left:190px;top:320px;width:12px;height:12px"></div>
    <div class="dust" style="left:40px;top:200px;width:9px;height:9px"></div>
  </div></div>`;

// ── Carousel A: Apa ada dalam karpet anda ───────────────────────────────────────
const dalam = [
  `${EXTRA}<div class="kick">Dalam karpet anda</div>
   <h1>Nampak bersih.<br><em>Cuba tengok dekat.</em></h1>${lensScene}`,
  `${EXTRA}<div class="kick">Takungan habuk</div>
   <h2>Karpet <em>tangkap</em> apa yang jatuh ke lantai.</h2>
   <p class="body">Habuk halus, serpihan kulit mati, rambut, bulu haiwan dan pasir dari kasut tersangkut dalam bulu karpet.</p>
   <p class="body">Vakum bantu. Tapi <b>tak semuanya keluar,</b> terutama yang terbenam dalam serat.</p>`,
  `${EXTRA}<div class="kick">Hama habuk</div>
   <h2>Terlalu kecil untuk dilihat. <em>Tapi ada.</em></h2>
   <div style="margin-top:50px;display:flex;gap:30px;align-items:center">${mite({ size: 220, rotate: -12 })}${mite({ size: 140, rotate: 30 })}</div>
   <p class="body">Hama habuk makan <b>serpihan kulit mati manusia.</b> Ia hidup dalam karpet, tilam dan sofa, tempat kulit kita gugur setiap hari.</p>`,
  `${EXTRA}<div class="kick">Kenapa di Malaysia</div>
   <h2>Panas dan lembap? <em>Hama suka.</em></h2>
   <div class="big2"><em>&gt;50%</em></div>
   <p class="body">Hama membiak bila <b>kelembapan udara melebihi 50%.</b> Rumah di Malaysia lembap hampir sepanjang tahun.</p>`,
  `${EXTRA}<div class="kick">Punca alahan</div>
   <h2>Yang buat alahan: <em>najis hama.</em></h2>
   <p class="body">Alergen datang dari najis hama dan badan hama yang mati.</p>
   <p class="body">Bila karpet dipijak, dibaring atau divakum, <b>ia naik ke udara</b> dan kita hidu.</p>`,
  `${EXTRA}<div class="kick">Karpet lembap</div>
   <h2>Tak kering sepenuhnya? <em>Kulat dan bau.</em></h2>
   <p class="body">Tumpahan, sisa makanan dan air yang tertinggal di tapak karpet jadi tempat <b>kulat dan bakteria</b> membiak.</p>
   <p class="body">Itulah bau hapak, terutama lepas hujan.</p>`,
  `${EXTRA}<div class="kick">Ringkasnya</div>
   <h2>Vakum setiap minggu.<br><em>Cuci dalam berkala.</em></h2>
   <p class="body" style="margin-top:56px">Nak tahu kos cuci karpet anda? <b>Komen HARGA</b> dengan saiz dan jenisnya.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

// ── Carousel B: Karpet & alahan ────────────────────────────────────────────────
const alahan = [
  `${EXTRA}<div class="kick">Alahan hama habuk</div>
   <h1>Kulit gatal?<br>Bersin <em style="white-space:nowrap">pagi-pagi?</em></h1>
   <p class="body">Puncanya mungkin di bawah kaki anda.</p>
   <div style="margin-top:40px;display:flex;gap:24px;align-items:flex-end">${mite({ size: 260, rotate: -15 })}${mite({ size: 160, rotate: 20 })}${mite({ size: 110, rotate: 160 })}</div>`,
  `${EXTRA}<div class="kick">Pencetus dalam rumah</div>
   <h2>Hama habuk antara pencetus alahan <em>paling biasa.</em></h2>
   <ul class="ticks">
     <li>Bersin dan hidung tersumbat (resdung)</li>
     <li>Mata gatal dan berair</li>
     <li>Asma jadi lebih teruk</li></ul>`,
  `${EXTRA}<div class="kick">Ekzema</div>
   <h2>Kulit sensitif? Ekzema <em>boleh jadi lebih teruk.</em></h2>
   <p class="body">Bagi yang alah kepada hama habuk, alergen hama boleh <b>mencetuskan atau memburukkan ekzema</b> (ekzema atopik): kulit kering, merah dan gatal.</p>`,
  `${EXTRA}<div class="kick">Apa kata kajian</div>
   <h2>Kurangkan hama di rumah, <em>ekzema berkurang.</em></h2>
   <p class="body">Dalam satu kajian klinikal, pesakit ekzema atopik yang rumahnya dikurangkan alergen hama, termasuk dari tilam dan karpet, menunjukkan <b>ekzema yang jauh berkurang.</b></p>
   <p class="src">Sumber: The Lancet, 1996 (Tan et al.)</p>`,
  `${EXTRA}<div class="kick">Paling terdedah</div>
   <h2>Kanak-kanak <em>paling dekat dengan lantai.</em></h2>
   <p class="body">Bayi merangkak. Budak main, baring dan tidur atas karpet. <b>Muka dan kulit mereka</b> bersentuhan terus dengan bulunya.</p>`,
  `${EXTRA}<div class="kick">Tanda-tandanya</div>
   <h2>Karpet anda <em>perlu dicuci</em> bila:</h2>
   <ul class="ticks">
     <li>Bersin bila duduk atau main atas karpet</li>
     <li>Bau hapak, terutama lepas hujan</li>
     <li>Warna kusam walaupun dah divakum</li>
     <li>Kali terakhir dicuci… tak ingat</li></ul>`,
  `${EXTRA}<div class="kick">Penting</div>
   <h2>Karpet bersih <em>tak ganti doktor.</em></h2>
   <div class="warn">Ekzema, asma atau alahan teruk? <b>Jumpa doktor.</b> Tapi kurangkan habuk dan hama di rumah ialah langkah yang memang dicadangkan.</div>
   <p class="body" style="margin-top:44px">Cuci karpet dengan kami: <b>komen HARGA</b> untuk anggaran.</p>`,
];

// ── Carousel C: 5 cara kurangkan hama ──────────────────────────────────────────
const step = (n, title, body) => `${EXTRA}<div class="step">0${n}</div><h2>${title}</h2>${body}`;
const jaga = [
  `${EXTRA}<div class="kick">Jaga karpet di rumah</div>
   <h1>5 cara kurangkan <em>hama dalam karpet.</em></h1>
   <div style="margin-top:50px;width:780px">${rug({ tag: false })}</div>`,
  step(1, "Vakum sekurang-kurangnya <em>seminggu sekali.</em>",
    `<p class="body">Guna vakum dengan <b>penapis HEPA</b> kalau ada, supaya habuk halus tak keluar semula ke udara. Yang ada asma, elak berada dalam bilik masa vakum.</p>`),
  step(2, "Kurangkan <em>lembap.</em>",
    `<p class="body">Buka tingkap, pasang kipas atau aircond. Kalau boleh, guna dehumidifier dan sasarkan <b>kelembapan bawah 50%.</b></p>`),
  step(3, "Jangan biar <em>basah lama.</em>",
    `<p class="body">Tumpah air atau minuman? Tekap dan <b>keringkan segera.</b> Jangan gulung atau tutup karpet yang masih lembap.</p>`),
  step(4, "Cuci dalam <em>berkala.</em>",
    `<p class="body">Vakum tak sampai ke tapak. Kami cadangkan cuci dalam <b>sekurang-kurangnya setahun sekali,</b> lebih kerap kalau ada anak kecil, haiwan peliharaan atau ahli keluarga yang ada alahan.</p>`),
  step(5, "Pastikan <em>kering sepenuhnya.</em>",
    `<p class="body">Karpet yang luar nampak kering tapi dalam masih lembap jadi tempat kulat dan hama. Kami cuci ikut jenis fabrik dan <b>keringkan sepenuhnya dulu, baru periksa.</b></p>`),
  `${EXTRA}<div class="kick">Malas buat sendiri?</div>
   <h2>Kami ambil. Cuci.<br><em>Hantar balik.</em></h2>
   <p class="body" style="margin-top:50px">Harga dari <b>RM2 sekaki persegi.</b> Pickup &amp; hantar percuma dari RM150. Kawasan KL &amp; Selangor.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

for (const [dir, slides] of [["carousel-dalam", dalam], ["carousel-alahan", alahan], ["carousel-jaga", jaga]]) {
  slides.forEach((b, i) => render(String(i + 1).padStart(2, "0"),
    page({ body: b, n: i + 1, total: slides.length, logo: i === 0 || i === slides.length - 1, mid: i > 0 }), 1080, 1350, dir));
}
