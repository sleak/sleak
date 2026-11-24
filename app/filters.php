<?php

namespace App;

use Sleak\Support\AttributeFactory;

if (! function_exists('add_action')) {
    return;
}

/**
 * Filter body attributes.
 */

add_action('body_attributes', function($attr) {
    $attributes = new AttributeFactory();

    if (gettype($attr) === 'object') {
        $attr = $attr->toArray();
    }

    if ($attr) {
        foreach ($attr as $key => $att) {
            $attributes->add($key, $att);
        }
    }

    $attributes->add('class', implode(' ', get_body_class()));
    $attributes->add('data-scroll-offset', '100');
    $attributes->add('x-data', '{}');

    return $attributes;
}, PHP_INT_MAX, 1);

/**
 * Filter body classes.
 */
add_filter('body_class', function ($classes) {
    if (wp_doing_ajax()) {
        return $classes;
    }

    $allowed = [
        'home',
        'page',
        'single',
        'archive',
        'blog',
        'device-supports-hover',
        'dark',
    ];

    $classes = array_map('trim', array_map(function ($class) use ($allowed) {
        if (in_array($class, $allowed)) {
            return $class;
        }

        return false;
    }, $classes));

    return array_filter(array_unique($classes));
}, PHP_INT_MAX, 1);

/**
 * Add "read more" link to blog posts and so on, excerpts.
 */
add_filter('excerpt_more', function () {
    return '&hellip;';
}, 10);

/**
 * Simply remove anything that looks like an archive title prefix ("Archive:", "Category:", "Taxonomy:").
 */
add_filter('get_the_archive_title', function ($title) {
    return preg_replace('/^\w+: /', '', $title);
});

/**
 * Add type="module" attribute to app and admin scripts.
 */
add_filter('script_loader_tag', function ($tag, $handle) {
    if (in_array($handle, ['app-js', 'admin-js', 'editor-js', 'editor-iframe-js'], true)) {
        return str_replace(' src', ' type="module" src', $tag);
    }
    
    return $tag;
}, 10, 2);


/**
 * Disable loading attribute on images.
 */
add_filter('wp_img_tag_add_auto_sizes', '__return_false');