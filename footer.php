<?php

declare(strict_types=1);

/**
 * Site footer template.
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

?>
    </div><!-- .spartan-content-area -->
</div><!-- .spartan-container -->

<footer class="spartan-footer" role="contentinfo">
    <div class="spartan-container">
        <p>&copy; <?php echo esc_html((string) date('Y')); ?> <?php bloginfo('name'); ?></p>
        <?php if (has_nav_menu('footer')) : ?>
            <nav class="spartan-footer-nav" aria-label="<?php esc_attr_e('Footer Menu', 'spartan'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>
        <?php endif; ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
