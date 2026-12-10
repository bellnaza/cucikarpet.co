// Shared by every shot: the rug drawing and a tiny animation driver.
// The picture depends only on t: frame(t) sets every element's style from t alone.

const clamp = (x) => Math.min(1, Math.max(0, x));
export const ease = (x) => 1 - Math.pow(1 - clamp(x), 3); // ease-out cubic

/**
 * Elements with data-in="seconds" fade and slide in at that time.
 *   data-fx="up" (default) | "left" | "pop" | "draw" (an SVG path drawn along its length)
 *   data-dur="seconds" (default .6)
 * data-count="172.80" on an element counts its number up from 0 (data-prefix="RM").
 * The whole shot fades out over its last .4 s, so cuts land on the same blue.
 */
export function shot(duration, extra) {
  const els = [...document.querySelectorAll("[data-in]")];
  for (const el of els) if (el.dataset.fx === "draw") {
    const len = el.getTotalLength(); el.style.strokeDasharray = len; el.dataset.len = len;
  }
  const counters = [...document.querySelectorAll("[data-count]")];
  const stage = document.querySelector(".stage");

  window.film = {
    duration,
    ready: Promise.all([
      document.fonts.load("700 100px Lexend"), document.fonts.load("600 40px Lexend"),
      document.fonts.load("500 40px Figtree"), document.fonts.ready,
    ]),
    frame(t) {
      for (const el of els) {
        const p = ease((t - +el.dataset.in) / +(el.dataset.dur || 0.6));
        const fx = el.dataset.fx || "up";
        if (fx === "draw") { el.style.strokeDashoffset = (1 - p) * +el.dataset.len; continue; }
        el.style.opacity = p;
        el.style.translate = fx === "up" ? `0 ${(1 - p) * 40}px` : fx === "left" ? `${(1 - p) * -60}px 0` : "0 0";
        el.style.scale = fx === "pop" ? String(0.8 + 0.2 * p) : "1";
      }
      for (const el of counters) {
        const p = ease((t - +el.dataset.in) / +(el.dataset.dur || 1.2));
        el.textContent = (el.dataset.prefix || "") + (+el.dataset.count * p).toFixed(+(el.dataset.dp ?? 2));
      }
      stage.style.opacity = 1 - clamp((t - (duration - 0.4)) / 0.4);
      extra?.(t);
    },
  };
}

// The website's hero rug (site.blade.php). Dimension lines and tag are optional.
export function rug({ w = "9 kaki", h = "6 kaki", sqft = "54", price = "RM172.80", dirty = false, tag = true, roll = true, dims = true } = {}) {
  return `<svg class="rug" viewBox="0 0 440 320">
  ${dims ? `<g stroke="var(--sky)" stroke-width="1.5" fill="none">
    <path data-in="0.6" data-fx="draw" data-dur="0.8" d="M44 30 H330"/><path d="M44 24 V36"/><path d="M330 24 V36"/>
    <path data-in="0.9" data-fx="draw" data-dur="0.8" d="M18 54 V262"/><path d="M12 54 H24"/><path d="M12 262 H24"/></g>
  <g fill="var(--sky)" font-family="Lexend" font-size="13" font-weight="500">
    <text x="187" y="22" text-anchor="middle">${w}</text>
    <text x="10" y="162" text-anchor="middle" transform="rotate(-90 10 162)">${h}</text></g>` : ""}
  <g stroke="var(--rug)" stroke-width="2" stroke-linecap="round">
    <path d="M44 62 h-10 M44 78 h-10 M44 94 h-10 M44 110 h-10 M44 126 h-10 M44 142 h-10 M44 158 h-10 M44 174 h-10 M44 190 h-10 M44 206 h-10 M44 222 h-10 M44 238 h-10 M44 254 h-10"/></g>
  <rect x="44" y="54" width="290" height="208" rx="4" fill="var(--rug)"/>
  <rect x="58" y="68" width="262" height="180" rx="2" fill="none" stroke="var(--rug-line)" stroke-width="2"/>
  <rect x="68" y="78" width="242" height="160" rx="2" fill="none" stroke="var(--rug-line)" stroke-width="1" stroke-dasharray="4 5"/>
  <path d="M189 104 L245 158 L189 212 L133 158 Z" fill="var(--rug-line)"/>
  <path d="M189 126 L223 158 L189 190 L155 158 Z" fill="var(--rug)"/>
  <circle cx="189" cy="158" r="8" fill="var(--rug-line)"/>
  ${dirty ? `<g class="dirt" fill="#8A6A3C"><circle cx="96" cy="100" r="9" opacity=".28"/><circle cx="112" cy="112" r="4" opacity=".3"/>
    <circle cx="262" cy="92" r="7" opacity=".25"/><circle cx="292" cy="206" r="10" opacity=".22"/>
    <circle cx="140" cy="222" r="6" opacity=".3"/><circle cx="232" cy="176" r="5" opacity=".26"/>
    <ellipse cx="300" cy="130" rx="12" ry="6" opacity=".18"/><ellipse cx="88" cy="190" rx="9" ry="5" opacity=".22"/></g>` : ""}
  <g class="sparkle" fill="#fff"><path d="M112 84 l2.5 7.5 7.5 2.5 -7.5 2.5 -2.5 7.5 -2.5 -7.5 -7.5 -2.5 7.5 -2.5z"/>
    <path d="M286 112 l2 6 6 2 -6 2 -2 6 -2 -6 -6 -2 6 -2z"/><path d="M236 222 l3 9 9 3 -9 3 -3 9 -3 -9 -9 -3 9 -3z"/></g>
  ${roll ? `<rect x="326" y="46" width="44" height="224" rx="22" fill="var(--sky)"/>
  <ellipse cx="348" cy="258" rx="22" ry="10" fill="var(--rug)" stroke="var(--rug-line)" stroke-width="1.5"/>
  <path d="M348 258 m-14 0 a14 6 0 1 0 28 0 a10 4.5 0 1 0 -20 0 a6 3 0 1 0 12 0" fill="none" stroke="var(--rug-line)" stroke-width="1.2"/>` : ""}
  ${tag ? `<path d="M370 120 C 392 120, 392 150, 384 168" stroke="var(--sky)" stroke-width="1.5" fill="none"/>
  <g class="tag" transform="translate(356 168) rotate(6)"><rect width="78" height="96" rx="8" fill="#fff"/>
    <circle cx="39" cy="12" r="4" fill="var(--brand)"/>
    <text x="39" y="40" text-anchor="middle" font-family="Lexend" font-size="20" font-weight="600" fill="var(--brand)">${sqft}</text>
    <text x="39" y="55" text-anchor="middle" font-family="Figtree" font-size="11" fill="var(--brand)">sqft</text>
    <line x1="12" y1="64" x2="66" y2="64" stroke="var(--brand)" stroke-dasharray="3 3" opacity=".5"/>
    <text x="39" y="82" text-anchor="middle" font-family="Lexend" font-size="12" font-weight="600" fill="var(--brand)">${price}</text></g>` : ""}
</svg>`;
}
