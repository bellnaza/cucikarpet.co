# Kempen 02 — "Apa ada dalam karpet anda"

Three carousels (1080×1350) about dust mites, allergies and carpet care. Same brand
style as kempen 01; the shared look lives in `social/shared/brand.mjs`.

Rebuild: `node social/kempen-02/build.mjs`

## Files

| Post | Slides | Caption |
|---|---|---|
| Carousel Dalam: "Nampak bersih. Cuba tengok dekat." | `carousel-dalam/01–07.png` | `captions/1-carousel-dalam.txt` |
| Carousel Alahan: "Kulit gatal? Bersin pagi-pagi?" | `carousel-alahan/01–07.png` | `captions/2-carousel-alahan.txt` |
| Carousel Jaga: "5 cara kurangkan hama dalam karpet." | `carousel-jaga/01–07.png` | `captions/3-carousel-jaga.txt` |

## Suggested schedule (after kempen 01 ends)

| Date | Time | Post |
|---|---|---|
| Mon 28 Dec | 20:30 | Carousel Dalam (the problem) |
| Wed 30 Dec | 20:30 | Carousel Alahan (why it matters) |
| Sat 2 Jan | 20:30 | Carousel Jaga (what to do, and us) |

## Sources for every health claim

| Claim on the slides | Source |
|---|---|
| Mites eat shed skin and live in carpets, mattresses, sofas | [American Lung Association](https://lung.org/clean-air/at-home/indoor-air-pollutants/dust-mites), [Harvard Health](https://www.health.harvard.edu/allergies/control-dust-mites-control-allergy-symptoms) |
| They thrive above 50% humidity; keep it below 50% | American Lung Association; [URMC Children's Hospital](https://www.urmc.rochester.edu/childrens-hospital/allergy/dust-mites) |
| Allergen comes from droppings and dead mites, stirred up into the air | American Lung Association |
| Triggers rhinitis and itchy eyes, worsens asthma | American Lung Association; [Indiana Dept. of Health asthma fact sheet](https://www.in.gov/health/reports/breatheasyville/triggers/dustmites.html) |
| Carpets are a main allergen reservoir after mattresses | [Pubmed 12220467](https://pubmed.ncbi.nlm.nih.gov/12220467/) (2002) |
| Reducing mite allergen at home reduced atopic eczema | Tan et al., *The Lancet* 1996; 347: 15–18 |
| Vacuum with a HEPA filter; people with asthma out of the room | Harvard Health; American Lung Association |

## Honest notes

- **No cure claims.** The slides say mite allergen can trigger or worsen eczema in
  people who are sensitised, and slide 7 of Alahan says to see a doctor. Nothing says
  cleaning a carpet treats eczema or asthma.
- **No invented numbers.** The only figure is the 50% humidity threshold. "At least once
  a year" for a deep clean is our own advice, and the slide says so ("Kami cadangkan").
- **Our process, as the website states it:** wash by fabric type, dry fully, then check.
  No claim about killing a percentage of mites.
- **Caption checks:** all three pass `caption.py` with no FAIL. The "one ask" warning is
  the usual one: it only knows the English word "comment", and each caption has one ask
  ("Komen HARGA").
