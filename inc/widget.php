<?php
/**
 * Options + exchange-widget renderer for the CryptoPayr Exchange theme.
 *
 * Settings are stored as theme mods (Customizer). When the companion
 * "CryptoPayr Exchange" plugin is installed, its saved options seed the
 * defaults so a site configured with the plugin keeps working after the theme
 * is activated.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Hard defaults for every theme option.
 */
function cpxt_defaults()
{
    return [
        // Branding / layout
        'base_url'      => 'https://cryptopayr.com',
        'skin'          => 'emerald',        // emerald | violet | blue | orange | slate
        'accent'        => '',               // optional exact hex override, e.g. #08a05a
        'default_mode'  => 'light',          // light | dark  (initial paint)
        'mode_toggle'   => 1,                // show the light/dark toggle
        'widget_theme'  => 'auto',           // widget iframe: light | dark | auto

        // Optional partner/referral wallet (back-office only, never rendered)
        'referral_wallet'  => '',
        'referral_to'      => '',
        'referral_network' => '',

        // Exchange defaults
        'default_from'   => 'BTC',
        'default_to'     => 'ETH',
        'default_amount' => '',
        'rate_type'      => 'float',         // float | fixed
        'lock_coins'     => 0,
        'widget_height'  => '560',

        // Hero copy
        'hero_eyebrow' => 'Instant · No account · No KYC to $10,000',
        'hero_title'   => 'Swap crypto in seconds',
        'hero_hl'      => 'at the best rate',
        'hero_lede'    => 'Pick two coins, lock a rate, send, and get paid out automatically. No sign-up, no custody — every order tracked end to end.',

        // Footer
        'footer_note'  => '',
        'brand_name'   => '',
    ];
}

/**
 * Read one option: theme mod → CryptoPayr Exchange plugin option → default.
 *
 * @param string $key
 * @return mixed
 */
function cpxt_opt($key)
{
    $defaults = cpxt_defaults();
    $default  = $defaults[$key] ?? '';

    // 1) Explicit theme mod set in the Customizer.
    $mod = get_theme_mod('cpxt_' . $key, null);
    if ($mod !== null && $mod !== '') {
        return $mod;
    }

    // 2) Fall back to the companion plugin's stored option, if present.
    static $plugin = null;
    if ($plugin === null) {
        $p = get_option('cryptopayr_exchange', []);
        $plugin = is_array($p) ? $p : [];
    }
    $map = [
        'base_url'         => 'base_url',
        'referral_wallet'  => 'referral_wallet',
        'referral_to'      => 'referral_to',
        'referral_network' => 'referral_network',
        'widget_theme'     => 'theme',
        'accent'           => 'accent',
        'default_from'     => 'default_from',
        'default_to'       => 'default_to',
        'default_amount'   => 'default_amount',
        'rate_type'        => 'rate_type',
        'lock_coins'       => 'lock_coins',
        'widget_height'    => 'height',
    ];
    if (isset($map[$key], $plugin[$map[$key]]) && $plugin[$map[$key]] !== '') {
        return $plugin[$map[$key]];
    }

    // 3) A theme mod that is explicitly "0" (unchecked box) must win over default.
    if ($mod === '0' || $mod === 0) {
        return $mod;
    }

    return $default;
}

/**
 * Build the escaped mount markup the exchange-widget.js SDK auto-mounts.
 * Mirrors the shortcode markup shipped by the CryptoPayr Exchange plugin.
 *
 * @param array $overrides Optional per-call overrides (attribute => value).
 * @return string
 */
function cpxt_render_widget($overrides = [])
{
    $vals = [
        'referral-wallet'  => cpxt_opt('referral_wallet'),
        'referral-to'      => cpxt_opt('referral_to'),
        'referral-network' => cpxt_opt('referral_network'),
        'theme'            => cpxt_opt('widget_theme'),
        'accent'           => cpxt_opt('accent') ?: cpxt_skin_accent(cpxt_opt('skin')),
        'from'             => cpxt_opt('default_from'),
        'to'               => cpxt_opt('default_to'),
        'amount'           => cpxt_opt('default_amount'),
        'rate-type'        => cpxt_opt('rate_type'),
        'lock-coins'       => cpxt_opt('lock_coins') ? 'true' : '',
        'height'           => cpxt_opt('widget_height'),
    ];
    $vals = array_merge($vals, $overrides);

    $data = '';
    foreach ($vals as $attr => $val) {
        if ($val !== '' && $val !== null) {
            $data .= ' data-' . $attr . '="' . esc_attr($val) . '"';
        }
    }

    $fallback = '<div class="cpx-widget-fallback">'
        . esc_html__('Loading exchange…', 'cryptopayr-exchange')
        . '</div>';

    return '<div class="cryptopayr-exchange" data-cryptopayr-exchange' . $data . '>' . $fallback . '</div>';
}

/**
 * The stock accent hex for each built-in colour skin (used to tint the widget
 * iframe to match the site when no explicit accent override is set).
 */
function cpxt_skin_accent($skin)
{
    $skins = [
        'emerald' => '#08a05a',
        'violet'  => '#7c3aed',
        'blue'    => '#2563eb',
        'orange'  => '#ea580c',
        'slate'   => '#0f172a',
    ];
    return $skins[$skin] ?? $skins['emerald'];
}

/**
 * A [cryptopayr_exchange] shortcode is also provided so the widget can be
 * dropped into any page/post even without the companion plugin. If the plugin
 * is active it already registers this shortcode, so we only add ours when it
 * is not, to avoid a collision.
 */
add_action('init', function () {
    if (shortcode_exists('cryptopayr_exchange')) {
        return;
    }
    add_shortcode('cryptopayr_exchange', function ($atts) {
        $atts = is_array($atts) ? $atts : [];
        $map  = [
            'referral'         => 'referral-wallet',
            'referral_to'      => 'referral-to',
            'referral_network' => 'referral-network',
            'theme'            => 'theme',
            'accent'           => 'accent',
            'from'             => 'from',
            'to'               => 'to',
            'amount'           => 'amount',
            'rate_type'        => 'rate-type',
            'lock'             => 'lock-coins',
            'height'           => 'height',
        ];
        $overrides = [];
        foreach ($map as $in => $attr) {
            if (isset($atts[$in]) && $atts[$in] !== '') {
                $overrides[$attr] = $in === 'accent' ? ('#' . ltrim((string) $atts[$in], '#')) : $atts[$in];
            }
        }
        return cpxt_render_widget($overrides);
    });
});
