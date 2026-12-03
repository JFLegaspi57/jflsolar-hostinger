# Decisions — Hostinger edition

The original prototype's decisions (repository `jflsolar`, DECISIONS.md D1–D14)
still apply to design, content accuracy and behaviour unless replaced below.

## H1 — Rebuild in PHP for Hostinger web hosting (2026-10-17)

JFL Solar bought Hostinger web hosting, which cannot run Node.js apps. The site is
rebuilt in **Laravel 13 / PHP 8.3 / MySQL**, reproducing the Next.js prototype's
pages, design (same Tailwind tokens, compiled locally) and admin. The Vercel +
Supabase prototype stays live and editable until the switch.

## H2 — No SSH or Node.js on the server

Releases are zip files built on the developer machine with `vendor/` and compiled
assets included (`scripts/release.mjs`). The database structure is imported once
in phpMyAdmin (`database/schema/jflsolar.sql`); content moves via `data.sql` +
`media.zip`. The app folder sits **next to** `public_html` (index.php patched,
`usePublicPath`), so code, `.env`, logs and media are never web-reachable.

## H3 — Email + password sign-in, no outside services

Owner request: full autonomy after handover, no dependency on Google or email.
- Staff accounts are local (`users`), passwords bcrypt-hashed, sign-in throttled.
- Owners create staff and reset passwords with one-time temporary passwords; the
  person must choose their own at first sign-in.
- First owner / locked-out owner: a recovery file (`storage/app/admin-recovery.txt`,
  12+ character phrase, valid 24 h) created through File Manager unlocks
  `/admin/recover`. Proves control of the hosting without email. The file is
  consumed atomically under a lock before any account changes (Codex review).
- The last active owner can never be removed, deactivated or demoted.

## H4 — Inquiries stored in the admin

Inquiries are saved in the database (Admin → Inquiries, with status and notes);
an email alert through the Hostinger mailbox is optional and its failure never
loses an inquiry. The privacy notice was updated accordingly. Spam protection as
before (honeypot, signed render time with 3 s minimum, per-client limit using a
salted IP fingerprint in an expiring counter — not stored with the inquiry — and
a daily cap). No proxies are trusted, so IPs cannot be spoofed via headers.

## H5 — Media outside the web root

Photos (GD → WebP 640/1280/2000, never upscaled, EXIF orientation applied,
metadata stripped) and datasheets live in `storage/app/media/<folder>/<owner>/<asset>/`.
`/media/...` serves a file only while its owning item is public (published, not a
sample in production, category published, promotion not hidden after ending);
`/admin/media/...` serves drafts to staff. Same rules as the original RLS.

## H6 — Concurrency and caching

Editable rows carry `lock_version`; saves are conditional on it, so simultaneous
edits are refused instead of overwritten. Public content is cached as plain rows
(Laravel refuses to unserialize objects) and flushed on every admin save; date
rules (promotions) are applied per request.

## H7 — Online shop with PayMongo hosted checkout (2026-10-31)

Owner request: customers can buy priced products online. Choices:
- **PayMongo hosted checkout** (QR Ph, GCash, Maya, cards): the customer pays on
  PayMongo's page, so no card or wallet data touches this server.
- **Only fixed-price, published, non-sample products marked “Available to order”** can
  be bought; quote-only items keep the quote flow. “Per meter” prices sell in metres.
- **Pickup only** — prices on the site are pickup prices; delivery stays a quotation.
- Cart in the session; **prices re-read from the catalog** on every view and at checkout.
- An order is saved before payment (Not paid) and marked paid **only by the signed
  webhook** (HMAC of `t.body`, te/li by key mode, 10-minute replay window), matching the
  order's checkout session and the full amount. Idempotent for PayMongo retries.
- Off by default (`SHOP_ENABLED` + both PayMongo values), so deploying changes nothing.
- Order tables self-create like the visitor tables (no phpMyAdmin step) — but only once
  the shop is switched on; a site that never turns it on gets no tables and no Orders menu.
  They are deliberately not in `database/schema/jflsolar.sql` (same as the visitor tables).
- Backup for a missed webhook: the customer's order page asks PayMongo for the checkout
  session (at most every 20 s per order) and records the payment with the same checks.
- A payment that arrives after staff cancelled the order is recorded and flagged (staff
  note + email alert) instead of being ignored. Payments bump `lock_version`, and staff
  status changes are conditional on the status they saw.
- **Pay at pickup (H8, 2026-10-31, owner request):** customers may reserve online and pay
  in person at the office or warehouse they choose. Works without PayMongo; with PayMongo
  configured the customer chooses. Reservations alert the owner at once and are limited
  per visitor per day (no payment = no-show risk). Only staff mark them paid, recording
  the counter method; online orders are still marked paid only by PayMongo.
  The customer picks cash, GCash, bank transfer or check at checkout (owner request);
  GCash numbers and bank details are sent by staff, not published on the site.
  Pickup is at the warehouse only, and customers are asked to call Sales (the site's main
  number) before coming (owner request, 2026-10-31; `SHOP_PICKUP_LOCATIONS` can re-add the office).
  Card payment at pickup is possible only at the warehouse (card terminal there); checkout
  refuses card with any other pickup place. The order summary page says it is not an official receipt.
- The customer pays exactly the total shown on the checkout page (fingerprint check);
  orders above `SHOP_MAX_TOTAL` (default ₱300,000) go to the quotation form.

- **Own domain is canonical and indexed (2026-10-31, owner request):** on jflsolar.ph /
  www.jflsolar.ph, links, canonical tags, sitemap and robots.txt use https://jflsolar.ph and
  search engines are allowed (live mode), even if APP_URL still holds the Hostinger temporary
  address. `SEARCH_INDEXING=false` now only keeps other hosts (the temporary address) out.
  Only those exact hosts are trusted from the request. Shop rate limits are named per
  feature (a shared `throttle:N,1` counter caused 429s at checkout).

- **Member accounts and newsletter (2026-10-31, owner request):** customers sign up on a
  separate `member` auth guard (never the staff `web` guard; nothing calls `shouldUse`).
  Sessions are tied to a password stamp, so a reset or change ends other sessions. No email
  verification yet (site email is not configured): reset links need working mail. Guest
  checkout stays. Newsletter: footer form needs a consent tick and never re-subscribes someone
  who left; staff export a CSV with personal unsubscribe links (no sending from the site).
  Forum: removed and then restored the same day at the owner's request. Everyone can read;
  registered users post; each member's first post waits for staff approval (then trusted);
  staff post as "JFL Solar team"; plain text, nofollow/ugc links (max 3); names shown as "First L.".
  Tables are created on first use (`Members`/`Newsletter::ensureTables`).

- **Member profiles and activity (2026-10-31, owner request):** members may add a profile photo
  (square 320px WebP, re-encoded, metadata dropped; served only to the member and staff) and
  Facebook/YouTube/Instagram/TikTok links (checked against each site's own addresses). Staff
  see, per member, sign-ins with approximate place (GeoIP city/country; IP not stored) and pages
  opened while signed in (not when DNT/GPC is sent; never while staff are signed in), kept ~13
  months, plus a members CSV. The privacy notice says so.


- **Website chat assistant (2026-10-31, owner request):** "Chat with us" bubble on every public
  page, answered by Claude (Anthropic API, `claude-haiku-5-5` by default) from a system prompt
  built from the live site content (products, prices, availability, packages, contact and
  ordering rules), with strict "never invent prices/stock/warranties" rules. Shown only when
  `ANTHROPIC_API_KEY` is set. No chat transcripts are stored; the browser keeps the current chat
  in sessionStorage. When a customer wants a person, the assistant collects name + mobile and a
  `request_callback` tool saves an Inquiry (topic, summary, last messages) and emails staff like
  the contact form. Cost guards: 15/min and 40/hour per visitor, 1,500 messages/day site-wide.
  The privacy notice names Anthropic as the AI provider.

## 2026-10-31 — FAQ, net metering guide, local SEO, optional analytics

- FAQ wording lives in Page text (`faq.*`) so staff can edit it; `{order}` reuses `Shop::howToBuy`
  so payment/pickup answers never drift from checkout.
- Net metering guide states only facts checked against the DOE primer (100 kW cap, blended
  generation cost credit) and points to the utility for current requirements.
- Structured data is now `LocalBusiness` (a subtype of Organization) with parsed opening hours.
- GA4 / Meta Pixel are env-configured, live-only, consent-gated (localStorage choice) and skipped
  for DNT/GPC, matching the existing first-party visitor counter's opt-out.

## 2026-11-01 — Faster images

- Public media is sent with `public, max-age=31536000, s-maxage=31536000, immutable`: every upload
  or replacement gets a new storage key, so a file never changes at its address, and Hostinger's
  CDN can serve repeat requests without PHP. Trade-off: an image of an item that is later
  unpublished stays in caches for people who already loaded it (it is no longer linked anywhere).
  Staff media stays `private, no-store`.
- Banner photos in public/images have WebP twins (quality 66, about half the size); pages use
  `<picture>` with the JPEG as fallback. Ui::webpSrcset only switches when every WebP file exists.
- Hashed build files (CSS, JS, fonts) get a one-year immutable cache; public/images and
  public/brand get 30 days (their names do not change when replaced).

## 2026-11-04 — Auto-reply for small systems

- Inquiries whose monthly bill is below ₱5,000 ("Below ₱3,000" or "₱3,000 – ₱5,000", on inquiry
  types where the bill is asked) are treated as below 6 kW (the PV Calculator puts 6 kW at about
  ₱7,500 a month). They get an automatic reply pointing to Materials Only, Build Your Own and the
  PV Calculator, with the free technical support line: on the thank-you message straight away,
  and by email (SmallSystemReply) when the customer gave an email and MAIL_* is set up. The
  ₱5,000 – ₱10,000 range straddles 6 kW, so it gets the normal reply (owner's choice).

## 2026-12-01 — Admin → Templates (staff document templates)

- Staff keep company document templates (quotations, statements of account, …) under
  Admin → Templates for reference. Any staff member can upload and download; only owners delete.
- Stored as plain files outside the web root (`storage/app/templates/<uuid>/` with a `meta.json`),
  not in a database table, so the feature needs no upgrade SQL.
- Up to 5 files of 10 MB each per template; PDF, HTML, Word, Excel, PowerPoint, PNG, JPG, TXT, CSV.
  Files are always sent as downloads (`application/octet-stream`, `nosniff`, `private, no-store`),
  so an uploaded HTML template is never rendered on the admin site.

## 2026-12-01 — Live chat: staff can take over a Buckny chat

- In Admin → Buckny chats, staff can "Take over this chat" (or simply send a reply). Buckny then
  stops answering that chat; the visitor's messages are saved for staff and staff replies appear
  in the visitor's chat window under the staff member's first name ("JF · JFL Solar").
- Real time without websockets (Hostinger has none): the visitor's chat asks `GET /chat/poll`
  every 3.5 s while it is open or live (every 21 s in the background during a chat), and the admin
  chat page asks `GET /admin/chats/{id}/poll` every 3 s. Both forms still post normally without JavaScript.
- A takeover lapses after `ChatLog::LIVE_MINUTES` (15) minutes without a staff message, or when
  staff click "Hand back to Buckny"; a note tells the visitor Buckny is back. The whole chat (Buckny,
  visitor, staff and notes) stays in one record; the saved record is the source of truth.
- `/chat/live` and `/chat/poll` are rate-limited per chat id plus a generous cap per address
  (many Filipino visitors share an address). Upgrade: two nullable columns (`agent`, `agent_at`)
  are added to `chat_conversations` on first use. The privacy policy mentions staff joining chats.
- (Later the same day) The visitor's chat is remembered on their device (localStorage, falling back
  to the tab) so a returning visitor sees and continues the same chat; it is forgotten after
  `ChatLog::KEEP_DAYS` days without a message or on "Start a new chat". The admin chat page is a
  chat window (fixed height, newest at the bottom, reply box attached), and each chat in the list
  has its own Delete button (confirm dialog; returns to the same list page).

- 2026-12-02: Complete package images. A portrait image (taller than wide) is the package poster: it becomes the whole card on /packages. A wide image (at least 2.5:1) is the package banner: shown under the title on the package page on screens 640px+, with the poster in its place on phones. Detected from image size, no extra admin field.

## Inventory prices for staff quotations (Dec 2026)

Owner request: the Unit Price (cost) and Selling Price in Admin → Quotations fill in from the
inventory sheet. The sheet's Apps Script now also sends each row's unit, Unit Price and Selling
Price. They are stored privately (app_secrets, key inventory_prices) and used only in the staff
quotation editor; public pages still show stock status only, and website prices are unchanged.
