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

The inline script at the end of `<body>` does exactly four things:

1. Live-updates the local time (Europe/Bucharest) in the hero status panel.
2. Assembles email addresses from `data-user` / `data-domain` / `data-tld`
   attributes so that the literal `victor@niculae.net` string is **never**
   present in the HTML source. This is anti-bot obfuscation.
3. Updates the copyright year in the footer (`#js-year`).
4. **Computes all year-based durations dynamically** from three anchor
   constants — `CAREER_START` (2009), `LARAVEL_START` (2017),
   `APOTECA_START` (2016) — and injects the results into 5 DOM nodes:
   - `#js-career-word` — hero tagline ("seventeen years deep")
   - `#js-php-yrs` — status panel ("17 yrs")
   - `#js-laravel-yrs` — status panel ("9 yrs")
   - `#js-apoteca-word` — Apoteca outcome ("ten years of single-handed...")
   - `#js-laravel-word` — Adevărul Track record ("nine years ago")

   **Rule**: never hardcode a year-based duration on this page that will
   age. If you add a new "X years of Y" phrase, wrap it in a span with an
   `id="js-..."` and update the JS block to compute and inject it. The
   anchor constants live at the top of the script — change them there if
   the start dates ever need to be re-stated.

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

## Two Tech Lead positions in parallel

Victor currently holds **TWO Tech Lead positions simultaneously** at two
different US SaaS companies:

1. **Tech Lead at Realtime Feedback** (since 2022) — built the entire
   engineering team from scratch + owns the conversational AI side of
   the product end-to-end.
2. **Tech Lead, Integrations at FieldPulse** (since 2025) — leads the
   third-party integrations effort.

This is the **single strongest senior signal on the page**. Two
parallel Tech Lead positions for two different US companies is rare even
for full-time staff engineers, and almost unheard of for contractors.
Surface it where it matters; never downgrade it.

When updating the page, make sure these two roles are visible in:
- Hero status panel (`current_role: Tech Lead · RTF + FieldPulse`)
- Currently · in parallel section (each entry's body starts with
  the Tech Lead designation in `<b>`)
- Track record section (each entry's `<h4>` includes the Tech Lead suffix)

If you're tempted to pick "the most prominent" Tech Lead position to feature,
**don't**. Both are real, both should be visible, both reinforce each other.

## Victor is not an agency — but he has a trusted bench

Victor has a small network of engineers and designers he's worked with for
years and brings in when a project needs skills outside his core (most
commonly UI/UX, but also additional backend / frontend / DevOps / fullstack
hands). He also **built and grew the engineering team at RTF** — that's
the credential that makes the bench-claim load-bearing.

**The positioning rules are strict here:**

1. **Victor is the technical lead and primary contact on every engagement.**
   The client always works with him directly. The collaborators come and go
   based on the work, but Victor is the constant.
2. **Never call him an agency.** Never write "team of N", "we", or "our
   agency". The voice stays first-person singular throughout the page.
3. **Never use the word "subcontract".** It scales his perceived value
   downward. The framing is *"I bring people with me"*, not *"I outsource"*.
4. **Frame the bench as a *feature*, not as a *capacity hack*.** The
   purpose is to turn his admitted limitations (most importantly "I'm not
   a designer") from a liability into proof of maturity ("knows his limits,
   has the right people for them").
5. **The word "team" can be used carefully** — as in "the team I bring with
   me" — but never as "my team" (sounds like employees) or "our team"
   (sounds like agency). The current page uses the e-tag `the team` for
   exactly this reason.
6. **Don't quantify the bench.** No "I work with a team of 8". No
   numbers. Stay vague — "a small circle", "people I trust completely".
   Numbers anchor expectations and date the page.

The RTF team-building is the **proof point** that this isn't aspirational
— see his second outcome line in the Track record entry for RTF. Use it
when defending the positioning to a skeptical reader.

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

## File map and the **public / private boundary**

The project is split into two zones. **The boundary is load-bearing:**
anything outside `public/` must NEVER be uploaded or served.

```
niculae-landing/
│
├── public/               ← deployed (Cloudflare Workers Static Assets)
│   ├── index.html
│   ├── style.css
│   ├── favicon.svg
│   ├── favicon-16.png
│   ├── favicon-32.png
│   ├── apple-touch-icon.png
│   ├── og.png
│   ├── robots.txt
│   ├── sitemap.xml
│   └── humans.txt
│
├── og.svg                ← build source for og.png — NOT served
├── wrangler.toml         ← cloudflare config (points at ./public)
│
├── CLAUDE.md             ← this file — NOT served
├── CONTENT.md            ← biographical source of truth — NOT served
├── DECISIONS.md          ← design decisions log — NOT served
└── README.md             ← deploy & regen instructions — NOT served
```

### Rules for the boundary

1. **Never** put a file with the suffix `.md` inside `public/`. Markdown
   files are for context preservation, not for the public web. If Victor
   ever wants a publicly visible markdown-rendered piece (e.g. a /notes
   page), it must be rendered to HTML and placed in `public/` as HTML —
   not as raw `.md`.
2. **Never** put `og.svg` (or any other build source) inside `public/`.
   Build sources stay at the project root.
3. **Never** edit `wrangler.toml`'s `[assets] directory` away from
   `./public`. The whole privacy boundary depends on it.
4. **When generating / regenerating assets**, always read from the
   correct location and write to the correct location:
   - `og.svg` is at the **root**; `og.png` is written to `public/`
   - `favicon.svg` is in `public/` (it's both source and public asset);
     PNG variants are also written to `public/`
   See `README.md` for the exact regen commands.
5. **When adding a new public asset**, place it in `public/` and link to
   it with an absolute path starting with `/` (e.g. `/new-image.png`).
   Cloudflare Workers serves `public/` as the site root, so `/foo` maps
   to `public/foo`.

If you're ever unsure whether a file should be public, default to private.
You can always promote a file to `public/` later; it's harder to clean up
something that has already been indexed by Google.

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
