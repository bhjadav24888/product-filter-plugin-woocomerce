<?php
function custom_product_post_type() {
    $labels = array(
        'name'               => 'Products',
        'singular_name'      => 'Product',
        'menu_name'          => 'Products',
        'name_admin_bar'     => 'Product',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product',
        'new_item'           => 'New Product',
        'edit_item'          => 'Edit Product',
        'view_item'          => 'View Product',
        'all_items'          => 'All Products',
        'search_items'       => 'Search Products',
        'parent_item_colon'  => 'Parent Products:',
        'not_found'          => 'No products found.',
        'not_found_in_trash' => 'No products found in Trash.'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'show_in_menu'       => true,
		'show_in_rest'       => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-cart',
        'supports'           => array('title', 'editor', 'thumbnail'),
    );

    register_post_type('product', $args);
}
add_action('init', 'custom_product_post_type');

function pfp_add_product_meta_boxes() {
    add_meta_box('pfp_product_meta', 'Product Details', 'pfp_product_meta_callback', 'product');
}
add_action('add_meta_boxes', 'pfp_add_product_meta_boxes');

function pfp_product_meta_callback($post) {
    $price = get_post_meta($post->ID, 'pfp_price', true);
    $rating = get_post_meta($post->ID, 'pfp_rating', true);
    $stock = get_post_meta($post->ID, 'pfp_stock', true);
    ?>
    <p>
        <label>Price: </label>
        <input type="text" name="pfp_price" value="<?php echo esc_attr($price); ?>" />
    </p>
    <p>
        <label>Rating: </label>
        <input type="number" name="pfp_rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5" />
    </p>
    <p>
        <label>Stock: </label>
        <label><input type="radio" name="pfp_stock" value="in" <?php checked($stock, 'in'); ?> /> In Stock</label>
        <label><input type="radio" name="pfp_stock" value="out" <?php checked($stock, 'out'); ?> /> Out of Stock</label>
    </p>
    <?php
}

function pfp_save_product_meta($post_id) {
    if (isset($_POST['pfp_price'])) {
        update_post_meta($post_id, 'pfp_price', sanitize_text_field($_POST['pfp_price']));
        update_post_meta($post_id, 'pfp_rating', intval($_POST['pfp_rating']));
        update_post_meta($post_id, 'pfp_stock', sanitize_text_field($_POST['pfp_stock']));
    }
}
add_action('save_post', 'pfp_save_product_meta');

// Add new columns
function custom_product_columns($columns) {
    $columns['price'] = __('Price', 'textdomain');
    $columns['star_rating'] = __('Rating', 'textdomain');
    return $columns;
}
add_filter('manage_edit-product_columns', 'custom_product_columns');

// Show data in the new columns
function custom_product_column_content($column, $post_id) {
    if ($column == 'price') {
        $price = get_post_meta($post_id, 'pfp_price', true);
        echo $price ? '$' . esc_html($price) : '—';
    }

    if ($column == 'star_rating') {
        $rating = get_post_meta($post_id, 'pfp_rating', true); // your custom field key
        $rating = $rating ? intval($rating) : 0;

        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                echo '<i class="fas fa-star" style="color: #FFC107;"></i>';
            } else {
                echo '<i class="far fa-star" style="color: #CCC;"></i>';
            }
        }
    }
}
add_action('manage_product_posts_custom_column', 'custom_product_column_content', 10, 2);

function load_fontawesome_admin() {
    wp_enqueue_style('font-awesome-admin', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
}
add_action('admin_enqueue_scripts', 'load_fontawesome_admin');

