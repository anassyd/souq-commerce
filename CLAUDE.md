# Souq store — context for Claude

The user is Egyptian and writes in Egyptian Arabic: reply in Egyptian Arabic, keep code, comments and commit messages in English. They know PHP. They asked for short progress updates while you work.

## What this is
**Furniture & home decor** store (English storefront, Arabic admin) for **Saudi Arabia only (SAR)**, going on **cPanel shared hosting** (PHP only, no Node at runtime). It's a demo until the user adds real products.

- `backend/`: Laravel 13, PHP 8.5 (Herd), MySQL, Filament 5 admin, Livewire 4 (comes with Filament).
- `frontend/`: Blade views, Tailwind v4, Alpine.js, Vite. The user wanted two folders. It is **not** a separate app: Laravel renders the views server-side (good for SEO and cPanel). `backend/config/view.php` points at `../frontend/views`. Vite builds into `backend/public/build`, and `@vite(['css/app.css','js/app.js'])` uses paths relative to `frontend/`.
- `README.md` (Arabic): run locally, deploy to cPanel, turn on gateways.
- Old Next.js version of the store: `d:\study\souq`, kept for reference. Not decided yet whether to archive or delete it.
- Git: `main` on github.com/anassyd/souq-commerce. The first commit there is the old Next.js store (`souq-api/`), replaced in the second commit; it stays in history.

## Run locally
```
docker compose up -d                    # root: MySQL 8.4 on port 3307 (3306 is taken by something else on this PC)
cd frontend && npm run build            # or npm run dev while editing views/css
cd backend && php artisan serve --port=8010
```
Admin: http://127.0.0.1:8010/admin, `admin@souq.test` / `Admin12345`.
Reset data: `php artisan migrate:fresh --seed` creates the admin and runs `store:import-demo`.

## Decisions already made (don't re-ask)
- Laravel monolith instead of Shopify / WooCommerce / Next.js. The user chose Laravel.
- **2026-12-19 pivot:** furniture and home decor only, **Saudi Arabia only**. Egypt, EGP, governorates and the Egypt-only gateways (Paymob, Fawry, InstaPay, wallet transfer) were removed. `config/store.php` keeps the multi-country shape with only `SA` (rate 1); the country switcher hides itself when there is one country.
- Money is stored as integers in minor units (halalas). Product prices are in SAR. Orders keep the currency they were paid in.
- Categories, flat, in two groups the user chose: living room (كنب، كراسي مفردة وبوفات، طاولات قهوة وجانبية، وحدات تلفزيون وبوفيهات) and office & decor (مكاتب ومكتبات، إضاءة وثريات، ديكور ومرايات).
- Demo catalogue: 26 products in `backend/database/data/catalog.php` keyed by image slug (Arabic names/descriptions, SAR prices, stock, size). Images are Gemini shots the user generates (they can only do it in the free chat, one image at a time, until the daily limit; files arrive as `Gemini_Generated_Image_*.jpeg` and I rename them by looking at them) in `backend/database/data/images/`, cut out by `node cut.js <in> <out>` (scratchpad/bgremove, @imgly/background-removal-node + sharp) into `images/cut/{slug}.webp`. `store:import-demo` imports only products whose cut-out exists, hides empty categories and copies `hero-living-set` to `storage/app/public/hero/hero.webp`; rerun it when new images come. Poly Haven was dropped (styles too mixed). No fake demo reviews.
- **2026-12-19: the storefront is in English** (user request), LTR, Poppins only. Product names, categories, regions, payment labels and flash messages are English; prices show as `SAR 1,890`. The Filament admin stays Arabic: `App\Http\Middleware\UseArabicLocale` (persistent panel middleware) sets locale `ar`, and the order/payment status enums return English or Arabic labels by locale. APP_LOCALE=en.
- Product photos: Gemini images are for the demo only; real product photos must replace them before selling. Prompts in `docs/gemini-prompts.md`.
- Payments: `backend/config/payments.php` and `app/Payments/Gateways/*`: COD, bank transfer, Moyasar, Tabby, Tamara, Tap, PayTabs. A method shows only when its .env keys are set. Status is always verified server-side via the gateway API. Stock is reserved when the order is created. A failed or cancelled payment cancels the order and restocks, and the cart is kept.
- **Gateways have never been tested against real merchant accounts.** Only COD and the rejected-gateway path have been tested end to end.
- Shipping is still per region (35 SAR, free over 300 SAR, set for small goods): too low for furniture, the user should set real values in `config/store.php`.

## Design
- Rejected: "السوق كجرنال", "سوق شعبي معاصر". Superseded: the modern lime/ink theme (tokens in `frontend/css/app.css`, Alexandria + IBM Plex Sans Arabic self-hosted via `bunny()` in `frontend/vite.config.js` and `@fonts` in the layout).
- **2026-12-19:** the user rejected the luxury canvas mockup ("٤ — أثاث فخم وهادئ": mismatched collage). They then asked for a layout **exactly like** two references ("Square" / "METRIS" furniture sites): cream page, big forest blob behind the hero product, pendant lamp, bold heading, mustard button, starburst badges, line-icon category row joined by mustard dotted lines, a green "قطعة الأسبوع" block, tabbed product grid. This is now built into the store (layout, home, product-card, price, section-head; tokens in `frontend/css/app.css`: paper #fcfbf1, forest #33553f, green #47734a, mustard #e4b142, mustard-ink #8a6410 for small text on cream, ink #1f2a22; Poppins). Product, listing, cart, checkout and auth pages only got the tokens, not the new layout yet.
- Homepage sections (2026-12-19): hero, "Curated for every room" photo tiles per category (category image = first imported product), piece of the week, "Made from materials that last" (swatches cropped from the Gemini shots into `backend/public/images/materials/`), tabbed picks, promise band. Ideas taken from a LumaNest reference the user sent; not taken: design-services section (no such service), newsletter (no mail sending yet), room inspiration photos (waiting for Gemini lifestyle images).
- Always screenshot a design (desktop and 390px mobile) and look at it before showing it to the user. Mobile: serve a page that iframes the site at 390px from `backend/public` temporarily (file:// iframes render blank in headless Edge).
- The homepage has no countdown on purpose: the deal of the day is just the biggest discount, so a timer would be fake urgency.

## Gotchas on this machine
- Windows. PowerShell 5 `Set-Content -Encoding utf8` writes a BOM, which breaks PHP files. Write with `[IO.File]::WriteAllText(..., (New-Object Text.UTF8Encoding $false))` or use the Write tool.
- Laravel 13: the cache won't unserialize model objects. Cache arrays instead (see the `nav-categories` cache). The CSRF middleware is `preventRequestForgery()`. Console commands use `#[Signature]` and `#[Description]` attributes.
- Filament 5: closures are injected by parameter name (`fn ($query) => ...`, not `$q`). Record URLs use the model's route key: product slug, order number, category slug.
- curl from Git Bash mangles Arabic form values. Build the request body with `php -r 'echo http_build_query([...]);'`.
- `backend/CLAUDE.md` asks to install Laravel Boost. That install was blocked by the permission classifier, so skip it.
