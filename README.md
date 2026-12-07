# INERGIX Storefront — WordPress Theme

A custom WordPress theme built as an Astra child theme for **INERGIX**, a Moroccan
IT and office-equipment retailer. The theme replaces a page-builder-heavy commercial
template with hand-coded templates, a reusable homepage section system and a
consistent design language — same content, lighter markup, full control over layout,
typography and motion.

Live site: **https://new.inergix.ma/**

![INERGIX homepage on desktop](docs/screenshots/homepage-desktop.jpg)

---

## What I built

- **Custom Astra child theme** — no parent-theme file edits, all customisation through
  hooks, filters and child templates, so Astra can be updated safely.
- **Modular homepage** built from ten reusable `template-parts/home/*` sections:
  hero slider, brand wall, interactive-display showcase, promo banners, video block,
  comparison table, countdown, category carousel, article grid and SEO block.
- **Hand-coded inner page templates** — FAQ, interactive-display landing and use-case
  pages, category index and account page, plus a dedicated `404.php`.
- **Brand system** — a data-driven wall of partner logos (20+ brands) with per-brand
  artwork, links and accessible labels, all lazy-loaded with explicit dimensions.
- **Responsive UI** built mobile-first and verified from 1496 px down to 320 px with
  zero horizontal overflow.
- **Motion with a fallback** — scroll reveals, carousels, counters and hover states are
  all disabled under `prefers-reduced-motion: reduce` (18 guarded rules across the
  stylesheets and scripts); decorative animation is `aria-hidden`.
- **Design system in CSS** — one token layer of custom properties (colour, spacing,
  radius, shadow, typography) consumed by every section stylesheet, so the palette and
  rhythm change in one place.
- **Performance work** — conditional per-template asset loading (`filemtime()` cache
  busting), local fonts, local images with `width`/`height`, lazy loading below the
  fold, and no jQuery dependency in theme scripts.

---

## Screenshots

### Desktop — 1496 px

| Homepage | Interactive-display showcase |
| --- | --- |
| ![Homepage, desktop](docs/screenshots/homepage-desktop.jpg) | ![Interactive-display section, desktop](docs/screenshots/multiscreen-desktop.jpg) |
| **About page** | **Contact page** |
| ![About page, desktop](docs/screenshots/about-desktop.jpg) | ![Contact page, desktop](docs/screenshots/contact-desktop.jpg) |

### Mobile — 390 px

| Homepage | Interactive-display showcase |
| --- | --- |
| ![Homepage, mobile](docs/screenshots/homepage-mobile.jpg) | ![Interactive-display section, mobile](docs/screenshots/multiscreen-mobile.jpg) |
| **About page** | **Contact page** |
| ![About page, mobile](docs/screenshots/about-mobile.jpg) | ![Contact page, mobile](docs/screenshots/contact-mobile.jpg) |

---

## Tech stack

| Layer | Choice |
| --- | --- |
| CMS | WordPress 6.0+ |
| Language | PHP 7.4+ (theme declares `Requires PHP: 7.4`) |
| Parent theme | Astra (`Template: astra`, child theme only) |
| Markup | Semantic HTML5, WordPress template hierarchy |
| Styling | Hand-written CSS, custom properties, `clamp()` fluid type, no preprocessor |
| Scripting | Vanilla JavaScript (ES5-safe, no build step) |
| Libraries | [Swiper](https://swiperjs.com/) 8.4.7, vendored locally (no CDN) |
| Icons / fonts | Local WOFF2 icon font + inline SVG |
| Tooling | None required — edit, zip, upload |

---

## Project structure

```text
inergix-storefront/
├── front-page.php            # homepage composition
├── header.php / footer.php    # global shell, sticky header, mega menu
├── 404.php
├── page-*.php                # FAQ, interactive display, use cases, categories, account
├── functions.php             # hooks, asset loading, template routing
├── style.css                 # child-theme header + base styles
├── inc/                      # 9 modules (helpers, brand data, page logic, SEO)
├── template-parts/
│   └── home/                 # 10 homepage sections
├── assets/
│   ├── css/                  # 14 stylesheets, one per surface
│   ├── js/                   # 5 scripts + vendored Swiper
│   ├── fonts/                # local icon font
│   └── img/                  # 104 local images (hero, brands, sections)
├── docs/screenshots/         # portfolio captures (desktop + mobile)
├── .gitignore
├── LICENSE
└── README.md
```

---

## Requirements

- WordPress **6.0** or newer
- PHP **7.4** or newer
- [Astra](https://wordpress.org/themes/astra/) parent theme installed and active
  (the child theme only overrides what it needs)

## Installation

1. Install and activate the **Astra** parent theme.
2. Copy the theme folder into `wp-content/themes/inergix-storefront/`
   (or upload a ZIP of it via **Appearance → Themes → Add New → Upload Theme**).
3. Activate **INERGIX Storefront**.
4. Create the pages used by the templates (`page-faq.php`, `page-inerboard.php`,
   `page-inerboard-use.php`, `page-toutes-les-categories.php`, `page-mon-compte.php`)
   and assign the matching page template, or keep the same page slugs.
5. Set your menus and widgets — the header, footer and brand wall read from
   WordPress menus and the theme's `inc/` data modules.

No build step, no package manager, no environment file.

---

## Notes

- This is a **client project published as a portfolio sample**.
- The repository contains **theme code only**. It does **not** include WordPress core,
  third-party plugins, the media library, database exports, customer data,
  `wp-config.php`, `.env` files or any credentials.
- Prices, product data and content visible in the screenshots belong to the live site
  and are shown for context only.
- Brand names, logos and product photography shown in the screenshots remain the
  property of their respective owners.

## Author

**Achraf Zitouni** — GitHub [@zitounik](https://github.com/zitounik)

## License

Portfolio use, all rights reserved — see [LICENSE](LICENSE).
