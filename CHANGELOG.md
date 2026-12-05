# CryptoPayr Exchange theme — changelog

## 1.1.0

* Production-ready, customer-facing landing page. Rewrote the front page to
  speak to a site's visitors rather than its owner:
  * Refreshed hero and a "why exchange here" feature section.
  * New "understanding your swap" guide — floating vs fixed rates, network
    confirmations, receiving address & tags, minimums & refunds.
  * New security & privacy section (non-custodial, private, supported).
  * Expanded, informative FAQ covering timing, fees, coins and safety.
* Removed all visitor-facing monetisation/referral copy. The optional partner
  wallet remains available but is now a quiet, back-office-only Customizer field
  that never renders on the site.
* New section styles (learn cards, split security block, assurance panel) and
  responsive rules; brand-neutral, works in light and dark.

## 1.0.1

* Fix: the "Loading exchange…" placeholder stayed on screen after the widget had
  loaded. The swap SDK appends its iframe beside the placeholder without clearing
  the mount, so the placeholder is now hidden via `:has(iframe)` and removed by
  `theme.js` once the iframe mounts.

## 1.0.0

* Initial release.
* Turnkey exchange landing page (`front-page.php`): hero with the keyless
  CryptoPayr swap widget, stats band, feature grid, how-it-works steps, FAQ and
  CTA.
* Customizer branding: custom logo, colour skins (emerald / violet / blue /
  orange / slate), exact accent-colour override, default light/dark mode and an
  optional header toggle, editable hero copy and footer note.
* Exchange controls: partner wallet + payout coin/network, default
  coins, amount, float/fixed rate type, coin lock, widget height and host.
* `[cryptopayr_exchange]` shortcode for mounting the widget on any page/post.
* Falls back to the *CryptoPayr Exchange* plugin's saved options when present.
* Blog templates (`index.php`, `single.php`), generic `page.php`, header/footer,
  no-flash dark-mode init, and `<head>` cleanup for a lean white-label site.
