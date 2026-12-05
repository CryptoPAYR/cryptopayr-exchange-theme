=== CryptoPayr Exchange ===
Contributors: cryptopayr
Requires at least: 5.0
Tested up to: 6.6
Requires PHP: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.txt
Tags: cryptocurrency, bitcoin, ethereum, exchange, swap, custom-colors, custom-logo, full-width-template, translation-ready, blog

A production-ready, white-label crypto-exchange website theme built around the keyless CryptoPayr swap widget.

== Description ==

CryptoPayr Exchange turns a fresh WordPress install into a complete, polished
crypto-exchange site your visitors can trust. Activate the theme, set your logo
and colours, and the front page is a ready-made exchange landing experience —
a hero with the live swap widget, a “why exchange here” section, a clear
how-it-works walkthrough, a plain-English guide to understanding a swap, a
security section and an informative FAQ.

* **Turnkey** — activate, brand it, publish. No page building required.
* **Customer-first** — the whole page is written to help a first-time visitor
  exchange with confidence: what floating vs fixed rates mean, how network
  confirmations work, what address to use, minimums and refunds.
* **Keyless & safe** — the swap runs on your CryptoPayr host inside a
  style-isolated, auto-resizing iframe. No API key is ever stored on your site.
* **White-label** — logo, accent colour or colour skin (emerald, violet, blue,
  orange, slate), light/dark mode and hero copy, all in the Customizer.
* **Non-custodial** — deposits convert and pay out directly to the visitor’s
  wallet; there is no account holding funds.
* **Anywhere** — a `[cryptopayr_exchange]` shortcode drops the same widget on
  any page or post, with per-instance overrides.
* **Complete site** — page, blog index and single-post templates are included,
  so About / legal pages and a blog work out of the box.

This theme pairs with the *CryptoPayr Exchange* plugin but does not require it —
if the plugin is active, its saved settings seed the theme defaults.

== Installation ==

1. In wp-admin, go to **Appearance → Themes → Add New → Upload Theme** and
   upload the zip, then **Activate**.
2. Open **Appearance → Customize → CryptoPayr Exchange**.
3. Under **Branding & appearance**, set your logo, colour skin or accent, and
   light/dark default.
4. Under **Exchange**, set the default coins, amount and rate type shown in the
   exchange box, and edit the hero copy to match your brand.
5. Leave the front page on the theme’s built-in landing page, or set a static
   front page under Settings → Reading.

== Frequently Asked Questions ==

= Do my visitors need an account? =
No. They pick two coins, enter a receiving address and send a deposit. There is
no sign-up and no KYC for swaps up to $10,000.

= Do I need an API key? =
No. The widget is keyless and runs on the CryptoPayr host, so nothing secret is
stored on your site.

= Can I use the widget on pages other than the front page? =
Yes. Add the `[cryptopayr_exchange]` shortcode to any page or post. Attributes
override the defaults, e.g. `[cryptopayr_exchange from="BTC" to="USDT"
theme="dark" accent="#7c3aed"]`.

= Does it work with the CryptoPayr Exchange plugin? =
Yes. The theme is self-contained, but if the plugin is active the theme reads
its saved options as defaults so nothing needs re-entering.

== Changelog ==

= 1.1.0 =
* Production-ready, customer-facing rewrite of the landing page: refreshed hero,
  a “why exchange here” section, a plain-English “understanding your swap” guide
  (floating vs fixed rates, confirmations, addresses & tags, minimums & refunds),
  a security & privacy section and an informative FAQ.
* Removed site-owner monetisation copy from all visitor-facing content; the
  optional partner wallet is now a quiet, back-office-only Customizer field.

= 1.0.1 =
* Fix: the “Loading exchange…” placeholder no longer lingers after the widget
  has loaded.

= 1.0.0 =
* Initial release: turnkey exchange landing page, Customizer branding, colour
  skins, light/dark, shortcode, blog templates.
