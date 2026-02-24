<?php

declare(strict_types=1);

/**
 * Archive template (categories, tags, dates, authors).
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

get_header();

?>
<main id="primary" class="spartan-main" role="main">
    <header class="spartan-entry-header">
        <?php the_archive_title('<h1 class="spartan-entry-title">', '</h1>'); ?>
        <?php the_archive_description('<div class="spartan-entry-content">', '</div>'); ?>
    </header>

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('spartan-entry'); ?>>
                <header class="spartan-entry-header">
                    <h2 class="spartan-entry-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="spartan-entry-meta">
                        <?php echo esc_html(get_the_date()); ?> &mdash; <?php the_author(); ?>
                    </div>
                </header>
                <div class="spartan-entry-content">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile; ?>

        <div class="spartan-pagination">
            <?php
            the_posts_pagination([
                'prev_text' => esc_html__('&laquo; Previous', 'spartan'),
                'next_text' => esc_html__('Next &raquo;', 'spartan'),
            ]);
            ?>
        </div>
    <?php else : ?>
        <p><?php esc_html_e('No posts found.', 'spartan'); ?></p>
    <?php endif; ?>
</main>
<?php

get_sidebar();
get_footer();
