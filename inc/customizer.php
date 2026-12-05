<?php
/**
 * Customizer settings for the CryptoPayr Exchange theme.
 *
 * Every setting is stored as a theme mod keyed `cpxt_<option>` and read back
 * through cpxt_opt(). Sections: Branding & appearance, Exchange,
 * Hero copy, Footer.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Sanitizers. */
function cpxt_sanitize_choice($value, $setting)
{
    $control = $setting->manager->get_control($setting->id);
    $choices = $control ? array_keys($control->choices) : [];
    return in_array($value, $choices, true) ? $value : $setting->default;
}
function cpxt_sanitize_checkbox($value)
{
    return !empty($value) ? 1 : 0;
}
function cpxt_sanitize_ticker($value)
{
    return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $value));
}
function cpxt_sanitize_int_range($value)
{
    return (string) max(200, min(2000, (int) $value));
}

/**
 * Register the panel, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function cpxt_customize_register($wp_customize)
{
    $d = cpxt_defaults();

    $wp_customize->add_panel('cpxt_panel', [
        'title'       => __('CryptoPayr Exchange', 'cryptopayr-exchange'),
        'description' => __('Brand your exchange, set the default coins and configure the swap widget.', 'cryptopayr-exchange'),
        'priority'    => 20,
    ]);

    /* ---------------------------------------------------------------- *
     *  Branding & appearance
     * ---------------------------------------------------------------- */
    $wp_customize->add_section('cpxt_branding', [
        'title' => __('Branding & appearance', 'cryptopayr-exchange'),
        'panel' => 'cpxt_panel',
    ]);

    $wp_customize->add_setting('cpxt_skin', ['default' => $d['skin'], 'sanitize_callback' => 'cpxt_sanitize_choice', 'transport' => 'refresh']);
    $wp_customize->add_control('cpxt_skin', [
        'label'       => __('Colour skin', 'cryptopayr-exchange'),
        'description' => __('Sets the site accent. Override with an exact colour below.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_branding',
        'type'        => 'select',
        'choices'     => [
            'emerald' => __('Emerald (default)', 'cryptopayr-exchange'),
            'violet'  => __('Violet', 'cryptopayr-exchange'),
            'blue'    => __('Blue', 'cryptopayr-exchange'),
            'orange'  => __('Orange', 'cryptopayr-exchange'),
            'slate'   => __('Slate / mono', 'cryptopayr-exchange'),
        ],
    ]);

    $wp_customize->add_setting('cpxt_accent', ['default' => $d['accent'], 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'cpxt_accent', [
        'label'       => __('Exact accent colour (optional)', 'cryptopayr-exchange'),
        'description' => __('Leave blank to use the colour skin. Also tints the widget.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_branding',
    ]));

    $wp_customize->add_setting('cpxt_default_mode', ['default' => $d['default_mode'], 'sanitize_callback' => 'cpxt_sanitize_choice']);
    $wp_customize->add_control('cpxt_default_mode', [
        'label'   => __('Default appearance', 'cryptopayr-exchange'),
        'section' => 'cpxt_branding',
        'type'    => 'radio',
        'choices' => ['light' => __('Light', 'cryptopayr-exchange'), 'dark' => __('Dark', 'cryptopayr-exchange')],
    ]);

    $wp_customize->add_setting('cpxt_mode_toggle', ['default' => $d['mode_toggle'], 'sanitize_callback' => 'cpxt_sanitize_checkbox']);
    $wp_customize->add_control('cpxt_mode_toggle', [
        'label'   => __('Show the light/dark toggle in the header', 'cryptopayr-exchange'),
        'section' => 'cpxt_branding',
        'type'    => 'checkbox',
    ]);

    $wp_customize->add_setting('cpxt_widget_theme', ['default' => $d['widget_theme'], 'sanitize_callback' => 'cpxt_sanitize_choice']);
    $wp_customize->add_control('cpxt_widget_theme', [
        'label'       => __('Widget theme', 'cryptopayr-exchange'),
        'description' => __('“Auto” follows the visitor’s system setting.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_branding',
        'type'        => 'select',
        'choices'     => ['auto' => __('Auto', 'cryptopayr-exchange'), 'light' => __('Light', 'cryptopayr-exchange'), 'dark' => __('Dark', 'cryptopayr-exchange')],
    ]);

    $wp_customize->add_setting('cpxt_brand_name', ['default' => $d['brand_name'], 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('cpxt_brand_name', [
        'label'       => __('Brand name', 'cryptopayr-exchange'),
        'description' => __('Shown next to the logo. Defaults to the Site Title.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_branding',
        'type'        => 'text',
    ]);

    /* ---------------------------------------------------------------- *
     *  Exchange
     * ---------------------------------------------------------------- */
    $wp_customize->add_section('cpxt_exchange', [
        'title'       => __('Exchange', 'cryptopayr-exchange'),
        'panel'       => 'cpxt_panel',
        'description' => __('Set the default coins, amount and rate shown in the exchange box.', 'cryptopayr-exchange'),
    ]);

    $wp_customize->add_setting('cpxt_default_from', ['default' => $d['default_from'], 'sanitize_callback' => 'cpxt_sanitize_ticker']);
    $wp_customize->add_control('cpxt_default_from', [
        'label'   => __('Default “you send” coin', 'cryptopayr-exchange'),
        'section' => 'cpxt_exchange',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('cpxt_default_to', ['default' => $d['default_to'], 'sanitize_callback' => 'cpxt_sanitize_ticker']);
    $wp_customize->add_control('cpxt_default_to', [
        'label'   => __('Default “you get” coin', 'cryptopayr-exchange'),
        'section' => 'cpxt_exchange',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('cpxt_default_amount', ['default' => $d['default_amount'], 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('cpxt_default_amount', [
        'label'   => __('Default amount (optional)', 'cryptopayr-exchange'),
        'section' => 'cpxt_exchange',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('cpxt_rate_type', ['default' => $d['rate_type'], 'sanitize_callback' => 'cpxt_sanitize_choice']);
    $wp_customize->add_control('cpxt_rate_type', [
        'label'   => __('Default rate type', 'cryptopayr-exchange'),
        'section' => 'cpxt_exchange',
        'type'    => 'select',
        'choices' => ['float' => __('Float', 'cryptopayr-exchange'), 'fixed' => __('Fixed (+1.5%, locked 30 min)', 'cryptopayr-exchange')],
    ]);

    $wp_customize->add_setting('cpxt_lock_coins', ['default' => $d['lock_coins'], 'sanitize_callback' => 'cpxt_sanitize_checkbox']);
    $wp_customize->add_control('cpxt_lock_coins', [
        'label'   => __('Lock the coin selection to the defaults', 'cryptopayr-exchange'),
        'section' => 'cpxt_exchange',
        'type'    => 'checkbox',
    ]);

    $wp_customize->add_setting('cpxt_widget_height', ['default' => $d['widget_height'], 'sanitize_callback' => 'cpxt_sanitize_int_range']);
    $wp_customize->add_control('cpxt_widget_height', [
        'label'       => __('Widget starting height (px)', 'cryptopayr-exchange'),
        'description' => __('It auto-resizes to its content; this is the initial height.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_exchange',
        'type'        => 'number',
        'input_attrs' => ['min' => 200, 'max' => 2000, 'step' => 10],
    ]);

    $wp_customize->add_setting('cpxt_base_url', ['default' => $d['base_url'], 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('cpxt_base_url', [
        'label'       => __('Widget host', 'cryptopayr-exchange'),
        'description' => __('Your CryptoPayr host. Leave as-is unless you self-host.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_exchange',
        'type'        => 'url',
    ]);

    // Optional partner/referral wallet — back-office only, never shown to
    // visitors. Kept at the bottom and de-emphasised; leave blank if unused.
    $wp_customize->add_setting('cpxt_referral_wallet', ['default' => $d['referral_wallet'], 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('cpxt_referral_wallet', [
        'label'       => __('Partner wallet (optional)', 'cryptopayr-exchange'),
        'description' => __('Optional referral/partner wallet passed to the exchange. Not shown anywhere on your site. Leave blank if you don’t have one.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_exchange',
        'type'        => 'text',
        'priority'    => 90,
    ]);

    $wp_customize->add_setting('cpxt_referral_to', ['default' => $d['referral_to'], 'sanitize_callback' => 'cpxt_sanitize_ticker']);
    $wp_customize->add_control('cpxt_referral_to', [
        'label'    => __('Partner payout coin (optional)', 'cryptopayr-exchange'),
        'section'  => 'cpxt_exchange',
        'type'     => 'text',
        'priority' => 91,
    ]);

    $wp_customize->add_setting('cpxt_referral_network', ['default' => $d['referral_network'], 'sanitize_callback' => 'cpxt_sanitize_ticker']);
    $wp_customize->add_control('cpxt_referral_network', [
        'label'    => __('Partner payout network (optional)', 'cryptopayr-exchange'),
        'section'  => 'cpxt_exchange',
        'type'     => 'text',
        'priority' => 92,
    ]);

    /* ---------------------------------------------------------------- *
     *  Hero copy
     * ---------------------------------------------------------------- */
    $wp_customize->add_section('cpxt_hero', [
        'title' => __('Hero copy', 'cryptopayr-exchange'),
        'panel' => 'cpxt_panel',
    ]);

    foreach ([
        'hero_eyebrow' => __('Eyebrow (small line above the title)', 'cryptopayr-exchange'),
        'hero_title'   => __('Headline', 'cryptopayr-exchange'),
        'hero_hl'      => __('Headline highlight (coloured words)', 'cryptopayr-exchange'),
    ] as $key => $label) {
        $wp_customize->add_setting('cpxt_' . $key, ['default' => $d[$key], 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control('cpxt_' . $key, ['label' => $label, 'section' => 'cpxt_hero', 'type' => 'text']);
    }

    $wp_customize->add_setting('cpxt_hero_lede', ['default' => $d['hero_lede'], 'sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_control('cpxt_hero_lede', [
        'label'   => __('Sub-heading', 'cryptopayr-exchange'),
        'section' => 'cpxt_hero',
        'type'    => 'textarea',
    ]);

    /* ---------------------------------------------------------------- *
     *  Footer
     * ---------------------------------------------------------------- */
    $wp_customize->add_section('cpxt_footer', [
        'title' => __('Footer', 'cryptopayr-exchange'),
        'panel' => 'cpxt_panel',
    ]);

    $wp_customize->add_setting('cpxt_footer_note', ['default' => $d['footer_note'], 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('cpxt_footer_note', [
        'label'       => __('Compliance / disclaimer note', 'cryptopayr-exchange'),
        'description' => __('Optional small print shown at the very bottom.', 'cryptopayr-exchange'),
        'section'     => 'cpxt_footer',
        'type'        => 'textarea',
    ]);
}
add_action('customize_register', 'cpxt_customize_register');

/**
 * Live preview JS for text settings (postMessage niceties are optional; the
 * defaults use 'refresh', so this is intentionally minimal).
 */
add_action('customize_preview_init', function () {
    // No-op placeholder kept for forward-compat with selective refresh.
});
