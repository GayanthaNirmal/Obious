# BringChange — Installation & Editing Guide

A custom one-page Gutenberg landing theme. No page builders, no third-party
themes — everything is native WordPress blocks, fully editable in the editor.

**Requirements:** WordPress 6.5+ · PHP 7.4+ (AVIF images need WP 6.5+)

---

## 1. Installation

1. Zip the `bringchange` folder (or use the provided `bringchange.zip`).
2. In WP Admin go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose `bringchange.zip` → **Install Now** → **Activate**.

That's it. On activation the theme automatically:

- creates a **Home** page filled with the full landing-page pattern, and
- sets it as the static front page (**Settings → Reading** is configured for you).

Open your site — the complete landing page (video hero, stories, programs,
donate, footer) is already live. Open **Pages → Home → Edit** to customize it.

> If you ever delete the Home page: create a new page, open the block
> inserter (➕), go to **Patterns → BringChange → BringChange Landing Page**,
> insert it, then set the page as front page under **Settings → Reading**.

---

## 2. Editing content in Gutenberg

Everything on the page is a normal block. Click any text and type.

### Edit any heading
1. Open **Pages → Home** in the editor.
2. Click the heading (e.g. *BRING CHANGE HOME*) and edit the text directly.
3. The big uppercase style comes from the `bc-display` class
   (Block settings → Advanced → *Additional CSS class(es)*). Keep that class
   to keep the style; remove it for a normal heading.
4. **Update** to save.

### Replace the hero background video
1. Click the hero section — it is a core **Cover** block.
2. Select the Cover block (use the List View ☰ if it's hard to click — top bar).
3. In the block toolbar click **Replace** → **Open Media Library** →
   upload your new `.mp4` → select it.
4. Tip: keep videos under ~8 MB, 1080p max, no audio track needed
   (it always plays muted).
5. The blue tint is the Cover block's **Overlay** — change its color/opacity
   in Block settings → Styles → Overlay.

### Replace any image
Click the image → toolbar **Replace** → upload/choose → done. Card images are
auto-cropped to a 3:2 ratio by CSS, so any size works.

### Edit the programs list, footer links, buttons
All normal List / Paragraph / Buttons blocks — click and type. Button links:
select the button → 🔗 icon → paste URL.

---

## 3. The design system (CSS classes)

Add/remove these in **Advanced → Additional CSS class(es)** on any block:

| Class | Effect |
|---|---|
| `bc-display` | Huge uppercase Gotham Ultra headline (hero / donate style) |
| `bc-serif` | Chronicle Display serif headline (on a Group, styles its headings) |
| `bc-label` | Small bold uppercase meta label; add `bc-label--blue` for blue |
| `bc-panel bc-panel--navy` | Solid navy statement card (also `--blue`, `--yellow`) |
| `bc-card` | Story/program card (image zoom on hover + auto reveal animation) |
| `bc-arrow-link` | "Learn more →" style link; add `--light` on dark, `--dark` on yellow |
| `bc-btn-yellow` / `bc-btn-white` | Button colorways (on the Button block) |
| `bc-section` | Section spacing wrapper (on full-width Groups) |

### Animation classes
| Class | Effect |
|---|---|
| `bc-reveal` | Fades + rises in when scrolled into view (GSAP ScrollTrigger) |
| `bc-parallax` | On an Image block: the photo drifts slowly while scrolling |

Blocks with `bc-card` or `bc-panel` animate automatically — no extra class
needed. Users with *reduced motion* enabled in their OS get a static page
(accessibility built in), and the editor canvas never hides content.

---

## 4. Colors & fonts

- The brand palette (Foundation Blue, Navy, Midnight, Sunrise Yellow…) and
  the three font families (Gotham, Gotham Ultra, Chronicle Display) are
  registered in `theme.json`, so they appear in every block's color/typography
  pickers in the editor.
- To change the brand colors globally, edit the hex values in `theme.json`
  **and** the matching `--bc-*` custom properties at the top of `style.css`.

> **Font licensing note:** Gotham and Chronicle Display are commercial
> typefaces (Hoefler&Co). Make sure the client owns a valid webfont license
> before going live.

---

## 5. What's under the hood (for developers)

```
bringchange/
├── style.css              ← theme header + all front-end styles
├── theme.json             ← palette, type scale, @font-face (front + editor)
├── functions.php          ← enqueues, supports, auto front-page setup
├── header.php / footer.php / front-page.php / page.php / index.php
├── patterns/landing-page.php   ← the entire page as a block pattern
└── assets/
    ├── css/editor.css     ← editor-canvas fixes
    ├── js/main.js         ← Lenis + GSAP ScrollTrigger + cursor + parallax
    ├── vendor/            ← gsap, ScrollTrigger, lenis (local, no CDN)
    ├── fonts/  images/  video/
```

- **Smooth scrolling:** Lenis, disabled automatically for
  `prefers-reduced-motion` users.
- **Animations:** GSAP ScrollTrigger — hero intro timeline, video zoom-out
  scroll effect, scroll-arrow fade, card/label reveals, image parallax.
- **Custom cursor:** dot + follower ring, fine-pointer devices only
  (touch devices keep their normal behavior).
- **Performance:** all assets served locally; scripts load in the footer;
  `filemtime()` cache-busting; hero media never lazy-loaded
  (`bc-eager` class support); fonts use `font-display: swap`.
- **Production tip:** convert the `.otf` fonts to `.woff2`
  (e.g. with `fonttools`) and update the paths in `theme.json` — roughly
  60-70% smaller files.
