<?php
// Enable featured images
add_theme_support('post-thumbnails');

// Enable navigation menus
function assignmentone_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'assignmentone'),
    ));
}
add_action('after_setup_theme', 'assignmentone_setup');
