<?php
/**
 * Site header.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}
$cpxt_brand = cpxt_opt('brand_name') ?: get_bloginfo('name');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="cpx-skip" href="#cpx-main"><?php esc_html_e('Skip to content', 'cryptopayr-exchange'); ?></a>

<header class="cpx-header">
    <div class="cpx-wrap cpx-header-inner">
        <?php if (has_custom_logo()) : ?>
            <div class="cpx-logo"><?php the_custom_logo(); ?></div>
        <?php else : ?>
            <a class="cpx-logo" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="cpx-logo-mark"><?php echo esc_html(mb_substr($cpxt_brand, 0, 1) ?: 'C'); ?></span>
                <span><?php echo esc_html($cpxt_brand); ?></span>
            </a>
        <?php endif; ?>

        <nav class="cpx-nav" aria-label="<?php esc_attr_e('Primary', 'cryptopayr-exchange'); ?>">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'items_wrap'     => '<ul>%3$s</ul>',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ]);
            } else {
                echo '<ul><li><a href="#cpx-how">' . esc_html__('How it works', 'cryptopayr-exchange') . '</a></li>'
                    . '<li><a href="#cpx-why">' . esc_html__('Why us', 'cryptopayr-exchange') . '</a></li>'
                    . '<li><a href="#cpx-faq">' . esc_html__('FAQ', 'cryptopayr-exchange') . '</a></li></ul>';
            }
            ?>
        </nav>

        <div class="cpx-header-actions">
            <?php if (cpxt_opt('mode_toggle')) : ?>
                <button class="cpx-theme-toggle" type="button" aria-label="<?php esc_attr_e('Toggle dark mode', 'cryptopayr-exchange'); ?>">
                    <svg class="cpx-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="cpx-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
            <?php endif; ?>
            <a class="cpx-btn cpx-btn-primary" href="#cpx-exchange"><?php esc_html_e('Start a swap', 'cryptopayr-exchange'); ?></a>
            <button class="cpx-burger" type="button" aria-label="<?php esc_attr_e('Menu', 'cryptopayr-exchange'); ?>" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
        </div>
    </div>

    <div class="cpx-mobile-nav" aria-label="<?php esc_attr_e('Mobile', 'cryptopayr-exchange'); ?>">
        <?php
        if (has_nav_menu('primary')) {
            wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'fallback_cb' => false]);
        } else {
            echo '<ul><li><a href="#cpx-how">' . esc_html__('How it works', 'cryptopayr-exchange') . '</a></li>'
                . '<li><a href="#cpx-why">' . esc_html__('Why us', 'cryptopayr-exchange') . '</a></li>'
                . '<li><a href="#cpx-faq">' . esc_html__('FAQ', 'cryptopayr-exchange') . '</a></li></ul>';
        }
        ?>
    </div>
</header>

<main id="cpx-main">
