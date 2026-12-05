<?php
/**
 * Generic page template (legal, about, etc.).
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
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
                <?php
                wp_link_pages([
                    'before' => '<div class="cpx-pagination">',
                    'after'  => '</div>',
                ]);
                ?>
            </article>
        <?php endwhile; ?>
    </div>
</div>
<?php
get_footer();
