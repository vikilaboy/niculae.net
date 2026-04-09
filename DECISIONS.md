# DECISIONS.md

> Design and content decisions, with the **why** behind each one.
> Read this before revisiting anything that already feels settled — there is
> usually a reason a previous version was rejected.

Ordered roughly chronologically.

---

## Tone iterations (we tried 3, kept the 3rd)

### Iteration 1 — "personal essay, blog-y"
First-person paragraphs, longer sentences, story-shaped openings ("let me
tell you about a button"). **Rejected** — Victor said it sounded "prea spre
poveste" / too narrative.

### Iteration 2 — "literary editorial / quarterly journal"
Cream paper background, Instrument Serif italic display, Newsreader body,
Roman numerals in the margin, drop caps, oxblood accent. **Rejected** —
Victor said it "still bate catre ceva literar". The Instrument Serif italic
was the specific culprit. Whole direction discarded.

### Iteration 3 — "modern engineering portfolio" ✅
Geist + Geist Mono only. No serifs anywhere. Burnt-orange accent. Mono
metadata labels. Section numbers in mono with `/`. Hairline rules. Status
panel terminal-style. Live local time. This is what shipped.

**Rule for the future**: do not propose serif display fonts unless explicitly
requested. The literary direction was tried and rejected.

---

## Removed: availability badge

The topbar originally had a pulsing green dot + "Open for new work · Q3—Q4
2026". **Removed** for three reasons:

1. **It diluted the Tech Lead positioning.** A Tech Lead at a VC-backed US
   SaaS doesn't advertise availability — they get inquiries anyway.
2. **It dated the page.** "Q3—Q4 2026" is a placeholder that needs to be
   updated; less surface area = less maintenance.
3. **Scarcity from silence is stronger than scarcity declared.** Not
   advertising availability reads as *less* available, which raises status.

Replaced with: `Bucharest, RO · 44.43°N 26.10°E`. Calm, factual,
zero-marketing.

**Rule**: do not re-add availability messaging unless Victor explicitly asks.

---

## Removed: numeric day rate

Discussed adding a specific day rate (e.g. "From €600/day"). **Rejected**
for these reasons:

1. **Anchors negotiation downward.** A client who would have paid €900
   pays €600 once they see the number.
2. **Filters the wrong direction.** Scares away high-budget clients who
   don't shop on price; attracts low-budget clients who do.
3. **Ages the page.** Rates need updating; the number becomes a chore.
4. **Breaks the tone.** The rest of the page is calm/qualitative; a number
   in the middle reads as a pricing table.

Replaced with: *"Senior European range. I'll send a clear number after a
30-minute call where we figure out whether the fit makes sense at all — for
both of us."* This filters by budget implicitly and forces a conversation,
which is the strongest sales tool Victor has.

**Rule**: never put a specific day rate on the page.

---

## Three currencies — yes

Added EUR / USD / GBP after Victor noted he actually invoices in all three
(RTF + FieldPulse = USD, ACS = GBP, EU leads = EUR). Phrasing
"whichever is easiest on your side" signals senior-consultant flexibility,
not freelancer rigidity.

---

## Apoteca — kept, reframed (not removed)

Victor's instinct was to remove Apoteca from the page because it "felt small
and old". **We kept it**, but reframed:

- Moved it from the *Currently · in parallel* main list (which is for active
  feature builds) into a sub-section under a hairline divider labeled
  "Long-running · sole owner".
- Highlighted with a **green** kbd badge (vs the orange on the active
  builds) to visually separate the categories.
- Added an outcome line: *"nine years of single-handed ownership of a
  production SaaS — the part of my CV I'm most proud of."*

**Why this matters**: Apoteca is the strongest credibility signal on the
entire page. It is the only thing that *literally proves* the tagline ("the
parts that have to work — and keep working — long after the tutorial ends").
Without it, the tagline is rhetoric. With it, the tagline is documentation.

**Rule**: do not remove Apoteca. Do not move it back into the main "active
builds" list. The two-tier structure (active + long-running) is correct.

---

## FieldPulse — added with NDA-aware phrasing

When FieldPulse became a real client (Tech Lead, Integrations, since
November 2025), it was added in three places: hero status panel, *Currently
in parallel*, and *Track record*.

The phrasing is deliberately calibrated:

- ✅ **Allowed**: "VC-backed US SaaS for HVAC, plumbing, electrical, and
  home-service businesses. The same space as ServiceTitan, Housecall Pro
  and Jobber. Laravel, PHP, AWS."
- ❌ **Not allowed**: any internal numbers ($26M ARR, $80M raised),
  customer names, fundraising details, headcount, internal product roadmap.

The competitor name-drop is the safe ceiling. Those companies are publicly
known; quoting them places FieldPulse in context for anyone in B2B SaaS
without violating any NDA.

**Rule**: never put internal FieldPulse numbers on the page.

---

## Email obfuscation via JS

All email addresses on the page are stored as `data-user`, `data-domain`,
`data-tld` attributes and assembled by JavaScript at render time. The
literal string `victor@niculae.net` does not exist in the HTML source.

This blocks the vast majority of HTML-scraping spam bots without affecting
real users (whose browsers run the script in milliseconds).

**Rule**: never hardcode the email address as plain text in HTML.

---

## "Trusted by" / "Shipped for" strip

Added below the hero. Lists FieldPulse, Real Time Feedback, Oscar Car
Rental, Adevărul Holding, eMAG, Apoteca + "more". Ordered with the
strongest, most recent (FieldPulse, RTF) first.

**Rule**: only add companies after contracts are signed. Never list a
client who is still in conversation as if they were already engaged.

---

## SEO additions

Added in one batch after the visual design was settled:

- Title, meta description, canonical URL
- Open Graph tags (profile type)
- Twitter Card (summary_large_image)
- JSON-LD Person schema (with knowsAbout listing 23 technologies)
- JSON-LD WebSite schema
- robots.txt allowing search engines but **blocking AI training crawlers**
  (GPTBot, ClaudeBot, anthropic-ai, CCBot, Google-Extended, PerplexityBot,
  Applebot-Extended, Bytespider, meta-externalagent)
- sitemap.xml
- humans.txt (linked from footer)
- Favicon set: SVG + 16/32 PNG fallbacks + apple-touch-icon
- og.png (1200×630, generated from og.svg via Chrome headless + sips crop)

Heading hierarchy was fixed at the same time: section labels were `<span>`
elements, are now `<h2>` (semantic + accessible + crawler-friendly).

The cuvântul "remote" was deliberately added to the *Engagement* section
(prior absence was a major SEO miss for a freelance engineer).

---

## Analytics

Discussed: Google Analytics, Plausible, Umami, Counter.dev, Cloudflare Web
Analytics. **Decided**: Cloudflare Web Analytics, edge-side automatic setup,
**no JS injected in the page**.

Reasons:
1. Site is already on Cloudflare DNS + Pages, so analytics is one click in
   the dashboard.
2. Free, no limits.
3. Edge-side means zero performance impact and works against ad blockers.
4. Preserves the "no tracking, no cookies, no newsletter" footer literally
   (no third-party JS in the page).
5. Provides Core Web Vitals + bot/human split as a bonus.

**Rule**: never inject a third-party analytics script in the page. If more
detailed event tracking is ever needed, evaluate Umami self-hosted on
Hetzner before adding any beacon JS.

---

## Promoted RTF role to Tech Lead — major positioning shift

Originally the RTF entry described Victor as *"Senior backend & cloud
engineer"*. Then he clarified: he's **also Tech Lead at RTF, and he built
the entire engineering team there from scratch**.

This is a significant positioning shift. Victor now has **two parallel
Tech Lead positions for two different US SaaS companies** (Realtime
Feedback since 2022, FieldPulse Integrations since 2025). This is rare
even for full-time staff engineers, and almost unheard of for contractors.

**Three places updated**:

1. Hero status panel: `current_role: Tech Lead · RTF + FieldPulse` (was
   only "Tech Lead · FieldPulse Integrations")
2. Currently · in parallel section (RTF entry): body now leads with
   *"**Tech Lead** at Realtime Feedback. (...) I built the conversational
   AI side end-to-end (...) and the entire engineering team that ships
   it."*
3. Track record (RTF entry): h4 changed from *"Realtime Feedback"* to
   *"Realtime Feedback — Tech Lead"*. The second outcome line was
   strengthened from *"built and grew"* to *"built the entire engineering
   team from scratch"*.

**Rule for the future**: when updating the page, both Tech Lead roles
must remain visible. They reinforce each other — together they prove
that Victor's technical leadership isn't a one-off, it's how he operates.
Don't pick one to feature.

---

## Public / private folder split (privacy boundary)

Originally everything lived flat in the project root: `index.html`,
`style.css`, the assets, AND the `.md` files for Claude context
(`CLAUDE.md`, `CONTENT.md`, `DECISIONS.md`, `README.md`). This worked for
local development, but on a flat static deploy **all of those `.md`
files would have been publicly accessible** at `niculae.net/CLAUDE.md`,
`niculae.net/CONTENT.md`, etc.

That's a real leak. CONTENT.md contains internal positioning notes,
NDA-aware framings, "do not use these words" rules, and Victor's voice
guidelines. Public exposure would (a) embarrass him in front of the
exact leads he wants to convert and (b) hand his positioning playbook to
competitors.

**Fix**: split into `public/` (the deployed root) and the project root
(local-only). The Cloudflare Workers `wrangler.toml` points at
`./public` and **only** `./public` gets uploaded.

```
niculae-landing/
├── public/              ← deployed
│   └── (HTML, CSS, images, robots, sitemap, humans.txt)
└── (everything else stays local — *.md, og.svg, wrangler.toml)
```

Rules added to `CLAUDE.md` (§ *File map and the public / private
boundary*):

1. Never put a `.md` file in `public/`
2. Never put a build source (like `og.svg`) in `public/`
3. Never edit `wrangler.toml`'s `[assets] directory` away from `./public`
4. When unsure, default to private — easier to promote later than to
   un-index after Google crawls

Also added: `wrangler.toml` at project root with the new Cloudflare
Workers Static Assets config (no Worker script needed — Cloudflare serves
the directory directly since the static-assets-binding launch in late
2024).

The regeneration commands in `README.md` were updated so paths reflect
the split: `og.svg` lives at the root and writes to `public/og.png`;
favicons read `public/favicon.svg` and write back to `public/`.

---

## All year-based durations made dynamic (no annual maintenance)

What started as "make the copyright year dynamic" expanded to "make every
date that ages dynamic". Found and converted **five places** where
hardcoded year-based durations would have required annual updates:

| Location | Was | Now |
|---|---|---|
| Hero tagline subtitle | "fifteen years deep" | `#js-career-word` (2009 anchor) |
| Status panel `php_since` | "2009 · 15+ yrs" | `#js-php-yrs` (2009 anchor) |
| Status panel `laravel_since` | "2017 · 9 yrs" | `#js-laravel-yrs` (2017 anchor) |
| Apoteca outcome line | "nine years of single-handed ownership" | `#js-apoteca-word` (2016 anchor) |
| Adevărul Track record | "nine years ago" | `#js-laravel-word` (2017 anchor) |
| Footer copyright | "© 2026" | `#js-year` (current year) |

All updated in a single JS block at the bottom of the body. Three anchor
constants at the top of the block — `CAREER_START`, `LARAVEL_START`,
`APOTECA_START` — drive everything else. Change one constant and all
related references update automatically.

### Anchor alignment fix

Discovered during this pass that the page had been using **two different
anchors for "career years"**:

- `php_since 2009` in the status panel implied 17 years today
- `"fifteen years deep"` in the tagline implied 2011 anchor (15 years today)
- `"nine years"` in the Apoteca outcome was actually wrong — already
  10 years from 2016

**Resolution**: standardised on **2009 as the canonical career anchor**
(the documented PHP start year, also the year of his M.Sc. enrollment).
This means today's tagline reads *"seventeen years deep"* instead of
*"fifteen"*. If Victor prefers a different framing later, the only place
to change is `CAREER_START` in the JS — the HTML fallback span will need
a one-time matching edit too.

### og.png

Removed the *"15+ YRS"* text from `og.svg` (top-right area). The image is
a static PNG and would have needed yearly regeneration just to keep that
number accurate. Now the top-right just says *"EST. 2009"*, which never
ages. og.png regenerated.

### Rule for the future

**Never hardcode a year-based duration on the page.** If you need to write
*"X years of Y"*, wrap it in a `<span id="js-...">` and update the JS
block. The constants are at the top of the script for a reason.

---

## Dynamic copyright year

The footer copyright year was hardcoded as `2026`. Now wrapped in
`<span id="js-year">` and updated by the inline JS at the bottom of the
body, alongside the live local time and email obfuscation logic. (Now
folded into the broader dynamic-dates block — see above.)

---

## Added: the bench / trusted collaborators framing

Victor has, in reality:

- **Built and grew the engineering team at RTF** since 2022 — recruited
  backend, frontend, DevOps, and fullstack engineers alongside his
  technical work. Major credential.
- **A small curated network of engineers and designers** he's worked with
  on production code for years. Brings them in when a project needs
  skills outside his core (most commonly UI/UX).

This was missing from the page entirely until now. Adding it does three
things at once:

1. **Upgrades positioning** from "senior individual contractor" to
   "fractional CTO with curated bench". Different category, different
   client type, different rate ceiling.
2. **Solves the "I'm not a designer" hanging problem.** Previously the
   page admitted he wasn't a designer and left the client thinking
   *"so I need to find one myself?"*. Now the limitation flips into
   evidence of maturity: *"knows his limits, has the right people for
   them."*
3. **Confirms scale.** Someone who has built a team for a US SaaS while
   delivering technical work in parallel is operating at a different
   level than a solo freelance Laravel dev.

**Three concrete edits made**:

1. Added a second outcome line under RTF in Track record:
   *"→ built and grew the engineering team alongside the technical work
   — backend, frontend, DevOps, fullstack."*
2. Added a new bullet to the Engagement section between `scope` and
   `rate`, tagged `the team`:
   *"I bring people with me when the work needs them. Over the years
   I've built a small circle of engineers and designers I trust
   completely... I stay the technical lead and primary contact, but
   when something needs hands or skills outside my core, you get the
   right person on it instead of me pretending I can do everything."*
3. Updated the *"What I don't do"* designer line from *"you'll need
   someone else as well"* to *"When the product really needs UX, I
   bring in someone I've worked with for years"*. Same honesty, no
   client left dangling.

**Hard rules** (also documented in CLAUDE.md § *Victor is not an agency*):

- Never call him an agency, never write "team of N", "we", or "our team"
- Never use the word "subcontract"
- Don't quantify the bench size
- Frame as *"I bring people with me"*, not *"I have a team"*
- Victor stays primary contact and technical lead on every engagement

---

## Engagement model — never quantify clients, address focus head-on

The first version of the *model* line in *How we'd work together* said:
*"I take on one or two clients at a time so I can stay deep in the work,
ideally for three months or more."*

**Two problems**:

1. **The status panel already shows three current clients** (RTF · FieldPulse
   · ACS). A reader who scrolls back up notices the contradiction. You can't
   claim "1-2 clients" when your own page lists three.
2. **"One or two clients" raises the focus question** instead of resolving
   it. A serious lead reads it and thinks: *"so I'm getting half your time
   at most?"* — exactly the wrong signal for a Tech Lead position.
3. **"Three months or more" is too short.** Victor's actual engagements are
   measured in years (RTF since 2022, Apoteca since 2016). Saying "three
   months" undersells the reality and makes him sound like a project
   contractor instead of an embedded long-term partner.

**Fix**: rewrote without quantifying clients at all. Instead, lean into the
multi-client reality and convert it into a strength via the "written
commitment of weekly time and focus" line. This signals the *real* answer
to "will you be focused on me?" — not "yes I'm exclusive" (which would be a
lie), but *"I won't sign you up unless I have the room, and the room I
commit is in writing."*

The new copy:

> **Long-term engagements, measured in years.** I work best embedded into
> a product and a team for the long haul — the deeper I go into a codebase,
> the more useful I become. Every client gets a clear, written commitment
> of weekly time and focus, and I don't take on work that overlaps with
> what I've already promised.

**Rule for the future**: never quantify the number of clients on the page.
Address the focus question through commitment language ("written
commitment", "room", "won't sign you up unless"), not through scarcity
language ("only 1-2 at a time"). And always position engagements as
"years", not "months".

---

## AI mentions — load-bearing positioning, not enthusiasm

The first version of *Lately on my mind / The new shape of writing code*
read as enthusiastic-about-AI: *"I use Claude Code daily across three
repositories and I'm still finding the line."* Friendly, contemplative,
fine in isolation.

**Problem**: in the current 2026 market, that exact tone is the one
"vibe coders" use. Serious leads scanning for senior signals see "I use
AI daily" and assume the person can't code without it. The mention
became a liability instead of a credibility signal.

**Fix**: rewrote the whole article around the inverse frame. Instead of
*"I use AI"*, the new version is *"I use AI, but the load-bearing
decisions still need someone who knows what gets you in trouble at 3am.
AI makes me faster at being that someone. It doesn't make me one."*

The same four AI tools are still mentioned (Claude, Codex, Gemini,
Cursor — the multi-vendor mention itself is a senior signal: someone who
evaluates tools instead of being married to one). But the framing now
positions Victor as the discriminator and AI as the accelerant, not the
other way around.

The title also changed: *"The new shape of writing code"* → *"Where AI
helps. Where it stops."* — more pointed, sets up the body better.

**Rule for the future**: any time AI is mentioned on this page, lead with
what AI doesn't do. Never sound defensive. End with a sentence that flips
ownership back to Victor. See `CLAUDE.md` § *How to write about AI on
this page* for the full rule set.

---

## Things deferred (not done yet)

- **No `/notes` or `/writing` blog section.** Considered as a future
  expansion but not in scope yet. If added, must use the same vanilla
  HTML/CSS approach with one file per post — no SSG, no markdown
  processor, no build step. Match the existing tone exactly.
- **No favicon.ico file.** Modern browsers handle SVG favicons fine,
  16/32 PNG fallbacks cover the rest. If a legacy IE/Edge fallback is
  ever needed, generate it from `favicon.svg`.
- **No PWA manifest.** Not needed for a one-page personal site.
- **No RSS feed.** Not needed until a /notes section exists.
