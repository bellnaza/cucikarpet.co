// Kempen 01 — "Harga ikut ukuran". Builds every slide as HTML in the website's hero
// style (social/shared/brand.mjs) and renders each to PNG with headless Chrome.
//   node social/kempen-01/build.mjs
import { dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { rug, page, renderer } from "../shared/brand.mjs";

const HERE = dirname(fileURLToPath(import.meta.url));
const render = renderer(HERE);

// ── Carousel A: Harga ikut ukuran ─────────────────────────────────────────────
const harga = [
  `<div class="kick">Harga cuci karpet</div>
   <h1>Karpet 6×9 kaki?<br><em>RM172.80.</em></h1>
   <div style="margin-top:70px;margin-left:-10px;width:860px">${rug()}</div>`,
  `<div class="kick">Sebelum tempah</div>
   <h2>Kebanyakan orang <em>agak</em> harga dulu.</h2>
   <p class="body">Lepas tu terkejut bila dapat sebut harga.</p>
   <p class="body">Harga kami tak ikut agak-agak. <b>Ia ikut keluasan karpet anda,</b> dan anda boleh kira sendiri dalam 10 saat.</p>`,
  `<div class="step">01</div>
   <h2>Ukur lebar dan panjang.</h2>
   <p class="body">Dalam kaki. Pita ukur biasa pun cukup.</p>
   <div style="margin-top:50px;width:820px">${rug({ tag: false, roll: false })}</div>`,
  `<div class="step">02</div>
   <h2>Darab dua nombor tu.</h2>
   <p class="body">Itu keluasan karpet anda, dalam kaki persegi (sqft).</p>
   <div class="card" style="margin-top:70px;text-align:center">
     <div class="eq" style="color:#3D5590">6 kaki × 9 kaki</div>
     <div class="big" style="margin-top:18px">54 <span style="font-size:72px">sqft</span></div></div>`,
  `<div class="step">03</div>
   <h2>Darab dengan kadar jenis karpet.</h2>
   <div class="rates">
     <div class="rate"><div>Handmade · Wool · Silk</div><div class="p">RM5.00<span>/sqft</span></div></div>
     <div class="rate"><div>Shaggy</div><div class="p">RM3.50<span>/sqft</span></div></div>
     <div class="rate"><div>Standard · Turki</div><div class="p">RM3.20<span>/sqft</span></div></div>
     <div class="rate"><div>Velvet · Tatami</div><div class="p">RM2.00<span>/sqft</span></div></div>
   </div>`,
  `<div class="kick">Contoh: karpet Standard</div>
   <div style="margin-top:90px">
     <div class="eq">54 sqft × RM3.20 =</div>
     <div class="big" style="font-size:190px;margin-top:20px"><em>RM172.80</em></div></div>
   <p class="body" style="margin-top:56px">Deposit 40% masa tempah: <b>RM69.12.</b> Baki RM103.68 bayar masa kami hantar.</p>
   <p class="body">Team kami ukur semula masa pickup dan <b>sahkan harga akhir</b> sebelum cuci.</p>`,
  `<div class="kick">Bonus</div>
   <h2>Pickup &amp; hantar <em>percuma</em> dari RM150.</h2>
   <p class="body">Bawah RM150, caj RM15 sahaja.</p>
   <ul class="ticks">
     <li>Kami datang ambil di rumah</li>
     <li>Siap dalam 5–7 hari bekerja</li>
     <li>Deposit 40% online, baki masa hantar</li></ul>`,
  `<div class="kick">Ringkasnya</div>
   <h2>Ukur. Darab.<br>Darab lagi.<br><em>Tak payah agak.</em></h2>
   <p class="body" style="margin-top:60px">Malas nak kira? <b>Komen HARGA</b> dengan saiz dan jenis karpet anda. Kami kirakan.</p>
   <div style="margin-top:50px"><span class="pill">Komen “HARGA”</span></div>`,
];

// ── Carousel B: Kami ambil. Cuci. Hantar. ─────────────────────────────────────
const proses = [
  `<div class="kick">Cuci karpet · Lembah Klang</div>
   <h1>Kami ambil.<br>Cuci.<br><em>Hantar balik.</em></h1>
   <div style="margin-top:56px;margin-left:-10px;width:760px">${rug({ tag: false })}</div>`,
  `<div class="kick">Masalahnya</div>
   <h2>Karpet besar tak muat dalam <em>mesin basuh</em> rumah.</h2>
   <p class="body">Cuci dalam bilik air pula susah kering. Luar nampak kering, dalam masih lembap.</p>
   <p class="body"><b>Jadi kami buat semuanya,</b> dari pintu rumah anda sampai balik ke pintu yang sama.</p>`,
  `<div class="step">01</div>
   <h2>Tempah online.</h2>
   <p class="body">Pilih slot pickup yang sesuai:</p>
   <div class="slots"><div>Pagi<small>9–12</small></div><div>Petang<small>2–5</small></div><div>Malam<small>8–10</small></div></div>
   <p class="body">Deposit <b>40% melalui FPX</b> untuk kunci slot. Karpet RM172.80? Deposit RM69.12. Batal 24 jam sebelum pickup, deposit dipulangkan.</p>`,
  `<div class="step">02</div>
   <h2>Kami datang ambil.</h2>
   <p class="body">Team kami ukur karpet anda dan pasang tag. Setiap karpet ada label sendiri, supaya tak tertukar.</p>
   <div style="margin-top:40px;width:760px">${rug()}</div>`,
  `<div class="step">03</div>
   <h2>Cuci &amp; keringkan ikut fabrik.</h2>
   <ul class="ticks">
     <li>Cara cuci ikut jenis karpet: wool, shaggy, silk lain-lain caranya</li>
     <li>Dikeringkan sepenuhnya, baru diperiksa</li>
     <li>Siap dalam 5–7 hari bekerja. Shaggy tebal mungkin lebih lama</li></ul>`,
  `<div class="step">04</div>
   <h2>Hantar balik ke pintu.</h2>
   <p class="body">Baki 60% dibayar masa kami hantar. Pilih cara anda:</p>
   <div class="slots"><div>Tunai</div><div>DuitNow QR</div><div>Pindahan bank</div></div>
   <p class="body">Pickup &amp; hantar <b>percuma dari RM150.</b></p>`,
  `<div class="kick">Ringkasnya</div>
   <h2>Tempah. Kami ambil.<br>Cuci. <em>Hantar balik.</em></h2>
   <p class="body" style="margin-top:56px">Harga dari <b>RM2 sekaki persegi.</b> Kawasan KL &amp; Selangor.</p>
   <div style="margin-top:56px"><span class="pill">Tempah di cucikarpet.co</span></div>`,
];

// ── Single hero post ────────────────────────────────────────────────────────
const hero = `<div class="kick">Lembah Klang · KL &amp; Selangor</div>
  <h1 style="font-size:92px">Karpet kotor?<br><em>Kami ambil, cuci &amp; hantar balik.</em></h1>
  <p class="body">Harga ikut keluasan, dari <b>RM2 sekaki persegi.</b></p>
  <div style="margin-top:36px;margin-left:-10px;width:620px">${rug()}</div>`;

// ── Reel covers, 1080x1920. Text inside the safe zone (y 230–1440, right 230px clear)
const reelCover = (kick, title, art) => `<div style="position:absolute;top:300px;left:100px;right:230px">
  <div class="kick">${kick}</div><h1 style="font-size:100px">${title}</h1>
  <div style="margin-top:70px;width:700px">${art}</div></div>`;
const reels = {
  "reel-1-hampir-dibuang": reelCover("Sebelum &amp; selepas", "Hampir dibuang.<br><em>Tengok ni dulu.</em>", rug({ dirty: true, tag: false })),
  "reel-2-ukur": reelCover("Kira harga sendiri", "Jangan agak.<br><em>Ukur je.</em>", rug()),
  "reel-3-bilik-air": reelCover("Karpet shaggy", "Jangan cuci dalam <em>bilik air.</em>", rug({ tag: false, roll: false })),
};

harga.forEach((b, i) => render(String(i + 1).padStart(2, "0"), page({ body: b, n: i + 1, total: harga.length, logo: i === 0 || i === harga.length - 1, mid: i > 0 }), 1080, 1350, "carousel-harga"));
proses.forEach((b, i) => render(String(i + 1).padStart(2, "0"), page({ body: b, n: i + 1, total: proses.length, logo: i === 0 || i === proses.length - 1, mid: i > 0 }), 1080, 1350, "carousel-proses"));
render("hero", page({ body: hero, logo: true }), 1080, 1350, "post-hero");
for (const [k, b] of Object.entries(reels)) render(k, page({ W: 1080, H: 1920, pad: 100, body: b, logo: true }).replace('class="foot"', 'class="foot" style="bottom:520px;right:230px"'), 1080, 1920, "reel-covers");
