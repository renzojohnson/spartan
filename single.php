<?php

declare(strict_types=1);

/**
 * Single post template.
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

get_header();

?>
<main id="primary" class="spartan-main" role="main">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('spartan-entry'); ?>>
            <header class="spartan-entry-header">
                <h1 class="spartan-entry-title"><?php the_title(); ?></h1>
                <div class="spartan-entry-meta">
                    <?php echo esc_html(get_the_date()); ?> &mdash; <?php the_author(); ?>
                </div>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <div class="spartan-featured-image">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="spartan-entry-content">
                <?php the_content(); ?>
                <?php
                wp_link_pages([
                    'before' => '<div class="spartan-pagination">',
                    'after'  => '</div>',
                ]);
                ?>
            </div>

            <footer class="spartan-entry-footer">
                <?php
                $spartan_categories = get_the_category_list(', ');
                if ($spartan_categories) {
                    printf(
                        '<span class="spartan-categories">%s %s</span>',
                        esc_html__('Categories:', 'spartan'),
                        wp_kses_post($spartan_categories)
                    );
                }

                $spartan_tags = get_the_tag_list('', ', ');
                if ($spartan_tags) {
                    printf(
                        ' <span class="spartan-tags">%s %s</span>',
                        esc_html__('Tags:', 'spartan'),
                        wp_kses_post($spartan_tags)
                    );
                }
                ?>
            </footer>
        </article>

        <?php
        the_post_navigation([
            'prev_text' => '&laquo; %title',
            'next_text' => '%title &raquo;',
        ]);
        ?>

        <?php
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>
    <?php endwhile; ?>
</main>
<?php

get_sidebar();
get_footer();
