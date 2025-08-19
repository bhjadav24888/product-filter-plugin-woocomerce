<?php
add_action('wp_ajax_pfp_filter_products', 'pfp_filter_products_callback');
add_action('wp_ajax_nopriv_pfp_filter_products', 'pfp_filter_products_callback');

function pfp_filter_products_callback() {
	
	$paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
	
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 6,
        'paged' => $paged,
		'orderby' => 'ID', // 👈 order by date
		'order' => 'DESC', // 👈 descending
    );

    // Keyword search
    if (!empty($_POST['keyword'])) {
        $args['s'] = sanitize_text_field($_POST['keyword']);
    }

    // Meta query for price, rating, stock
    $meta_query = array('relation' => 'AND');

    if (!empty($_POST['price_min']) || !empty($_POST['price_max'])) {
        $meta_query[] = array(
            'key' => 'pfp_price',
            'value' => array($_POST['price_min'], $_POST['price_max']),
            'type' => 'NUMERIC',
            'compare' => 'BETWEEN'
        );
    }

    if (!empty($_POST['rating'])) {
        $meta_query[] = array(
            'key' => 'pfp_rating',
            'value' => $_POST['rating'],
            'compare' => 'IN'
        );
    }

    if (!empty($_POST['stock'])) {
        $meta_query[] = array(
            'key' => 'pfp_stock',
            'value' => $_POST['stock'],
            'compare' => 'IN'
        );
    }

    if (count($meta_query) > 1) $args['meta_query'] = $meta_query;

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            include PFP_PATH . 'includes/product-card.php';
        endwhile;
		// check if there's a next page
		if ($query->max_num_pages >= $paged) {
			echo '<div class="pagination justify-content-center" style="display:none;">
				<a href="#" class="pagination-link btn btn-secondary" data-page="'.($paged+1).'">Load More</a>
			 </div>';
		?>	
			<nav aria-label="Page navigation example">
		<ul class="pagination justify-content-center mt-4">
		<?php 
		  $current_page = $paged;
		  $total_pages = $query->max_num_pages;
		  // ✅ get current page from POST
		   $current_page = isset($_POST['page']) ? intval($_POST['page']) : 1;
		
			if ($total_pages > 1) {	
				// Prev button
				if ($current_page > 1) {
					echo '<li class="page-item"><a href="?page='.($current_page - 1).'" id="cust_pre_page" class="page-link pagination-link text-dark border-secondary" data-page="' . ($current_page - 1) . '">&laquo; Prev</a></li>';
				}
				// Numbered page links
				for ($i = 1; $i <= $total_pages; $i++) {
					$active_class = ($i == $current_page) ? 'active bg-secondary' : '';
					echo '<li class="page-item"><a href="?page='.$i.'" class="page-link pagination-link text-dark border-secondary' . $active_class . '" data-page="' . $i . '">' . $i . '</a></li>';
				}
				// Next button
				if ($current_page < $total_pages) {
					echo '<li class="page-item"><a href="?page=3" id="cust_next_page" class="page-link pagination-link text-dark border-secondary" data-page="' . ($current_page + 1) . '">Next &raquo;</a></li>';
				}
			}
			?>
		  </ul>
		</nav>
		<?php
		} else {
			echo '<p class="no-more-products d-none">All products loaded.</p>';
		}
	else :
        echo '<p>No products found.</p>';
    endif;
    wp_reset_postdata();

    $response = ob_get_clean();
    echo $response;
    wp_die();
}

