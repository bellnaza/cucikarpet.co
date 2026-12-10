# Kempen 03 — "Musim tengkujuh"

Three carousels (1080×1350) about damp carpets in the rainy season: why they smell,
what to do after a flood, and how to dry a carpet at home. Same brand style as kempen 01
and 02; the shared look lives in `social/shared/brand.mjs`.

Rebuild: `node social/kempen-03/build.mjs`

## Files

| Post | Slides | Caption |
|---|---|---|
| Carousel Hapak: "Karpet berbau lepas hujan?" | `carousel-hapak/01–07.png` | `captions/1-carousel-hapak.txt` |
| Carousel Banjir: "Karpet kena banjir. Simpan atau buang?" | `carousel-banjir/01–07.png` | `captions/2-carousel-banjir.txt` |
| Carousel Kering: "Karpet tertumpah air? 5 langkah keringkan." | `carousel-kering/01–07.png` | `captions/3-carousel-kering.txt` |

## Suggested schedule (after kempen 02 ends on Sat 2 Jan)

| Date | Time | Post |
|---|---|---|
| Mon 4 Jan | 20:30 | Carousel Hapak (the problem) |
| Wed 6 Jan | 20:30 | Carousel Kering (what to do, and us) |
| Standby | Within a day of a flood in KL or Selangor | Carousel Banjir |

The flood carousel is a service post, not a sales post. Post it when there is a flood
nearby, not on a fixed date, so it reads as help and not as using a disaster to sell.

## Sources for every claim

| Claim on the slides | Source |
|---|---|
| Wet carpet with clean water: dry within 24–48 hours; fans and a dehumidifier | [US EPA, Mold Remediation guide, Table 1](https://epa.gov/mold/mold-remediation-schools-and-commercial-buildings-guide-chapter-4); [EPA, A Brief Guide to Mold, Moisture and Your Home](https://www.epa.gov/mold/brief-guide-mold-moisture-and-your-home) |
| Dirty or sewage water: don't run fans first; get help | US EPA, same guide |
| Throw out flood-wet items that can't be cleaned and dried within 24–48 hours | [US CDC, mold cleanup guide](https://www.cdc.gov/mold/cleanup-guide.html) |
| Carpet padding soaked by flood water: discard | CDC 2005 mold report (carpet and padding as porous, noncleanable); UGA extension sheet (moldy padding always discarded) |
| Gloves, boots, mask when mould is present | CDC mold cleanup guide |

## Honest notes

- **Dates to check before posting:** none of the slides name a date or a weather event,
  so they keep working all season.
- **The flood carousel says to throw most flooded carpets away.** That is what the
  sources say, and it builds trust. The last slide offers an honest look from a WhatsApp
  photo. **Confirm before posting** that you want to give that advice by WhatsApp, and
  that you tell people when a carpet is not worth cleaning.
- **No promise to save a flooded carpet,** no mould-kill claim, and no percentages.
  "Kami cuci ikut jenis fabrik, keringkan sepenuhnya dulu, baru periksa" is the process
  the website already states.
- **Sun drying for an hour or two** is general care advice (colour fading on wool and
  silk), not from the sources above.
- **Caption checks:** all three pass `caption.py` with no FAIL. The "one ask" warning is
  the usual one: it only knows the English word "comment". Hapak and Kering ask
  "Komen HARGA"; Banjir asks for a WhatsApp photo.
