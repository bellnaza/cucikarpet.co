// Shared by every campaign: the brand page shell (website hero style), the hero rug,
// a dust-mite drawing, and a renderer that turns HTML into PNG with headless Chrome.
import { writeFileSync, mkdirSync, rmSync } from "node:fs";
import { execFileSync } from "node:child_process";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const ROOT = join(dirname(fileURLToPath(import.meta.url)), "../..");
const LOGO = "file://" + join(ROOT, "backend/public/assets/cucikarpet-logo.png");
const CHROME = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome";
const HANDLE = "cucikarpet.co";

// ── the hero rug, lifted from site.blade.php (dims/tag text are parameters) ─────────
export function rug({ w = "9 kaki", h = "6 kaki", sqft = "54", price = "RM172.80", dirty = false, tag = true, roll = true } = {}) {
  return `<svg class="rug" viewBox="0 0 440 320">
  <g stroke="var(--sky)" stroke-width="1.5" fill="none">
    <path d="M44 30 H330"/><path d="M44 24 V36"/><path d="M330 24 V36"/>
    <path d="M18 54 V262"/><path d="M12 54 H24"/><path d="M12 262 H24"/></g>
  <g fill="var(--sky)" font-family="Lexend" font-size="13" font-weight="500">
    <text x="187" y="22" text-anchor="middle">${w}</text>
    <text x="10" y="162" text-anchor="middle" transform="rotate(-90 10 162)">${h}</text></g>
  <g stroke="var(--rug)" stroke-width="2" stroke-linecap="round">
    <path d="M44 62 h-10 M44 78 h-10 M44 94 h-10 M44 110 h-10 M44 126 h-10 M44 142 h-10 M44 158 h-10 M44 174 h-10 M44 190 h-10 M44 206 h-10 M44 222 h-10 M44 238 h-10 M44 254 h-10"/></g>
  <rect x="44" y="54" width="290" height="208" rx="4" fill="var(--rug)"/>
  <rect x="58" y="68" width="262" height="180" rx="2" fill="none" stroke="var(--rug-line)" stroke-width="2"/>
  <rect x="68" y="78" width="242" height="160" rx="2" fill="none" stroke="var(--rug-line)" stroke-width="1" stroke-dasharray="4 5"/>
  <path d="M189 104 L245 158 L189 212 L133 158 Z" fill="var(--rug-line)"/>
  <path d="M189 126 L223 158 L189 190 L155 158 Z" fill="var(--rug)"/>
  <circle cx="189" cy="158" r="8" fill="var(--rug-line)"/>
  ${dirty ? `<g fill="#8A6A3C"><circle cx="96" cy="100" r="9" opacity=".28"/><circle cx="112" cy="112" r="4" opacity=".3"/>
    <circle cx="262" cy="92" r="7" opacity=".25"/><circle cx="292" cy="206" r="10" opacity=".22"/>
    <circle cx="140" cy="222" r="6" opacity=".3"/><circle cx="232" cy="176" r="5" opacity=".26"/>
    <ellipse cx="300" cy="130" rx="12" ry="6" opacity=".18"/><ellipse cx="88" cy="190" rx="9" ry="5" opacity=".22"/></g>`
    : `<g fill="#fff"><path d="M112 84 l2.5 7.5 7.5 2.5 -7.5 2.5 -2.5 7.5 -2.5 -7.5 -7.5 -2.5 7.5 -2.5z"/>
    <path d="M286 112 l2 6 6 2 -6 2 -2 6 -2 -6 -6 -2 6 -2z"/><path d="M236 222 l3 9 9 3 -9 3 -3 9 -3 -9 -9 -3 9 -3z"/></g>`}
  ${roll ? `<rect x="326" y="46" width="44" height="224" rx="22" fill="var(--sky)"/>
  <ellipse cx="348" cy="258" rx="22" ry="10" fill="var(--rug)" stroke="var(--rug-line)" stroke-width="1.5"/>
  <path d="M348 258 m-14 0 a14 6 0 1 0 28 0 a10 4.5 0 1 0 -20 0 a6 3 0 1 0 12 0" fill="none" stroke="var(--rug-line)" stroke-width="1.2"/>` : ""}
  ${tag ? `<path d="M370 120 C 392 120, 392 150, 384 168" stroke="var(--sky)" stroke-width="1.5" fill="none"/>
  <g transform="translate(356 168) rotate(6)"><rect width="78" height="96" rx="8" fill="#fff"/>
    <circle cx="39" cy="12" r="4" fill="var(--brand)"/>
    <text x="39" y="40" text-anchor="middle" font-family="Lexend" font-size="20" font-weight="600" fill="var(--brand)">${sqft}</text>
    <text x="39" y="55" text-anchor="middle" font-family="Figtree" font-size="11" fill="var(--brand)">sqft</text>
    <line x1="12" y1="64" x2="66" y2="64" stroke="var(--brand)" stroke-dasharray="3 3" opacity=".5"/>
    <text x="39" y="82" text-anchor="middle" font-family="Lexend" font-size="12" font-weight="600" fill="var(--brand)">${price}</text></g>` : ""}
</svg>`;
}

// ── page shell ──────────────────────────────────────────────────────────────
export const CSS = `
:root{--brand:#0B3BA8;--brand-deep:#082C80;--sky:#BFE4FF;--sky-soft:#E6F3FF;--rug:#E8F3FF;--rug-line:#0B3BA8;--wa:#128C4A}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:var(--W);height:var(--H);overflow:hidden}
body{font-family:Figtree,sans-serif;color:#fff;-webkit-font-smoothing:antialiased;
  background:
    radial-gradient(900px 700px at 85% 20%, rgba(191,228,255,.16), transparent 60%),
    linear-gradient(rgba(191,228,255,.07) 1.5px, transparent 1.5px) 0 0/54px 54px,
    linear-gradient(90deg, rgba(191,228,255,.07) 1.5px, transparent 1.5px) 0 0/54px 54px,
    linear-gradient(160deg, var(--brand) 0%, var(--brand-deep) 100%)}
.page{position:relative;width:100%;height:100%;padding:var(--pad)}
.page.mid{display:flex;flex-direction:column;justify-content:center;padding-bottom:190px}
.kick{display:inline-flex;align-items:center;gap:14px;font:600 32px/1 Lexend;letter-spacing:.06em;text-transform:uppercase;color:var(--sky)}
.kick::before{content:"";width:44px;height:3px;background:var(--sky)}
h1{font:700 104px/1.02 Lexend;letter-spacing:-.025em;margin-top:36px}
h2{font:700 84px/1.06 Lexend;letter-spacing:-.02em;margin-top:32px}
h1 em,h2 em,.big em{font-style:normal;color:var(--sky)}
p.body{font-size:42px;line-height:1.38;color:#DCEBFF;margin-top:36px;max-width:860px}
p.body b{color:#fff;font-weight:700}
.rug{display:block;width:100%;height:auto}
.foot{position:absolute;left:var(--pad);right:var(--pad);bottom:64px;display:flex;justify-content:space-between;align-items:center;
  font:600 32px/1 Lexend;color:var(--sky)}
.foot .n{color:rgba(255,255,255,.7);font-weight:500}
.logo{height:64px;display:block}
.step{font:700 220px/0.9 Lexend;color:transparent;-webkit-text-stroke:3px var(--sky);opacity:.9}
.big{font:700 150px/1 Lexend;letter-spacing:-.03em}
.eq{font:600 64px/1.2 Lexend;color:var(--sky)}
.card{background:var(--rug);color:var(--brand);border-radius:28px;padding:36px 44px}
.rates{margin-top:56px;display:grid;gap:22px}
.rate{display:flex;justify-content:space-between;align-items:baseline;background:var(--rug);color:var(--brand-deep);border-radius:22px;padding:30px 36px;font:600 36px/1 Lexend}
.rate small{display:block;font:500 32px/1.2 Figtree;color:#3D5590;margin-top:10px}
.rate .p{font:700 54px/1 Lexend;white-space:nowrap;color:var(--brand)}
.rate .p span{font-size:32px;font-weight:600}
.pill{display:inline-block;background:#fff;color:var(--brand);font:700 40px/1 Lexend;padding:26px 40px;border-radius:999px}
.ticks{list-style:none;margin-top:44px;display:grid;gap:26px}
.ticks li{font-size:42px;line-height:1.3;color:#DCEBFF;padding-left:64px;position:relative}
.ticks li::before{content:"";position:absolute;left:0;top:8px;width:40px;height:40px;border-radius:50%;background:var(--sky) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230B3BA8' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12l5 5 9-10'/%3E%3C/svg%3E") center/24px no-repeat}
.slots{display:flex;gap:18px;margin-top:40px;flex-wrap:wrap}
.slots div{border:2px solid var(--sky);border-radius:20px;padding:22px 28px;font:600 34px/1.15 Lexend;color:#fff}
.slots div small{display:block;font:500 32px Figtree;color:var(--sky);margin-top:6px}
`;

export function page({ W = 1080, H = 1350, pad = 120, body, n, total, logo = false, mid = false }) {
  return `<!doctype html><html lang="ms"><head><meta charset="utf-8">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Figtree:wght@400;500;600;700&display=swap">
<style>:root{--W:${W}px;--H:${H}px;--pad:${pad}px}${CSS}</style></head>
<body><div class="page${mid ? " mid" : ""}"><div>${body}</div>
<div class="foot">${logo ? `<img class="logo" src="${LOGO}" alt="cucikarpet.co">` : `<span>${HANDLE}</span>`}${n ? `<span class="n">${String(n).padStart(2, "0")}/${String(total).padStart(2, "0")}</span>` : ""}</div>
</div></body></html>`;
}

// ── a house dust mite (stylised, not to scale): eight legs, round body, small head ──────
export function mite({ size = 120, color = "var(--sky)", rotate = 0 } = {}) {
  const legs = [[-1, 38], [-1, 48], [-1, 58], [-1, 68], [1, 38], [1, 48], [1, 58], [1, 68]]
    .map(([s, y], i) => `<path d="M${50 + s * 16} ${y} q${s * 14} ${i % 4 < 2 ? -8 : 6} ${s * 24} ${i % 4 < 2 ? -2 : 14}" />`).join("");
  return `<svg class="mite" width="${size}" height="${size}" viewBox="0 0 100 100" style="rotate:${rotate}deg">
  <g stroke="${color}" stroke-width="3.4" fill="none" stroke-linecap="round">${legs}</g>
  <ellipse cx="50" cy="56" rx="20" ry="25" fill="${color}"/>
  <ellipse cx="50" cy="28" rx="9" ry="7" fill="${color}"/>
  <g stroke="var(--brand-deep)" stroke-width="1.6" stroke-linecap="round" opacity=".35">
    <path d="M42 50 q8 4 16 0"/><path d="M40 60 q10 5 20 0"/><path d="M42 70 q8 4 16 0"/></g>
</svg>`;
}

// ── render ──────────────────────────────────────────────────────────────────
/** A renderer writing PNGs under `here` (a campaign folder); its HTML goes to here/work/html. */
export function renderer(here) {
  const tmp = join(here, "work/html");
  rmSync(tmp, { recursive: true, force: true });
  mkdirSync(tmp, { recursive: true });
  return function render(name, html, W, H, outDir) {
    mkdirSync(join(here, outDir), { recursive: true });
    const f = join(tmp, outDir.replace(/\//g, "-") + "-" + name + ".html");
    writeFileSync(f, html);
    execFileSync(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--force-device-scale-factor=1",
      `--window-size=${W},${H}`, "--virtual-time-budget=6000", "--allow-file-access-from-files",
      `--screenshot=${join(here, outDir, name + ".png")}`, "file://" + f], { stdio: "ignore" });
    console.log(`${outDir}/${name}.png`);
  };
}
