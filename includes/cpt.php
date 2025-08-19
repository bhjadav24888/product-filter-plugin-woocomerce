<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

function pfp_register_product_post_type() {
    $args = array(
        'label' => 'Products',
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
    );
    register_post_type('product', $args);
}
add_action('init', 'pfp_register_product_post_type');
