# CLAUDE.md

> Project context for future Claude sessions. Read this first.

## What this is

This is **niculae.net** — Victor Niculae's personal one-page landing site.
It is the page he sends to potential clients before they decide to write to him.

It is **not** a CV, **not** a portfolio, **not** a marketing page in the
traditional sense. It is a self-contained essay-shaped engineer page that
positions Victor as a senior backend & cloud engineer / Tech Lead, available
selectively for high-quality contract work.

## What it is hosted on

- DNS: Cloudflare
- Hosting: Cloudflare Pages (or Workers Sites)
- Analytics: **Cloudflare Web Analytics, edge-side, automatic setup**
  — there is **no analytics JavaScript in the page**, by design
- Domain: `https://niculae.net`

The "no tracking, no cookies, no newsletter" claim in the footer is **literal
and load-bearing**. Do not break it. If asked to add analytics, redirect to the
Cloudflare edge-side option, never inject a third-party tracker.

## Tech stack (and constraints)

- **Vanilla HTML5 + CSS3 + minimal vanilla JavaScript.** Hand-written.
- **No build step, no bundler, no framework, no preprocessor.** Two files
  (`index.html` + `style.css`) plus one inline `<script>` block at the bottom
  of the body.
- **Fonts**: Google Fonts — `Geist` and `Geist Mono`. **Only these two.**
- **No icon libraries.** Glyphs are rendered as text or unicode.
- **Total page weight target: under 200 KB including fonts.**

### What the JS does (and doesn't do)

The inline script at the end of `<body>` does exactly two things:

1. Live-updates the local time (Europe/Bucharest) in the hero status panel.
2. Assembles email addresses from `data-user` / `data-domain` / `data-tld`
   attributes so that the literal `victor@niculae.net` string is **never**
   present in the HTML source. This is anti-bot obfuscation.

**Do not** add page tracking, third-party scripts, cookie banners, A/B testers,
chat widgets, or newsletter forms. None of these belong here.

## Tone rules — CRITICAL

The tone went through several iterations during the original build. Read
`DECISIONS.md` for the full history. The short version:

- **Engineering, not literary.** No serifs anywhere. No Instrument Serif, no
  Fraunces, no Newsreader, no editorial italic display fonts. The original
  cream-paper editorial direction was rejected by Victor as "too literary".
- **No marketing fluff.** Avoid words like "passionate", "spearheaded",
  "leveraged", "drove growth", "innovative solutions". Avoid bragging
  superlatives.
- **Understated, calm, autoritar.** First person, short sentences, occasional
  dry humor, no exclamation marks.
- **Show, don't tell.** Don't write "I care about quality"; demonstrate it
  through specific behaviors ("I'm stubborn about three things: the data
  model, the boundaries between components, and what happens when something
  breaks").
- **No "Available" badges.** Removing the availability dot was a deliberate
  positioning move. See DECISIONS.md.
- **Do not put a numeric day-rate on the page.** This was discussed and
  deliberately rejected. The Engagement section says "Senior European range,
  I'll send a clear number after a 30-minute call". Keep that.

## Things you must NOT change without explicit confirmation

1. The fact that **`victor@niculae.net` does not appear as a literal string in
   HTML source**. All email rendering goes through the JS obfuscation layer.
2. The footer line **"No tracking · No cookies · No newsletter"**. This must
   stay literally true.
3. The tone rules above.
4. The accent color `#c2410c` (light) / `#f97316` (dark). It is the only
   color besides black/white/grays on the page.
5. The two-font lock: **Geist + Geist Mono only**.
6. The "Long-running · sole owner" sub-section in *Currently · in parallel*
   that highlights Apoteca with a green kbd badge. This is the strongest
   credibility signal on the page and was hard-won through several iterations.
7. The Track record outcome lines (the highlighted `→ ...` lines under each
   entry). They are written in Victor's voice and are calibrated to be
   plausible without exaggeration.

## Things that ARE in scope to update

- Adding new clients to the Track record (when contracts are signed — never
  before).
- Updating the hero status panel (`current_role`, `current_clients`,
  `stack_today`, `open_repos`).
- Adding new entries to *Lately on my mind*.
- Updating the `lastmod` field in `sitemap.xml` when the page changes
  meaningfully.
- Regenerating `og.png` (see README.md for the command).
- Adding new sub-sections to *How I work* if Victor articulates new principles.

## How to write about AI on this page

This is sensitive positioning. Get it wrong and Victor reads as a "vibe
coder" — someone who lets AI write everything because they can't write code
themselves. The market has a real backlash against this profile right now,
and serious leads scan for it.

**The frame is**: Victor is the load-bearing engineer. AI is a tool that
makes him faster. Never the reverse.

Rules when writing about AI on the page:

1. **Lead with what AI doesn't do**, not what it does. The phrase pattern
   is "I use [tools]. *But* the load-bearing decisions still need [the
   human judgment]." Always introduce the limit before the enthusiasm.
2. **Never sound defensive** ("I'm not just an AI dev, I actually code!"
   is itself a tell). The way to avoid defensiveness is to frame Victor
   as the discriminator — someone who knows when to use AI and when not to.
   Confidence, not justification.
3. **Anchor to load-bearing decisions**: data model, boundaries between
   components, what happens when something breaks. These are the same
   "three things" Victor is stubborn about in *How I work*. Reusing them
   creates throughline across sections.
4. **The 3am callback** ("the part that pages you at 3am" / "what gets
   you in trouble at 3am") is a deliberate echo of the hero tagline. Use
   it when you need to invoke the production-pressure context.
5. **End with a punch line that flips ownership.** The current ending is
   *"AI makes me faster at being that someone. It doesn't make me one."*
   That sentence is doing all the heavy lifting. If you rewrite this
   article, write something equivalently strong; don't downgrade it to
   "AI is just a tool" or other dead phrases.
6. **Tools mentioned: Claude, Codex, Gemini, Cursor** — in that order, all
   four. This signals "I evaluate tools, I'm not married to one vendor",
   which is also a senior signal.

## Naming & positioning rules (verbatim)

These are exact phrasings that were chosen deliberately. Do not paraphrase
them away.

- **Realtime Feedback** — one word, no hyphen, no space. Not "Real Time
  Feedback". The brand name.
- **FieldPulse** — described as **"Field Service Management Software"**, not
  "SaaS for X". This is the standard industry category term (the same way
  ServiceTitan, Housecall Pro, and Jobber position themselves). It's how
  buyers in this space search.
- **ACS** — described as an **"API-first SaaS fintech platform"** built
  **"from zero"**. Do **not** list AWS Lambda internals, sync mechanisms,
  or HMAC details on the page — they read as inside-baseball and dilute
  the positioning. The broad stack (**Laravel 13 + Postgres / Next 16 +
  HeroUI v3 / AWS + Cloudflare**) is the correct level of detail.

## NDA / sensitive content

Victor is currently Tech Lead, Integrations at **FieldPulse** (a US SaaS).
Internal/sensitive numbers exist about FieldPulse (revenue, headcount,
funding rounds). **Never put internal numbers on this page.** The current
phrasing "VC-backed US SaaS competing with ServiceTitan, Housecall Pro and
Jobber" is the safe ceiling — these competitors are publicly known and
quoting them is OK; quoting FieldPulse's revenue or fundraising is not.

Same rule applies to RTF (Real Time Feedback): describe the work, never quote
internal metrics, customer names, or unreleased product plans.

## Source repositories (where Victor's claims can be verified)

If you ever need to verify or update something about Victor's experience, the
following repositories on his machine are the source of truth:

- `/Users/elnino/Dev/RTF/repos/feedback` — Real Time Feedback (Laravel + React + AWS)
- `/Users/elnino/Dev/acs/repos/sg-app` — ACS backend (Laravel 12 + Postgres)
- `/Users/elnino/Dev/acs/repos/sg-front-v3` — ACS frontend (Next 16 + Cloudflare Workers)
- `/Users/elnino/Dev/acs/repos/lambda-scheduler` — AWS Lambda HMAC cron trigger
- `/Users/elnino/Dev/acs/repos/lambda-sync-acs` — AWS Lambda RDS Postgres user sync
- `/Users/elnino/Dev/apoteca/repos/apoteca-shop` — Apoteca (Phalcon, sole-author since 2016)

His commit author email across all of these is `victor@niculae.net`.

For biographical facts that **don't** come from code (job titles, dates,
positioning), see **`CONTENT.md`** in this folder.

## File map

```
niculae-landing/
├── index.html            ← THE site
├── style.css             ← all styles
├── favicon.svg           ← modern browsers
├── favicon-16.png        ← legacy fallback
├── favicon-32.png        ← legacy fallback
├── apple-touch-icon.png  ← iOS home screen, 180×180
├── og.png                ← OG / Twitter / LinkedIn preview, 1200×630
├── og.svg                ← editable source for og.png
├── robots.txt            ← allows search engines, blocks AI training crawlers
├── sitemap.xml           ← single URL, update lastmod when content changes
├── humans.txt            ← linked from footer
├── CLAUDE.md             ← this file
├── README.md             ← deploy & regen instructions for humans
├── CONTENT.md            ← biographical / positioning source of truth
└── DECISIONS.md          ← design decisions log with rationale
```

## When working on this project

1. **Read this file first.** Then `CONTENT.md` if you need bio facts, then
   `DECISIONS.md` if you're about to revisit something we already debated.
2. **Match the existing voice exactly.** Re-read 3-4 paragraphs of the
   current `index.html` before writing new copy. The voice is specific.
3. **Match the existing visual system exactly.** Re-read 30 lines of
   `style.css` before adding new styles. The system has tokens, mono labels,
   `kbd` badges, hairline rules, and a single accent color. Don't reinvent.
4. **Confirm before doing anything destructive** — adding new sections,
   restructuring layout, changing fonts, changing colors, adding tracking.
5. **Never fabricate facts about Victor's career.** If you don't know
   something, ask him. Don't invent metrics, customer names, or outcomes.
