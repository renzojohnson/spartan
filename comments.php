<?php

declare(strict_types=1);

/**
 * Comments template.
 *
 * @package Spartan
 */

defined('ABSPATH') || exit;

if (post_password_required()) {
    return;
}

?>
<div id="comments" class="spartan-comments">
    <?php if (have_comments()) : ?>
        <h2>
            <?php
            $spartan_comment_count = get_comments_number();
            printf(
                /* translators: 1: comment count, 2: post title */
                esc_html(_nx(
                    '%1$s comment on &ldquo;%2$s&rdquo;',
                    '%1$s comments on &ldquo;%2$s&rdquo;',
                    $spartan_comment_count,
                    'comments title',
                    'spartan'
                )),
                esc_html(number_format_i18n($spartan_comment_count)),
                esc_html(get_the_title())
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments([
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 40,
            ]);
            ?>
        </ol>

        <?php
        the_comments_navigation([
            'prev_text' => esc_html__('&laquo; Older comments', 'spartan'),
            'next_text' => esc_html__('Newer comments &raquo;', 'spartan'),
        ]);
        ?>
    <?php endif; ?>

    <?php comment_form(); ?>
</div>
