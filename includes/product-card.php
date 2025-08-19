<div class="product-card">
  <div class="product-image">
    <?php if (has_post_thumbnail()) : ?>
      <a href="<?php echo get_permalink( $post_id ); ?>"><?php the_post_thumbnail('medium'); ?></a>
    <?php else : ?>
      <a href="<?php echo get_permalink( $post_id ); ?>"><img class="card-img-top" src="<?php echo plugin_dir_url(__DIR__) . 'assets/img/placeholder.png'; ?>" alt="No image" /></a>
    <?php endif; ?>
  </div>

  <div class="product-title mt-3">
    <h5 class="card-title"><?php the_title(); ?></h5>
  </div>

  <div class="product-price">
    <p class="card-text">$<?php echo get_post_meta(get_the_ID(), 'pfp_price', true); ?></p>
  </div>

  <div class="product-rating">
    <p class="card-text">
		<?php if(get_post_meta(get_the_ID(), 'pfp_rating', true) == 5){ ?>
			<i class="fa-solid fa-star"></i> 
			<i class="fa-solid fa-star"></i>
			<i class="fa-solid fa-star"></i>
			<i class="fa-solid fa-star"></i>
			<i class="fa-solid fa-star"></i>			
		<?php } ?>
		<?php if(get_post_meta(get_the_ID(), 'pfp_rating', true) == 4){ ?>
			<i class="fa-solid fa-star"></i> 
			<i class="fa-solid fa-star"></i>
			<i class="fa-solid fa-star"></i>
			<i class="fa-solid fa-star"></i>			
		<?php } ?>
		<?php if(get_post_meta(get_the_ID(), 'pfp_rating', true) == 3){ ?>
			<i class="fa-solid fa-star"></i> 
			<i class="fa-solid fa-star"></i>
			<i class="fa-solid fa-star"></i>			
		<?php } ?>
		<?php if(get_post_meta(get_the_ID(), 'pfp_rating', true) == 2){ ?>
			<i class="fa-solid fa-star"></i> 
			<i class="fa-solid fa-star"></i>			
		<?php } ?>
		<?php if(get_post_meta(get_the_ID(), 'pfp_rating', true) == 1){ ?>
			<i class="fa-solid fa-star"></i> 		
		<?php } ?>
	</p>	
  </div>

  <div class="product-stock">
    <p class="card-text text-muted">
		<?php 
		  $stock_status = get_post_meta(get_the_ID(), 'pfp_stock', true);
		  if ( $stock_status === 'in' ) {
			echo '<span class="badge bg-success">In Stock</span>';
		  } else {
			echo '<span class="badge bg-danger">Out of Stock</span>';
		  }
		?>
    </p>	
  </div>
</div>
