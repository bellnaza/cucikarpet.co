# Kempen 04 — "Wangi sepanjang musim hujan"

Brand awareness plus care tips, for the rainy season. Three carousels (1080×1350): who
we are and how it works, 5 habits for a fresh carpet, and a care schedule worth saving.
Same brand style as kempen 01–03 (`social/shared/brand.mjs`).

Rebuild: `node social/kempen-04/build.mjs`

## Files

| Post | Slides | Caption |
|---|---|---|
| Carousel Kami: "Karpet kotor? Kami datang ambil." | `carousel-kami/01–07.png` | `captions/1-carousel-kami.txt` |
| Carousel Wangi: "Karpet kekal wangi? 5 tabiat mudah." | `carousel-wangi/01–07.png` | `captions/2-carousel-wangi.txt` |
| Carousel Jadual: "Jadual jaga karpet musim hujan." | `carousel-jadual/01–07.png` | `captions/3-carousel-jadual.txt` |

## Role of each post

- **Kami** is the brand post: what we do, the 4 steps, slots, rates, a worked price and
  the cancellation rule. Pin it to the profile grid; new followers land on it.
- **Wangi** is the reach post: tips people share. The ask is soft (cuci dalam is the
  last habit).
- **Jadual** is the save post: one slide per frequency, a summary on the cover.

## Suggested schedule (after kempen 03: Hapak Mon 4 Jan, Kering Wed 6 Jan)

| Date | Time | Post |
|---|---|---|
| Thu 7 Jan | 20:30 | Carousel Kami (pin it) |
| Mon 11 Jan | 20:30 | Carousel Wangi |
| Wed 13 Jan | 20:30 | Carousel Jadual |

## Facts on the slides, and where they come from

| Fact | Source |
|---|---|
| Rates per sqft, 40% deposit, RM150 free pickup (RM15 below), slots, 5–7 working days, 24 h cancellation | The website and `config/cucikarpet.php`, same as kempen 01 |
| 6 × 9 standard = 54 sqft = RM172.80; deposit RM69.12; balance RM103.68 | Worked from the rates above |
| Dry wet carpet within 24–48 hours | [US EPA, mold guide Table 1](https://epa.gov/mold/mold-remediation-schools-and-commercial-buildings-guide-chapter-4) |
| Baking soda to absorb odour; test wool and silk first | General care advice, not a sourced claim. The slide says it "helps absorb odour", nothing more |
| Deep clean at least once a year | Our own advice; the slide labels it "Cadangan kami" |

## Honest notes

- "Wangi" means clean and dry. No slide promises a scent or uses fragrance.
- No customer numbers, years in business, reviews or before-and-after claims.
- **Caption checks:** all three pass `caption.py` with no FAIL. The "one ask" warning is
  the usual one (the linter only knows the English "comment"); each asks "Komen HARGA".
