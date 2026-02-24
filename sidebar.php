<?php

declare(strict_types=1);

/**
 * Sidebar widget area.
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

if (! is_active_sidebar('sidebar-1')) {
    return;
}

?>
<aside class="spartan-sidebar" role="complementary" aria-label="<?php esc_attr_e('Sidebar', 'spartan'); ?>">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
