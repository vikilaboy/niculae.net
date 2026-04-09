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
