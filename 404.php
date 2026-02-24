<?php

declare(strict_types=1);

/**
 * 404 page template.
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

get_header();

?>
<main id="primary" class="spartan-main" role="main">
    <div class="spartan-404">
        <h1>404</h1>
        <p><?php esc_html_e('The page you are looking for does not exist.', 'spartan'); ?></p>
        <?php get_search_form(); ?>
    </div>
</main>
<?php

get_footer();
