<?php

declare(strict_types=1);

/**
 * Static page template.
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
            </header>
            <div class="spartan-entry-content">
                <?php the_content(); ?>
                <?php
                wp_link_pages([
                    'before' => '<div class="spartan-pagination">',
                    'after'  => '</div>',
                ]);
                ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php

get_sidebar();
get_footer();
