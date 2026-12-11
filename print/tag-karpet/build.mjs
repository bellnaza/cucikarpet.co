// Rug tag printed on tarpaulin (bunting / "trampoline" PVC), reused order after order:
// the tag number and details are written with a permanent marker and wiped off with alcohol.
//   node print/tag-karpet/build.mjs
// Out: tag.pdf (one tag, 100×150 mm + 3 mm bleed), tag.png (300 dpi preview),
//      sheet-5x5.pdf (25 tags on one print, with cut marks).
import { execFileSync } from "node:child_process";
import { mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const HERE = dirname(fileURLToPath(import.meta.url));
const ROOT = join(HERE, "../..");
const CHROME = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome";
const LOGO = "file://" + join(ROOT, "backend/public/assets/cucikarpet-logo.png");
const QR = readFileSync(join(HERE, "qr-whatsapp.svg"), "utf8");

const W = 100, H = 150, BLEED = 3; // mm
const TW = W + 2 * BLEED, TH = H + 2 * BLEED;

const CSS = `
@import url("https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700&family=Figtree:wght@500;600;700&display=swap");
:root{--brand:#0B3BA8;--deep:#082C80;--sky:#BFE4FF;--ink:#0E1B3D}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Figtree,sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.tag{position:relative;width:${TW}mm;height:${TH}mm;overflow:hidden;background:#fff}
/* everything below is placed in trim coordinates: (0,0) = the top-left corner after cutting */
.trim{position:absolute;left:${BLEED}mm;top:${BLEED}mm;width:${W}mm;height:${H}mm}
.head{position:absolute;left:-${BLEED}mm;top:-${BLEED}mm;width:${TW}mm;height:${42 + BLEED}mm;
  background:linear-gradient(160deg,var(--brand),var(--deep))}
.head::after{content:"";position:absolute;inset:0;opacity:.18;
  background:linear-gradient(var(--sky) .3mm,transparent .3mm) 0 0/6mm 6mm,linear-gradient(90deg,var(--sky) .3mm,transparent .3mm) 0 0/6mm 6mm}
.logo{position:absolute;left:50%;top:11.5mm;transform:translateX(-50%);width:54mm;z-index:2}
.kick{position:absolute;left:0;right:0;top:28.5mm;text-align:center;font:600 7pt/1 Lexend;letter-spacing:.25em;color:var(--sky);z-index:2}
.lbl{font:700 6.5pt/1 Lexend;letter-spacing:.12em;color:var(--brand);text-transform:uppercase}
.no{position:absolute;left:5mm;right:5mm;top:46mm}
.nobox{margin-top:1.6mm;height:17mm;border:.7mm solid var(--brand);border-radius:2.5mm;display:flex;align-items:center;padding-left:3mm}
.nobox span{font:700 15pt/1 Lexend;color:#B9C7E6}
.fields{position:absolute;left:5mm;right:5mm;top:70mm;display:grid;gap:2.8mm}
.f{display:flex;align-items:flex-end;gap:2mm;height:6.4mm;border-bottom:.35mm solid #8FA3CC}
.f .lbl{white-space:nowrap;padding-bottom:1mm}
.f .x{margin-left:auto;font:600 8pt/1 Lexend;color:#8FA3CC;padding-bottom:1mm}
.types{position:absolute;left:5mm;right:5mm;top:108.5mm}
.types .grid{margin-top:2mm;display:grid;grid-template-columns:1fr 1fr;gap:2mm 3mm}
.types label{display:flex;align-items:center;gap:1.8mm;font:600 7.4pt/1.1 Figtree;color:var(--ink)}
.types i{flex:none;width:4mm;height:4mm;border:.45mm solid var(--brand);border-radius:.8mm}
.foot{position:absolute;left:-${BLEED}mm;top:128mm;width:${TW}mm;height:${22 + BLEED}mm;background:var(--deep);
  display:flex;align-items:center;gap:3mm;padding:0 ${BLEED + 5}mm ${BLEED}mm}
.qr{flex:none;width:19mm;height:19mm;background:#fff;border-radius:1.6mm;padding:1.5mm}
.qr svg{display:block;width:100%;height:100%}
.ft b{display:block;font:700 9pt/1.15 Lexend;color:#fff}
.ft span{display:block;font:500 7pt/1.35 Figtree;color:var(--sky);margin-top:.6mm}
`;

const tag = () => `<div class="tag"><div class="trim">
  <div class="head"></div>
  <img class="logo" src="${LOGO}" alt="cucikarpet.co"><div class="kick">TAG KARPET</div>
  <div class="no"><div class="lbl">No. tag</div><div class="nobox"><span>CK-</span></div></div>
  <div class="fields">
    <div class="f"><span class="lbl">Pelanggan</span></div>
    <div class="f"><span class="lbl">Telefon</span></div>
    <div class="f"><span class="lbl">Saiz</span><span class="x" style="margin-left:22mm">×</span><span class="x">kaki</span></div>
    <div class="f"><span class="lbl">Tarikh ambil</span></div>
  </div>
  <div class="types"><div class="lbl">Jenis</div><div class="grid">
    <label><i></i>Handmade / Wool / Silk</label><label><i></i>Shaggy</label>
    <label><i></i>Standard / Turki</label><label><i></i>Velvet / Tatami</label></div></div>
  <div class="foot"><div class="qr">${QR}</div>
    <div class="ft"><b>Imbas untuk WhatsApp kami</b><span>011-7449 3244 · cucikarpet.co</span><span>Karpet bersih, kami hantar balik.</span></div></div>
</div></div>`;

const page = (w, h, body, extra = "") =>
  `<!doctype html><html lang="ms"><head><meta charset="utf-8"><style>${CSS}@page{size:${w}mm ${h}mm;margin:0}html,body{width:${w}mm;height:${h}mm}${extra}</style></head><body>${body}</body></html>`;

function chrome(html, name, args) {
  const work = join(HERE, "work");
  mkdirSync(work, { recursive: true });
  const f = join(work, name + ".html");
  writeFileSync(f, html);
  execFileSync(CHROME, ["--headless=new", "--disable-gpu", "--hide-scrollbars", "--allow-file-access-from-files",
    "--virtual-time-budget=8000", ...args, "file://" + f], { stdio: "ignore" });
  console.log(name);
}

const pxPerMm = 96 / 25.4;

// One tag
chrome(page(TW, TH, tag()), "tag.pdf", ["--no-pdf-header-footer", `--print-to-pdf=${join(HERE, "tag.pdf")}`]);
chrome(page(TW, TH, tag()), "tag.png", [`--window-size=${Math.round(TW * pxPerMm)},${Math.round(TH * pxPerMm)}`,
  `--force-device-scale-factor=${300 / 96}`, `--screenshot=${join(HERE, "tag.png")}`]);

// A sheet: tags side by side, each with its own bleed, cut marks in the margin
const COLS = 5, ROWS = 5, M = 10; // mm
const SW = COLS * TW + 2 * M, SH = ROWS * TH + 2 * M;
let cells = "", marks = "";
for (let r = 0; r < ROWS; r++) for (let c = 0; c < COLS; c++)
  cells += `<div style="position:absolute;left:${M + c * TW}mm;top:${M + r * TH}mm">${tag()}</div>`;
const xs = [...Array(COLS)].flatMap((_, c) => [M + c * TW + BLEED, M + c * TW + BLEED + W]);
const ys = [...Array(ROWS)].flatMap((_, r) => [M + r * TH + BLEED, M + r * TH + BLEED + H]);
for (const x of xs) marks += `<b class="cm" style="left:${x}mm;top:1mm;width:.2mm;height:7mm"></b><b class="cm" style="left:${x}mm;top:${SH - 8}mm;width:.2mm;height:7mm"></b>`;
for (const y of ys) marks += `<b class="cm" style="top:${y}mm;left:1mm;height:.2mm;width:7mm"></b><b class="cm" style="top:${y}mm;left:${SW - 8}mm;height:.2mm;width:7mm"></b>`;
chrome(page(SW, SH, `<div style="position:relative;width:${SW}mm;height:${SH}mm">${cells}${marks}</div>`, "body{background:#fff}.cm{position:absolute;background:#000}"),
  "sheet-5x5.pdf", ["--no-pdf-header-footer", `--print-to-pdf=${join(HERE, `sheet-${COLS}x${ROWS}.pdf`)}`]);
console.log(`sheet: ${SW} × ${SH} mm (${(SW / 304.8).toFixed(2)} × ${(SH / 304.8).toFixed(2)} ft)`);
