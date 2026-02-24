<?php

declare(strict_types=1);

namespace Spartan;

/**
 * Main theme class.
 *
 * @package Spartan
 * @author  Renzo Johnson
 * @link    https://renzojohnson.com
 */
final class Theme
{
    public function __construct()
    {
        add_action('after_setup_theme', [$this, 'setup']);
        add_action('widgets_init', [$this, 'registerWidgets']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    public function setup(): void
    {
        load_theme_textdomain('spartan', SPARTAN_DIR . '/languages');

        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('automatic-feed-links');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
            'navigation-widgets',
        ]);
        add_theme_support('custom-logo', [
            'height'      => 50,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ]);
        add_theme_support('responsive-embeds');
        add_theme_support('wp-block-styles');
        add_theme_support('align-wide');
        add_theme_support('editor-styles');

        register_nav_menus([
            'primary' => esc_html__('Primary Menu', 'spartan'),
            'footer'  => esc_html__('Footer Menu', 'spartan'),
        ]);

        $GLOBALS['content_width'] = 800;
    }

    public function registerWidgets(): void
    {
        register_sidebar([
            'name'          => esc_html__('Sidebar', 'spartan'),
            'id'            => 'sidebar-1',
            'description'   => esc_html__('Main sidebar widget area.', 'spartan'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ]);
    }

    public function enqueueAssets(): void
    {
        wp_enqueue_style(
            'spartan-style',
            get_stylesheet_uri(),
            [],
            SPARTAN_VERSION
        );
    }
}
