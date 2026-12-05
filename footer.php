<?php
/**
 * Site footer.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}
$cpxt_brand = cpxt_opt('brand_name') ?: get_bloginfo('name');
$cpxt_note  = cpxt_opt('footer_note');
?>
</main><!-- #cpx-main -->

<footer class="cpx-footer">
    <div class="cpx-wrap">
        <div class="cpx-footer-grid">
            <div class="cpx-footer-brand">
                <?php if (has_custom_logo()) : ?>
                    <div class="cpx-logo"><?php the_custom_logo(); ?></div>
                <?php else : ?>
                    <a class="cpx-logo" href="<?php echo esc_url(home_url('/')); ?>">
                        <span class="cpx-logo-mark"><?php echo esc_html(mb_substr($cpxt_brand, 0, 1) ?: 'C'); ?></span>
                        <span><?php echo esc_html($cpxt_brand); ?></span>
                    </a>
                <?php endif; ?>
                <p><?php echo esc_html(get_bloginfo('description') ?: __('Instant, no-account crypto exchange. Swap and get paid out automatically.', 'cryptopayr-exchange')); ?></p>
            </div>

            <div class="cpx-footer-cols">
                <?php if (has_nav_menu('footer')) : ?>
                    <div class="cpx-footer-col">
                        <h4><?php esc_html_e('Links', 'cryptopayr-exchange'); ?></h4>
                        <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'fallback_cb' => false]); ?>
                    </div>
                <?php else : ?>
                    <div class="cpx-footer-col">
                        <h4><?php esc_html_e('Exchange', 'cryptopayr-exchange'); ?></h4>
                        <ul>
                            <li><a href="#cpx-exchange"><?php esc_html_e('Swap now', 'cryptopayr-exchange'); ?></a></li>
                            <li><a href="#cpx-how"><?php esc_html_e('How it works', 'cryptopayr-exchange'); ?></a></li>
                            <li><a href="#cpx-faq"><?php esc_html_e('FAQ', 'cryptopayr-exchange'); ?></a></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($cpxt_note)) : ?>
            <div class="cpx-footer-note"><?php echo wp_kses_post(wpautop($cpxt_note)); ?></div>
        <?php endif; ?>

        <div class="cpx-footer-bottom">
            <span>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html($cpxt_brand); ?></span>
            <span><?php esc_html_e('Powered by the CryptoPayr Exchange', 'cryptopayr-exchange'); ?></span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
