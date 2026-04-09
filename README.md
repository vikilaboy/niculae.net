# niculae.net

Personal landing page of Victor Niculae — Senior Backend & Cloud Engineer.

A single hand-written HTML page. No build step, no framework, no dependencies.

## Folder structure

```
niculae-landing/
│
├── public/                    ← THIS folder is what gets deployed
│   ├── index.html             ← THE site
│   ├── style.css              ← all styles
│   ├── favicon.svg            ← modern browsers
│   ├── favicon-16.png         ← legacy fallback
│   ├── favicon-32.png         ← legacy fallback
│   ├── apple-touch-icon.png   ← iOS home screen, 180×180
│   ├── og.png                 ← OG / Twitter / LinkedIn preview, 1200×630
│   ├── robots.txt             ← allow search, block AI training crawlers
│   ├── sitemap.xml
│   └── humans.txt             ← linked from footer
│
├── og.svg                     ← editable source for og.png (NOT served)
├── wrangler.toml              ← Cloudflare Workers config
│
├── README.md                  ← you are here (NOT served)
├── CLAUDE.md                  ← context for future Claude / AI sessions (NOT served)
├── CONTENT.md                 ← biographical source of truth (NOT served)
└── DECISIONS.md               ← design decisions log (NOT served)
```

**Total served weight**: ~140 KB (including fonts, images, all assets).

**Privacy boundary**: Anything outside `public/` is **never** uploaded or
served. The `wrangler.toml` `[assets] directory = "./public"` line is the
only thing pointing Cloudflare at the static folder. All `.md` files and
`og.svg` (the build source) stay local.

---

## Local preview

```bash
# easiest: open the file directly
open public/index.html

# or run a local static server
python3 -m http.server 8000 --directory public
# then visit http://localhost:8000

# or use wrangler for an environment that matches production
npx wrangler dev
```

---

## Deploy (Cloudflare Workers Static Assets)

The site lives on **Cloudflare Workers** with the new Static Assets binding
(no Worker script needed — just static files).

First-time setup:

```bash
# install wrangler if you don't have it
npm install -g wrangler

# authenticate with your Cloudflare account
npx wrangler login
```

Deploy:

```bash
npx wrangler deploy
```

That's it. `wrangler.toml` already points at `./public`, so only the
contents of that folder leave your machine. Everything else (`*.md`,
`og.svg`, `wrangler.toml`) stays local.

### Custom domain

After the first deploy, attach `niculae.net` in the Cloudflare dashboard:

> **Workers & Pages → niculae-landing → Settings → Domains & Routes →
> Add → Custom Domain → `niculae.net`**

DNS is managed in the same Cloudflare account, so the domain attaches in
~30 seconds.

### Alternative: Cloudflare Pages

If you prefer Pages over Workers, the same `public/` folder works
unchanged. In the Pages setup wizard:

- **Framework preset**: None
- **Build command**: leave empty
- **Build output directory**: `public`

---

## Analytics

**Cloudflare Web Analytics**, edge-side, automatic setup. There is **no
analytics JavaScript in the page** by design.

To enable / view:

1. Cloudflare dashboard → **Analytics & Logs → Web Analytics**
2. Add site → `niculae.net`
3. Choose **Automatic Setup** (not the manual JS snippet)
4. Save

Cloudflare detects traffic at the edge and starts reporting within a few
hours. Zero changes to the site source.

---

## Regenerating `public/og.png` (1200×630 social preview)

The OG image is generated from `og.svg` (at the project root, NOT in
public) using headless Chrome + `sips`. There's a workaround needed
because Chrome headless on macOS clips ~90px from the bottom of the
viewport in `--screenshot` mode.

```bash
cat > /tmp/og-render.html <<'EOF'
<!doctype html>
<html><head><meta charset="utf-8"><style>
*{margin:0;padding:0;border:0;box-sizing:border-box}
html,body{width:1200px;height:630px;background:#0a0a0a;overflow:hidden}
svg{display:block;width:1200px;height:630px}
</style></head><body>
EOF
cat og.svg >> /tmp/og-render.html
echo '</body></html>' >> /tmp/og-render.html

"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" \
  --headless --disable-gpu --no-sandbox --hide-scrollbars \
  --window-size=1200,800 --force-device-scale-factor=1 \
  --default-background-color=00000000 \
  --screenshot=/tmp/og-big.png \
  "file:///tmp/og-render.html"

sips --cropOffset 0 0 -c 630 1200 /tmp/og-big.png --out public/og.png

rm /tmp/og-render.html /tmp/og-big.png
```

---

## Regenerating favicons

Source: `public/favicon.svg` (the SVG favicon is also a public asset, so
it lives in `public/` itself; the PNG variants are generated from it).

```bash
cat > /tmp/icon-render.html <<'EOF'
<!doctype html>
<html><head><meta charset="utf-8"><style>
*{margin:0;padding:0;border:0;box-sizing:border-box}
html,body{width:512px;height:512px;background:#0a0a0a;overflow:hidden}
svg{display:block;width:512px;height:512px}
</style></head><body>
EOF
cat public/favicon.svg >> /tmp/icon-render.html
echo '</body></html>' >> /tmp/icon-render.html

"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" \
  --headless --disable-gpu --no-sandbox --hide-scrollbars \
  --window-size=512,700 --force-device-scale-factor=1 \
  --default-background-color=00000000 \
  --screenshot=/tmp/icon-big.png \
  "file:///tmp/icon-render.html"

sips --cropOffset 0 0 -c 512 512 /tmp/icon-big.png --out /tmp/icon-512.png

sips -z 180 180 /tmp/icon-512.png --out public/apple-touch-icon.png
sips -z 32  32  /tmp/icon-512.png --out public/favicon-32.png
sips -z 16  16  /tmp/icon-512.png --out public/favicon-16.png

rm /tmp/icon-render.html /tmp/icon-big.png /tmp/icon-512.png
```

---

## Updating content

If you're a future Victor (or future Claude session):

1. **Read `CLAUDE.md` first.** It contains the operational rules and tone
   conventions.
2. **Read `CONTENT.md`** if you need biographical / positioning facts.
3. **Read `DECISIONS.md`** if you're about to revisit something that already
   feels settled. It explains why previous versions were rejected.
4. **When updating the page**, also bump the `<lastmod>` field in
   `public/sitemap.xml`.
5. **When updating projects, clients, or roles**, also update `CONTENT.md`
   so the source of truth stays in sync.

---

## Verification (post-deploy)

Run these once after first deploy. All free, all <2 minutes each.

| Check | URL |
|---|---|
| Rich Results (Google) | https://search.google.com/test/rich-results |
| LinkedIn Post Inspector | https://www.linkedin.com/post-inspector/ |
| Twitter Card validator | https://cards-dev.twitter.com/validator |
| OpenGraph debugger (FB / WhatsApp) | https://developers.facebook.com/tools/debug/ |
| PageSpeed Insights | https://pagespeed.web.dev/ |
| Schema.org validator | https://validator.schema.org/ |

After verifying, submit the sitemap to **Google Search Console** (and
optionally Bing Webmaster Tools).

---

## License & ownership

This is a personal site. The code is hand-written by Victor with assistance
from Claude. Do whatever you want with the patterns; the content is his.
