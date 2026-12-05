<?php
/**
 * Single blog post.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<div class="cpx-page">
    <div class="cpx-wrap cpx-page-narrow">
        <?php while (have_posts()) : the_post(); ?>
            <article class="cpx-prose">
                <div class="cpx-post-meta"><?php echo esc_html(get_the_date()); ?><?php if (get_the_category_list()) : ?> &middot; <?php the_category(', '); endif; ?></div>
                <h1><?php the_title(); ?></h1>
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                <?php endif; ?>
                <?php the_content(); ?>
                <?php
                wp_link_pages([
                    'before' => '<div class="cpx-pagination">',
                    'after'  => '</div>',
                ]);
                ?>
            </article>

            <div style="margin-top:34px;display:flex;justify-content:space-between;gap:14px">
                <span><?php previous_post_link('%link', '&larr; %title'); ?></span>
                <span><?php next_post_link('%link', '%title &rarr;'); ?></span>
            </div>

            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </div>
</div>
<?php
get_footer();
