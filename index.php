<?php
/**
 * Fallback template — blog index / archives / search.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<div class="cpx-page">
    <div class="cpx-wrap">
        <div class="cpx-section-head" style="margin-bottom:34px">
            <h2>
                <?php
                if (is_search()) {
                    /* translators: %s: search query */
                    printf(esc_html__('Search: %s', 'cryptopayr-exchange'), '<span>' . esc_html(get_search_query()) . '</span>');
                } elseif (is_archive()) {
                    the_archive_title();
                } else {
                    echo esc_html(get_the_title(get_option('page_for_posts')) ?: __('Latest posts', 'cryptopayr-exchange'));
                }
                ?>
            </h2>
        </div>

        <?php if (have_posts()) : ?>
            <div class="cpx-postlist">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="cpx-post-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a>
                        <?php endif; ?>
                        <div class="cpx-post-body">
                            <div class="cpx-post-meta"><?php echo esc_html(get_the_date()); ?></div>
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p class="cpx-post-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 26)); ?></p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="cpx-pagination">
                <?php echo wp_kses_post(paginate_links(['type' => 'list']) ?? ''); ?>
            </div>
        <?php else : ?>
            <p style="text-align:center;color:var(--cpx-muted)"><?php esc_html_e('Nothing found.', 'cryptopayr-exchange'); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php
get_footer();
