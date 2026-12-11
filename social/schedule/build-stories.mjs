// Story images (1080×1920) that announce each feed post: its cover, framed in the brand.
//   node social/schedule/build-stories.mjs
// The Instagram API can't add link, poll or question stickers, so these stories carry no
// sticker: they point people to the profile. Sticker stories stay manual (see JADUAL.md).
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";
import { CSS, renderer } from "../shared/brand.mjs";

const HERE = dirname(fileURLToPath(import.meta.url));
const SOCIAL = join(HERE, "..");
const render = renderer(HERE);

const posts = [
  ["k01-hero", "kempen-01/post-hero/hero.png", "Kenali kami"],
  ["k01-harga", "kempen-01/carousel-harga/01.png", "Harga ikut ukuran"],
  ["k01-proses", "kempen-01/carousel-proses/01.png", "Macam mana ia berfungsi"],
  ["k02-dalam", "kempen-02/carousel-dalam/01.png", "Apa ada dalam karpet anda"],
  ["k02-alahan", "kempen-02/carousel-alahan/01.png", "Karpet & alahan"],
  ["k02-jaga", "kempen-02/carousel-jaga/01.png", "5 cara kurangkan hama"],
  ["k03-hapak", "kempen-03/carousel-hapak/01.png", "Musim tengkujuh"],
  ["k03-kering", "kempen-03/carousel-kering/01.png", "5 langkah keringkan"],
  ["k04-kami", "kempen-04/carousel-kami/01.png", "Kenali cucikarpet.co"],
  ["k04-wangi", "kempen-04/carousel-wangi/01.png", "Karpet kekal wangi"],
  ["k04-jadual", "kempen-04/carousel-jadual/01.png", "Jadual jaga karpet"],
];

for (const [name, cover, kick] of posts) {
  const html = `<!doctype html><html lang="ms"><head><meta charset="utf-8">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Figtree:wght@400;500;600;700&display=swap">
<style>:root{--W:1080px;--H:1920px;--pad:100px}${CSS}
.wrap{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;padding:250px 100px 0}
.tag{font:700 34px/1 Lexend;color:var(--brand);background:var(--sky);border-radius:999px;padding:18px 34px}
.k{margin-top:30px;font:600 46px/1.2 Lexend;text-align:center}
.cover{margin-top:50px;width:780px;border-radius:28px;box-shadow:0 40px 80px rgba(0,0,0,.35);transform:rotate(-2deg)}
.go{margin-top:60px;font:500 40px/1.35 Figtree;color:#DCEBFF;text-align:center}
.go b{color:#fff}</style></head>
<body><div class="wrap"><span class="tag">POST BARU</span><div class="k">${kick}</div>
<img class="cover" src="file://${join(SOCIAL, cover)}">
<div class="go">Swipe penuh di <b>profil kami</b> ↗</div></div></body></html>`;
  render(name, html, 1080, 1920, "stories");
}
