# niculae.net

Personal landing page of Victor Niculae — Senior Backend & Cloud Engineer.

A single hand-written HTML page. No build step, no framework, no dependencies.

```
niculae-landing/
├── index.html              ← THE site
├── style.css               ← all styles
├── favicon.svg             ← modern browsers
├── favicon-16.png          ← legacy fallback
├── favicon-32.png          ← legacy fallback
├── apple-touch-icon.png    ← iOS home screen, 180×180
├── og.png                  ← OG / Twitter / LinkedIn preview, 1200×630
├── og.svg                  ← editable source for og.png
├── robots.txt              ← allow search, block AI training crawlers
├── sitemap.xml
├── humans.txt              ← linked from footer
├── README.md               ← you are here
├── CLAUDE.md               ← context for future Claude / AI sessions
├── CONTENT.md              ← biographical source of truth
└── DECISIONS.md            ← design decisions log with rationale
```

**Total weight**: ~140 KB (including fonts, images, all assets).

---

## Local preview

Open the file directly in a browser:

```bash
open index.html
```

Or serve it through any static server, e.g.:

```bash
python3 -m http.server 8000
# then visit http://localhost:8000
```

No build, no install, no `node_modules`. Just open the file.

---

## Deploy

The site is deployed on **Cloudflare Pages**. Any static host works — drop
the folder into Netlify, Vercel, GitHub Pages, S3+CloudFront, or nginx and
it will work identically.

To deploy on Cloudflare Pages:

1. Push this folder to a Git repository.
2. In the Cloudflare dashboard: **Workers & Pages → Create → Pages → Connect to Git**.
3. Pick the repo, branch `main`.
4. **Framework preset**: None.
5. **Build command**: leave empty.
6. **Build output directory**: `/` (or empty).
7. Save and deploy.

DNS is managed in the same Cloudflare account, so the custom domain
(`niculae.net`) is one click after deployment.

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

## Regenerating `og.png` (1200×630 social preview)

The OG image is generated from `og.svg` using headless Chrome + `sips`.
There's a workaround needed because Chrome headless on macOS clips ~90px
from the bottom of the viewport in `--screenshot` mode.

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

sips --cropOffset 0 0 -c 630 1200 /tmp/og-big.png --out og.png

rm /tmp/og-render.html /tmp/og-big.png
```

---

## Regenerating favicons

Same approach. Source: `favicon.svg`.

```bash
cat > /tmp/icon-render.html <<'EOF'
<!doctype html>
<html><head><meta charset="utf-8"><style>
*{margin:0;padding:0;border:0;box-sizing:border-box}
html,body{width:512px;height:512px;background:#0a0a0a;overflow:hidden}
svg{display:block;width:512px;height:512px}
</style></head><body>
EOF
cat favicon.svg >> /tmp/icon-render.html
echo '</body></html>' >> /tmp/icon-render.html

"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" \
  --headless --disable-gpu --no-sandbox --hide-scrollbars \
  --window-size=512,700 --force-device-scale-factor=1 \
  --default-background-color=00000000 \
  --screenshot=/tmp/icon-big.png \
  "file:///tmp/icon-render.html"

sips --cropOffset 0 0 -c 512 512 /tmp/icon-big.png --out /tmp/icon-512.png

sips -z 180 180 /tmp/icon-512.png --out apple-touch-icon.png
sips -z 32  32  /tmp/icon-512.png --out favicon-32.png
sips -z 16  16  /tmp/icon-512.png --out favicon-16.png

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
   `sitemap.xml`.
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
