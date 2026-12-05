<?php
/**
 * CryptoPayr Exchange theme — bootstrap.
 *
 * A turnkey white-label crypto-exchange website built around the keyless
 * CryptoPayr swap widget. The theme only supplies the site chrome (hero,
 * feature/step sections, FAQ, footer, blog) and mounts the hosted widget in a
 * style-isolated, auto-resizing iframe — no API key ever lives on the site.
 *
 * All branding lives in the Customizer (Appearance → Customize): logo, accent
 * colour, colour skin, default light/dark mode, hero copy, default coins
 * and the hero copy. If the companion "CryptoPayr Exchange" plugin is active,
 * its saved options seed the defaults.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CPXT_VERSION', '1.1.0');

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/widget.php';

/**
 * Theme supports + menus.
 */
function cpxt_setup()
{
    load_theme_textdomain('cryptopayr-exchange', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', [
        'height'      => 48,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('customize-selective-refresh-widgets');

    register_nav_menus([
        'primary' => __('Primary Menu', 'cryptopayr-exchange'),
        'footer'  => __('Footer Menu', 'cryptopayr-exchange'),
    ]);
}
add_action('after_setup_theme', 'cpxt_setup');

/**
 * Front-end assets. The exchange widget SDK is pulled from the configured
 * CryptoPayr host (default cryptopayr.com); everything else is local.
 */
function cpxt_assets()
{
    wp_enqueue_style('cryptopayr-exchange', get_stylesheet_uri(), [], CPXT_VERSION);

    // Brand fonts (match cryptopayr.com — Inter + Space Grotesk).
    wp_enqueue_style(
        'cryptopayr-exchange-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap',
        [],
        null
    );

    // Hosted swap widget SDK (keyless). Auto-mounts any [data-cryptopayr-exchange].
    $base = cpxt_opt('base_url');
    wp_enqueue_script(
        'cryptopayr-exchange-widget',
        trailingslashit($base) . 'js/exchange-widget.js',
        [],
        CPXT_VERSION,
        true
    );

    wp_enqueue_script('cryptopayr-exchange-theme', get_template_directory_uri() . '/assets/js/theme.js', [], CPXT_VERSION, true);
    wp_localize_script('cryptopayr-exchange-theme', 'CPXT', [
        'defaultDark' => cpxt_opt('default_mode') === 'dark' ? 1 : 0,
        'allowToggle' => cpxt_opt('mode_toggle') ? 1 : 0,
    ]);
}
add_action('wp_enqueue_scripts', 'cpxt_assets');

/**
 * Add the colour-skin class to <body>. The dark-mode class is set on <html>
 * by an inline no-flash script (see cpxt_no_flash_script) so a returning
 * visitor's saved preference paints correctly on first load.
 */
function cpxt_body_classes($classes)
{
    $classes[] = 'cpx-skin-' . cpxt_opt('skin');
    return $classes;
}
add_filter('body_class', 'cpxt_body_classes');

/**
 * Inline, render-blocking (tiny) script that applies the saved or default
 * light/dark choice to <html> before the body paints — prevents a flash.
 */
function cpxt_no_flash_script()
{
    $default_dark = cpxt_opt('default_mode') === 'dark' ? 'true' : 'false';
    $allow_toggle = cpxt_opt('mode_toggle') ? 'true' : 'false';
    echo "<script>(function(){try{var d=" . $default_dark . ",t=" . $allow_toggle . ",s=t?localStorage.getItem('cpxt-mode'):null;"
        . "if(s==='dark'||(s!=='light'&&d)){document.documentElement.classList.add('cpx-dark');}}catch(e){}})();</script>\n";
}
add_action('wp_head', 'cpxt_no_flash_script', 1);

/**
 * Apply the custom accent colour (Customizer) as an inline override so any skin
 * can be fine-tuned to an exact brand colour.
 */
function cpxt_inline_accent()
{
    $accent = cpxt_opt('accent');
    if (empty($accent) || !preg_match('/^#[0-9a-fA-F]{6}$/', $accent)) {
        return;
    }
    list($r, $g, $b) = sscanf($accent, "#%02x%02x%02x");
    $darker = sprintf('#%02x%02x%02x', max(0, $r - 18), max(0, $g - 18), max(0, $b - 18));
    $css = sprintf(
        ':root{--cpx-accent:%s;--cpx-accent-600:%s;--cpx-accent-050:rgba(%d,%d,%d,.10);--cpx-accent-020:rgba(%d,%d,%d,.30);}',
        esc_attr($accent), esc_attr($darker), $r, $g, $b, $r, $g, $b
    );
    wp_add_inline_style('cryptopayr-exchange', $css);
}
add_action('wp_enqueue_scripts', 'cpxt_inline_accent', 20);

/**
 * Trim WordPress cruft from <head> for a leaner white-label site.
 */
function cpxt_head_cleanup()
{
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'cpxt_head_cleanup');

/**
 * Excerpt tidy-ups for the blog cards.
 */
add_filter('excerpt_length', function () { return 26; });
add_filter('excerpt_more', function () { return '&hellip;'; });

/**
 * Admin nudge: point the user at the Customizer on first load.
 */
add_action('admin_notices', function () {
    if (get_option('cpxt_dismissed_welcome')) {
        return;
    }
    if (!current_user_can('edit_theme_options')) {
        return;
    }
    $url = esc_url(admin_url('customize.php'));
    echo '<div class="notice notice-info is-dismissible"><p>'
        . wp_kses_post(sprintf(
            /* translators: %s: Customizer URL */
            __('<strong>CryptoPayr Exchange</strong> is ready. Set your logo, colours and default coins in <a href="%s">Appearance → Customize</a> to make the exchange your own.', 'cryptopayr-exchange'),
            $url
        ))
        . '</p></div>';
});
