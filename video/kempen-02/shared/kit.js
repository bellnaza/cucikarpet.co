// Shared by every shot. The picture depends only on t: frame(t) sets every style from t alone.
// Shots have no way out of their own: the cut's transition lives in film.html.

const clamp = (x) => Math.min(1, Math.max(0, x));
export const ease = (x) => 1 - Math.pow(1 - clamp(x), 3);                  // ease-out cubic
const back = (x) => { x = clamp(x); const c = 1.9; return 1 + (c + 1) * Math.pow(x - 1, 3) + c * Math.pow(x - 1, 2); }; // overshoot

/**
 * data-in="s" brings an element in at s seconds; data-dur (default .5) how long it takes.
 *   data-fx: up (default) | left | right | pop (overshoots) | zoom (from big) | fade
 *            | mark (sweeps a .mark highlighter in) | draw (an SVG path drawn along its length)
 * data-count="50" counts its text up from 0 (data-prefix, data-suffix, data-dp).
 * data-crawl="x0 y0 x1 y1" with data-in/data-dur moves an absolutely placed element,
 *   wiggling as it goes (a mite walking).
 */
export function shot(duration, extra) {
  const els = [...document.querySelectorAll("[data-in]")];
  for (const el of els) if (el.dataset.fx === "draw") {
    const len = el.getTotalLength(); el.style.strokeDasharray = len; el.dataset.len = len;
  }
  window.film = {
    duration,
    ready: Promise.all([document.fonts.load("800 100px Lexend"), document.fonts.load("700 40px Lexend"),
      document.fonts.load("600 40px Figtree"), document.fonts.ready]),
    frame(t) {
      for (const el of els) {
        const d = +(el.dataset.dur || 0.5), x = (t - +el.dataset.in) / d, p = ease(x), fx = el.dataset.fx || "up";
        if (el.dataset.crawl !== undefined) {
          const [x0, y0, x1, y1] = el.dataset.crawl.split(" ").map(Number), q = clamp(x);
          el.style.left = x0 + (x1 - x0) * q + "px"; el.style.top = y0 + (y1 - y0) * q + "px";
          el.style.rotate = (+(el.dataset.rot || 0) + Math.sin(t * 14 + x0) * 6) + "deg";
          el.style.opacity = clamp(x * 6);
          continue;
        }
        if (el.dataset.count !== undefined) {
          const v = +el.dataset.count * p;
          el.textContent = (el.dataset.prefix || "") + v.toFixed(+(el.dataset.dp || 0)) + (el.dataset.suffix || "");
        }
        if (fx === "draw") { el.style.strokeDashoffset = (1 - p) * +el.dataset.len; continue; }
        if (fx === "mark") { el.style.setProperty("--m", p * 100 + "%"); continue; }
        el.style.opacity = fx === "zoom" ? clamp(x * 2) : clamp(x * 1.6);
        el.style.translate = fx === "up" ? `0 ${(1 - p) * 70}px` : fx === "left" ? `${(1 - p) * -120}px 0`
          : fx === "right" ? `${(1 - p) * 120}px 0` : "0 0";
        el.style.scale = fx === "pop" ? String(0.4 + 0.6 * back(x)) : fx === "zoom" ? String(1 + (1 - p) * 0.8) : "1";
      }
      extra?.(t);
    },
  };
}

/** Allergen specks drifting up, the same for the same t (seeded, no randomness at draw time). */
export function specks(box, n, { w = 880, h = 700, seed = 7 } = {}) {
  let s = seed; const rnd = () => ((s = (s * 16807) % 2147483647) / 2147483647);
  const ds = Array.from({ length: n }, () => {
    const d = document.createElement("div"); d.className = "dot";
    const size = 6 + rnd() * 14; Object.assign(d.style, { width: size + "px", height: size + "px" });
    box.appendChild(d);
    return { d, x: rnd() * w, y: rnd() * h, v: 60 + rnd() * 120, a: 0.25 + rnd() * 0.5, ph: rnd() * 6 };
  });
  return (t, start = 0) => {
    const on = clamp((t - start) / 0.6);
    for (const p of ds) {
      const y = ((p.y - p.v * t) % h + h) % h;
      p.d.style.left = p.x + Math.sin(t * 1.5 + p.ph) * 18 + "px"; p.d.style.top = y + "px";
      p.d.style.opacity = on * p.a * clamp(y / 120);
    }
  };
}

/** A house dust mite (stylised, not to scale). */
export function mite({ size = 120, color = "var(--sky)" } = {}) {
  const legs = [[-1, 38], [-1, 48], [-1, 58], [-1, 68], [1, 38], [1, 48], [1, 58], [1, 68]]
    .map(([s, y], i) => `<path d="M${50 + s * 16} ${y} q${s * 14} ${i % 4 < 2 ? -8 : 6} ${s * 24} ${i % 4 < 2 ? -2 : 14}" />`).join("");
  return `<svg width="${size}" height="${size}" viewBox="0 0 100 100" style="display:block">
  <g stroke="${color}" stroke-width="3.4" fill="none" stroke-linecap="round">${legs}</g>
  <ellipse cx="50" cy="56" rx="20" ry="25" fill="${color}"/><ellipse cx="50" cy="28" rx="9" ry="7" fill="${color}"/>
  <g stroke="var(--brand-deep)" stroke-width="1.6" stroke-linecap="round" opacity=".35">
    <path d="M42 50 q8 4 16 0"/><path d="M40 60 q10 5 20 0"/><path d="M42 70 q8 4 16 0"/></g></svg>`;
}

/** The website's hero rug, without dimension lines or tag. */
export function rug({ dirty = false } = {}) {
  return `<svg class="rug" viewBox="30 50 310 220">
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
    <ellipse cx="300" cy="130" rx="12" ry="6" opacity=".18"/><ellipse cx="88" cy="190" rx="9" ry="5" opacity=".22"/></g>` : ""}
</svg>`;
}
