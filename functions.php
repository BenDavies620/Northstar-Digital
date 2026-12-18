<?php

function northstar_theme_setup() {

    // Enable WordPress features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');

    // Enable HTML5 markup
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ]);

    // Register navigation menus
    register_nav_menus([
        'primary' => 'Primary Menu',
        'footer' => 'Footer Menu'
    ]);

}

add_action('after_setup_theme', 'northstar_theme_setup');

function northstar_enqueue_assets() {

    // Load the main stylesheet
    wp_enqueue_style(
        'northstar-style',
        get_stylesheet_uri(),
        [],
        '1.0'
    );

    // Load the main JavaScript file
    wp_enqueue_script(
        'northstar-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        [
            'strategy' => 'defer'
        ]
    );

}

add_action('wp_enqueue_scripts', 'northstar_enqueue_assets');