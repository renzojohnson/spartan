<?php

declare(strict_types=1);

/**
 * Site header template.
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'spartan'); ?></a>

<header class="spartan-header" role="banner">
    <div class="spartan-container">
        <div class="spartan-site-branding">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php endif; ?>
            <div>
                <h1 class="spartan-site-title">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                </h1>
                <?php
                $spartan_description = get_bloginfo('description', 'display');
                if ($spartan_description) : ?>
                    <p class="spartan-site-description"><?php echo esc_html($spartan_description); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (has_nav_menu('primary')) : ?>
            <nav class="spartan-nav" role="navigation" aria-label="<?php esc_attr_e('Primary Menu', 'spartan'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'depth'          => 2,
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>
        <?php endif; ?>
    </div>
</header>

<div class="spartan-container">
    <div class="spartan-content-area">
