# Jadual induk · 14 Dis 2026 – 13 Jan 2027

Every finished post across kempen 01–04, plus the explainer, in one calendar. The automatic
part lives in `posts.json` and goes into **Admin › Instagram** with one command; the
`social:publish` cron then publishes each post at its time (Malaysia time).

## Load it into the admin (on the server, over SSH or cPanel Terminal)

After deploying this commit:

```bash
cd ~/cucikarpet
php artisan social:import ~/repositories/cucikarpet.co/social/schedule/posts.json --dry-run --schedule
php artisan social:import ~/repositories/cucikarpet.co/social/schedule/posts.json
```

The second line brings everything in as **drafts**, to look through in Admin › Instagram.
When it all looks right, run it again with `--schedule`: the drafts become scheduled posts
(at a time you changed in the admin, if any), and nothing is added twice:

```bash
php artisan social:import ~/repositories/cucikarpet.co/social/schedule/posts.json --schedule
```

Needs: Instagram connected (Admin › Instagram shows no "belum disambung" warning) and the
cron running `schedule:run` every minute (DEPLOY-CPANEL.md). Check the first post goes out
on Mon 14 Dec before trusting the rest.

## When things go out

Picked for the peak hours in Malaysia, not from this account's data yet:

- **Feed, carousels and reels at 20:30** on weekdays, so their first hour lands in the
  8–10 pm peak (after dinner and Isyak). Reels on New Year's Eve go out at **12:30**, the lunch peak.
- **Stories at 21:00**, half an hour after the post, to send viewers to it while it is fresh.
- **No posts on Fridays** (weakest day, and Friday prayers take the lunch slot): Fri 18 Dec and
  Fri 8 Jan moved to the Thursday before. Weekend posts moved from 10:00 to 20:30.
- After two weeks, Instagram Insights shows when *your* followers are online (Insights ›
  Total followers › Most active times). Move the times to that, it beats any chart.

Sources: [SchedPilot, Malaysia 2026](https://schedpilot.com/best-time-to-post-on-instagram-in-malaysia/),
[RecurPost](https://recurpost.com/blog/best-times-to-post-on-instagram/),
[Sprout Social 2026](https://sproutsocial.com/insights/best-times-to-post-on-instagram/).

## Automatic (30 posts)

| Day | Time | Type | Post |
|---|---|---|---|
| Mon 14 Dec | 20:30 | Feed | K01 Hero: Karpet kotor? Kami ambil |
| Mon 14 Dec | 21:00 | Story | Story: Hero |
| Wed 16 Dec | 20:30 | Reel | Reel: Explainer 30s |
| Wed 16 Dec | 21:00 | Story | Story: Explainer 30s |
| Thu 17 Dec | 20:30 | Carousel | K01 Carousel Harga |
| Thu 17 Dec | 21:00 | Story | Story: Carousel Harga |
| Tue 22 Dec | 20:30 | Carousel | K01 Carousel Proses |
| Tue 22 Dec | 21:00 | Story | Story: Carousel Proses |
| Mon 28 Dec | 20:30 | Carousel | K02 Carousel Dalam |
| Mon 28 Dec | 21:00 | Story | Story: K02 Carousel Dalam |
| Tue 29 Dec | 20:30 | Reel | Reel: K02 Dalam |
| Tue 29 Dec | 21:00 | Story | Story: Reel K02 Dalam |
| Wed 30 Dec | 20:30 | Carousel | K02 Carousel Alahan |
| Wed 30 Dec | 21:00 | Story | Story: K02 Carousel Alahan |
| Thu 31 Dec | 12:30 | Reel | Reel: K02 Alahan |
| Thu 31 Dec | 13:00 | Story | Story: Reel K02 Alahan |
| Sat 2 Jan | 20:30 | Carousel | K02 Carousel Jaga |
| Sat 2 Jan | 21:00 | Story | Story: K02 Carousel Jaga |
| Sun 3 Jan | 20:30 | Reel | Reel: K02 Jaga |
| Sun 3 Jan | 21:00 | Story | Story: Reel K02 Jaga |
| Mon 4 Jan | 20:30 | Carousel | K03 Carousel Hapak |
| Mon 4 Jan | 21:00 | Story | Story: K03 Carousel Hapak |
| Wed 6 Jan | 20:30 | Carousel | K03 Carousel Kering |
| Wed 6 Jan | 21:00 | Story | Story: K03 Carousel Kering |
| Thu 7 Jan | 20:30 | Carousel | K04 Carousel Kami |
| Thu 7 Jan | 21:00 | Story | Story: K04 Carousel Kami |
| Mon 11 Jan | 20:30 | Carousel | K04 Carousel Wangi |
| Mon 11 Jan | 21:00 | Story | Story: K04 Carousel Wangi |
| Wed 13 Jan | 20:30 | Carousel | K04 Carousel Jadual |
| Wed 13 Jan | 21:00 | Story | Story: K04 Carousel Jadual |

Not scheduled: **K03 Banjir** comes in as a draft with no time. Stories announcing a post
are 1080×1920 images in `stories/` (rebuild: `node social/schedule/build-stories.mjs`);
stories after a reel reuse the reel's video. Reels are the 30 s cuts, compressed for upload,
in `reels/`.

## Manual (the API can't do these)

The Instagram API publishes images and videos only: no poll, question, link or mention
stickers, no music, and no "share this post to story". These stay in the app:

| Day | Time | Type | What |
|---|---|---|---|
| Tue 15 Dec | 12:30 | Story | Poll: "Karpet anda saiz berapa?" |
| Thu 17 Dec | 12:30 | Story | Behind the scenes: pickup and tagging (real clips) |
| Sat 19 Dec | 12:30 | Story | Question box: "Tanya apa-apa pasal cuci karpet" |
| Mon 21 Dec | 12:30 | Story | Answer 2–3 questions from the question box |
| Wed 23 Dec | 12:30 | Story | Open slots this week; opening hours over Christmas |
| Sat 26 Dec | 12:30 | Story | Rugs finished this week (real clips) |
| When filmed | 20:30 | Reel | Kempen 01 Reel 2 "Ukur", Reel 3 "Bilik air", Reel 1 "Hampir dibuang" (only with real before/after) |
| A flood in KL or Selangor | Same day | Carousel | K03 Banjir: imported as a draft; set a time in the admin when needed |
| Sun 27 Dec, Sun 10 Jan | 10:00 | Review | Count HARGA comments, DMs and bookings; paste insights for ig-audit |

## Changing the plan

Edit `posts.json` (time `at`, or `null` for a draft), then run the import again for new
titles, or change times directly in Admin › Instagram for posts already imported.
