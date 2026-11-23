<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Clean up
    |--------------------------------------------------------------------------
    |
    | Removes unnecessary link tags, inline CSS and JS from emoji support,
    | recent comments, galleries, and self-closing tags. obscurity suppresses
    | WordPress-related information. clean-html5-markup rewrites markup.
    | The remaining flags turn off emojis, block library CSS, extra RSS
    | feeds, recent comments CSS, and gallery CSS.
    |
    */

    'clean-up' => [
        'enabled' => true,
        'obscurity' => true,
        'clean-html5-markup' => false,
        'disable-emojis' => true,
        'disable-gutenberg-block-css' => false,
        'disable-extra-rss' => true,
        'disable-recent-comments-css' => true,
        'disable-gallery-css' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Relative URLs
    |--------------------------------------------------------------------------
    |
    | Converts absolute URLs to relative URLs within the hooks listed below.
    |
    */

    'relative-urls' => [
        'enabled' => false,
        'hooks' => [
            'bloginfo_url',
            'the_permalink',
            'wp_list_pages',
            'wp_list_categories',
            'wp_get_attachment_url',
            'the_content_more_link',
            'the_tags',
            'get_pagenum_link',
            'get_comment_link',
            'month_link',
            'day_link',
            'year_link',
            'term_link',
            'the_author_posts_link',
            'script_loader_src',
            'style_loader_src',
            'theme_file_uri',
            'parent_theme_file_uri',
        ],
    ],
];
