<?php
/*
Plugin Name: Product Filter Plugin
Description: Custom post type product with AJAX filtering and use page shortcode [product_filter]
Version: 1.0
Author: Bhavesh Jadav
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define('PFP_PATH', plugin_dir_path(__FILE__));
require_once PFP_PATH . 'includes/cpt.php';
require_once PFP_PATH . 'includes/meta-fields.php';
require_once PFP_PATH . 'includes/demo-data.php';
require_once PFP_PATH . 'includes/ajax-functions.php';

// Activation hook
function pfp_activate_plugin() {
	// Run the demo products insertion function if it exists
    if (function_exists('pfp_insert_demo_products')) {
        pfp_insert_demo_products();
    }
}
register_activation_hook(__FILE__, 'pfp_activate_plugin');

// Deactivation hook
function pfp_deactivate_plugin() {
    // Optional: delete demo products if you want
    $products = get_posts(array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'any'
    ));

    foreach ($products as $product) {
        wp_delete_post($product->ID, true);
    }
	
	delete_option('pfp_demo_inserted');
}
register_deactivation_hook(__FILE__, 'pfp_deactivate_plugin');

// Enqueue assets
function pfp_enqueue_assets() {
	
	// Bootstrap CSS
	wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' );
	
	// Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

	// custom CSS
    wp_enqueue_style('pfp-style', plugin_dir_url(__FILE__) . 'assets/css/styles.css');
    
	// custom script
	wp_enqueue_script('pfp-script', plugin_dir_url(__FILE__) . 'assets/js/scripts.js', array('jquery'), null, true);
	
	// jQuery UI CSS
    wp_enqueue_style( 'jquery-ui-css', 'https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css' );

    // jQuery & jQuery UI
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'jquery-ui-slider' );	

    wp_localize_script('pfp-script', 'pfp_ajax_obj', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'pfp_enqueue_assets');

// Shortcode
function pfp_display_products_shortcode() {
    ob_start();
    include PFP_PATH . 'includes/frontend-template.php';
    return ob_get_clean();
}
add_shortcode('product_filter', 'pfp_display_products_shortcode');

function pfp_custom_single_product_template($template) {
    if ( is_singular('product') ) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-product.php';
        if ( file_exists($plugin_template) ) {
            return $plugin_template;
        }
    }
    return $template;
}
add_filter('template_include', 'pfp_custom_single_product_template');
