<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

function pfp_insert_demo_products() {
    if (get_option('pfp_demo_inserted')) return;

    for ($i = 1; $i <= 15; $i++) {
        $post_id = wp_insert_post(array(
            'post_title' => "Demo Product $i",
            'post_type' => 'product',
            'post_status' => 'publish',
            'post_content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In cursus sem orci. Fusce tincidunt, orci quis euismod gravida, lorem magna vulputate tortor, at facilisis nibh urna ut quam. Donec neque enim, pulvinar ac dui vitae, interdum dapibus orci. Quisque vulputate erat sit amet tortor porta suscipit. Duis faucibus elit pulvinar dolor vestibulum suscipit. Mauris convallis quis turpis ac ultrices. Interdum et malesuada fames ac ante ipsum primis in faucibus. Vestibulum tincidunt et ante eget vestibulum.'
		));

        update_post_meta($post_id, 'pfp_price', rand(10, 200));
        update_post_meta($post_id, 'pfp_rating', rand(1, 5));
        update_post_meta($post_id, 'pfp_stock', (rand(0, 1) ? 'in' : 'out'));
    }

    update_option('pfp_demo_inserted', 1);
}
register_activation_hook(__FILE__, 'pfp_insert_demo_products');
