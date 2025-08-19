<?php get_header(); ?>

<div class="container my-5">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <div class="row">
    <div class="col-md-6">
      <?php if ( has_post_thumbnail() ) : ?>
        <img src="<?php the_post_thumbnail_url('large'); ?>" class="img-fluid rounded">
      <?php else : ?>
        <img class="card-img-top img-fluid rounded" src="<?php echo plugin_dir_url(__DIR__) . 'assets/img/placeholder.png'; ?>" alt="No image" />
      <?php endif; ?>
    </div>

    <div class="col-md-6">
      <h1><?php the_title(); ?></h1>
      <p><?php the_content(); ?></p>

      <h4 class="text-primary">$<?php echo get_post_meta( get_the_ID(), 'pfp_price', true ); ?></h4>
      <p>Rating: 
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
	  <p>Status: 
        <?php if (get_post_meta( get_the_ID(), 'pfp_stock', true ) == 'in') : ?>
          <span class="badge bg-success">In Stock</span>
        <?php else : ?>
          <span class="badge bg-danger">Out of Stock</span>
        <?php endif; ?>
      </p>

      <a href="javascript:window.history.back();" class="btn btn-secondary mt-3">Back to Products</a>
    </div>
  </div>

  <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>
