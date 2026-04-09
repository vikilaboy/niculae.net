# CONTENT.md

> Biographical and positioning source of truth for Victor Niculae.
> Use this so future Claude sessions don't have to re-fetch LinkedIn or
> re-grep his repos to recover context.

## Identity

- **Name**: Victor Niculae
- **Email**: `victor` `@` `niculae` `.` `net` (always render assembled,
  never as literal string in HTML)
- **Location**: Bucharest, Romania (44.43°N, 26.10°E)
- **Languages**: English (fluent), Romanian (native)
- **Education**: M.Sc. Computer Science, Universitatea Româno-Americană
  din București (2009 — 2011); Engineer's Degree, same university (2006 — 2009)
- **GitHub**: `https://github.com/vikilaboy`
- **LinkedIn**: `https://www.linkedin.com/in/victorniculae/` (kept up to
  date but rarely checked)

## Current title (top-of-stack)

**Senior Backend & Cloud Engineer · Tech Lead**

Victor currently holds **two Tech Lead positions in parallel**:

1. **Tech Lead at Realtime Feedback** (since 2022) — built the entire
   engineering team from scratch + the conversational AI side of the
   product end-to-end.
2. **Tech Lead, Integrations** at FieldPulse (since 2025) — leading the
   third-party integrations effort on a US field service management
   software.

The "Tech Lead" part is **load-bearing** in the positioning — it's what
distinguishes him from a generic freelance Laravel dev. Two Tech Lead
positions held in parallel for different US SaaS companies is the
strongest senior signal on the page. Always preserve it.

## Current engagements (3 active in parallel + 1 long-running)

### 1. RTF — Realtime Feedback (since 2022) — **Tech Lead**

- **Role: Tech Lead.** Victor is Tech Lead at Realtime Feedback. This is
  one of his TWO Tech Lead positions (the other is FieldPulse Integrations).
- **Brand name is "Realtime Feedback"** (one word, no hyphen) — not "Real Time"
- US customer feedback platform
- Stack: **Laravel + Next.js + HeroUI + AWS + Cloudflare + OpenAI + WebSockets**
- His work: built the conversational AI side of the product end-to-end
  (auto-replies, escalation policies, escalation notifications,
  OpenAI integrations, real-time messaging)
- **Built the entire engineering team from scratch** at RTF alongside the
  technical work — recruited and brought in backend, frontend, DevOps,
  and fullstack engineers. The whole engineering org at RTF was assembled
  by him. This is a **major credential** and the proof point for the
  "I bring people with me" framing in the engagement section. Use it
  when team-building or organizational signals are needed.
- Internal tickets are tracked in YouTrack with `RTF-XXXX` codes
- Has authored ~3000 commits on the main branch

### 2. FieldPulse — Tech Lead, Integrations (since 2025)

- **Position as "Field Service Management Software"** — that's the standard
  industry category term (same way ServiceTitan, Housecall Pro, Jobber
  market themselves). Use "field service management software" not "SaaS"
  in the page copy.
- US-based, for HVAC, plumbing, electrical, home services
- VC + private equity backed
- Competitors (publicly known, safe to mention): **ServiceTitan,
  Housecall Pro, Jobber**
- Stack: **Laravel, PHP, AWS**
- Role: **Tech Lead** on the integrations team (third-party integrations to
  the services FieldPulse customers rely on)
- **NDA-sensitive**: do not put internal numbers (revenue, fundraising,
  headcount) on the page. The competitor name-drop is the safe ceiling.

### 3. ACS — UK fintech SaaS, built from zero (since 2025)

- **Positioning**: API-first SaaS fintech platform for UK tax compliance.
  HMRC Making Tax Digital (MTD) is the regulatory anchor, but the framing
  on the page is "fintech" not "tax compliance" — broader, more credible.
- Built from zero, ~1 year ago, end-to-end (backend, frontend, infra)
- Stack (page-facing version — the broad strokes):
  - Backend: **Laravel 13 + Postgres**
  - Frontend: **Next.js 16 + HeroUI v3**
  - Infra: **AWS + Cloudflare**
- Stack (internal — do NOT put on page, too detail-heavy):
  - Pest tests, OpenAPI/Postman, spatie/laravel-data DTOs
  - React 19 + TypeScript 6 + Tailwind 4 + Cloudflare Workers via OpenNext
  - Two AWS Lambdas: cron trigger (HMAC-signed) + RDS Postgres user sync
- Implements: HMRC OAuth, VAT validation, Companies House lookup,
  taxpayer entity management, Excel import for VAT returns,
  multi-tenant workspaces with billing profiles & module plans

**Page copy rule for ACS**: emphasize "API-first", "build from zero", and
"the whole thing" (end-to-end ownership). Do not list Lambda details, sync
mechanisms, or other implementation internals — they read as "from the
inside" and dilute the positioning. The broad stack (Laravel 13 / Next 16 /
HeroUI / AWS / Cloudflare) is enough for any technical reader to understand
the scope.

### 4. Apoteca — long-running, sole owner (since 2016)

- **The strongest credibility signal on the page.** Treat with care.
- A SaaS e-commerce platform built from zero in 2016, **together with the
  client** (a Romanian pharmacy chain), as a multi-tenant commerce platform
- Victor designed it, built it, set up the **Hetzner servers** himself,
  and has run the whole thing alone ever since
- Stack: **Phalcon (PHP), MySQL, AWS SES**
- Has been through:
  - 3 payment integrations (incl. BTPay)
  - 2 courier integrations (Sameday, FanCourier)
  - GDPR compliance changes
  - E-prescription regulations
  - The COVID-19 pandemic
- ~1400 commits, sole author, **still in production today**
- This proves the tagline literally: *"the parts that have to work — and
  keep working — long after the tutorial ends"*

## Career timeline (Track record)

| Years | Company | Role | Notes |
|---|---|---|---|
| **2025 — now** | **FieldPulse** | Tech Lead, Integrations | current · US |
| **2022 — now** | **Realtime Feedback** | Senior Backend & Cloud Engineer | current · US |
| 2019 — 2022 | Oscar Car Rental | Backend lead | Laravel 9 / PHP 8.1, SaaS marketplace |
| 2016 — 2018 | Adevărul Holding | Decoupled CMS engineer | **Where he started Laravel professionally — 9 years ago** |
| 2012 — 2014 | eMAG.ro | Marketplace platform engineer | Largest e-commerce in CEE |
| 2009 — 2012 | Various | PHP / web infrastructure roles | Foundation years |

Plus the long-running Apoteca (2016 → present), in parallel with everything.

## Stack — what he uses today

**Languages & frameworks**:
- PHP 7→8.4 (since 2009 — 15+ years)
- Laravel (since 2017 — 9 years; mostly Laravel 9-12 now)
- Phalcon (legacy, used in Apoteca)
- TypeScript, React 19, Next.js 16
- HeroUI v3 (React component library, formerly NextUI)
- Node.js (for Lambdas)

**Cloud & infra**:
- AWS (Lambda, RDS, SES, Elastic Beanstalk, SDK, Secrets Manager)
- Cloudflare Workers (via OpenNext)
- Docker
- Hetzner (for Apoteca)

**Databases**:
- MySQL, Postgres, Redis (predis)

**Real-time / messaging**:
- WebSockets, broadcast events

**AI / LLM**:
- OpenAI APIs (used heavily in RTF)

**Testing**:
- Pest, PHPUnit, Playwright

**Tooling that signals "modern PHP dev"**:
- `spatie/laravel-data` (DTOs)
- `spatie/laravel-permission`
- Laravel Boost, Pail, Pint
- OpenAPI / Postman docs

**AI-assisted dev**:
- Uses **Claude, Codex, Gemini and Cursor** daily across 3 repositories
- Has `AGENTS.md` / `CLAUDE.md` / `GEMINI.md` / `MCP` configurations in his repos

## How he describes his own work (Victor's voice)

Quotes from the page that capture his actual voice — match this exactly when
adding new copy:

- *"I help product teams ship the parts that have to work — and keep
  working — long after the tutorial ends."*
- *"The worst mistakes I've made were when I jumped straight to **how**."*
- *"I've worked for years with founders, accountants, pharmacists,
  marketers, and people whose job is UK VAT. None of them speak my language
  and none of them have to."*
- *"I've written ugly code that made money and elegant code nobody used.
  But I'm stubborn about three things: the data model, the boundaries
  between components, and what happens when something breaks."*
- *"I don't ship anything I wouldn't want to maintain a year from now."*
- *"For now never ends."* (about quality compromises)
- *"If the date is real — a launch, an event, a contract — I take it
  seriously. Otherwise I'll answer with a question."*

## Engagement model (rate / how he works)

- **Long-term engagements, measured in years** — not 3-month projects, not
  gigs. RTF since 2022, Apoteca since 2016. The pattern is multi-year
  partnerships, not project sprints.
- **Each client gets a written commitment of weekly time and focus.** Victor
  doesn't take on work that overlaps with existing commitments. This is the
  honest answer to the "are you focused on me?" question — he is, because
  he won't sign you up unless he has the room.
- **Remote, async-first.** Works from Bucharest with clients across US, UK, EU.
- **Has a curated network of trusted collaborators** — engineers and
  designers he's worked with on real production code over the years
  (backend, frontend, DevOps, UI/UX). When a project needs hands or
  skills outside Victor's core (especially UI/UX), he brings them in.
  **Important framing**: Victor stays the technical lead and primary
  contact. He is not an agency. He doesn't subcontract. The collaborators
  are people he trusts personally and brings in by name, not a pool of
  freelancers he resells. Frame it as *"I bring people with me"*, never
  as *"I have a team"* (which sounds agency-y).
- **Weekly written sync, one short call when something needs a real
  conversation.** Doesn't sit in standups for the sake of standups.
- **Day rate, billed monthly.**
- **Currencies accepted: EUR, USD, or GBP** — whichever is easier on the
  client's side.
- **Senior European range.** **Never put a specific number on the page.**
  He sends a clear number after a 30-minute fit call.

## Things he is **not**

- Not a designer himself (can ship a UI that works and doesn't insult you).
  When the product really needs UX, he brings in a designer he's worked
  with for years.
- Not a "drain my Jira queue" contractor
- Not someone who joins projects where quality is "the second priority for now"
- Not someone who works to invented deadlines
- **Not an agency.** He has trusted collaborators but he is the technical
  lead and primary contact on every engagement. Do not pitch him as a
  team-of-N or as agency leadership.

## Anchor years (drive all dynamic durations)

The page computes all "X years of Y" durations from these three constants
at the top of the inline JS block in `index.html`:

```js
const CAREER_START  = 2009;  // PHP / writing software professionally
const LARAVEL_START = 2017;  // first Laravel job (Adevărul Holding)
const APOTECA_START = 2016;  // first Apoteca commit, sole-author since
```

If any of these need to be re-stated, change the constant in the JS — the
HTML fallback values may need a one-time matching edit too. Never
hardcode a year-based duration on the page; always wrap it in a span and
let the JS compute it.

## Things removed from the page deliberately

- ❌ Availability badge (was "Open for new work · Q3—Q4 2026" with a
  pulsing green dot — removed because it diluted the Tech Lead positioning)
- ❌ Specific day rate
- ❌ Internal client metrics (revenue, ARR, fundraising)
- ❌ Cookie banners, analytics scripts, newsletter forms
- ❌ Editorial / literary serif fonts (too "blog-y")

## Things he is currently thinking about (the *Lately* section)

These rotate. Current entries:

1. **The new shape of writing code** — how AI changes his daily workflow,
   what he delegates, what he keeps, where Claude Code slows him down.
2. **Edges, not servers** — Cloudflare Workers vs classic monoliths, after
   his Next 16 + ACS deployment.
3. **Translation as craft** — turning non-technical requirements into
   data models that don't betray you in 6 months.

When updating these, keep the structure: short title, 2-3 sentence
explanation. Always grounded in something real he's actually doing.
