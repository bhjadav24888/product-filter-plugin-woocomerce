<div class="product-filter-container container my-4">
  <div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3 border-end pe-3">
      <h4>Filtering By</h4>
      <!-- Price Range -->
      <div class="mb-4">
        <label class="form-label"><b>Price:</b></label>
        <div id="price-range" class="mb-2"></div>
        <p><span id="price-range-value" class="fw-bold"></span></p>
        <input type="hidden" id="price_min" value="0">
        <input type="hidden" id="price_max" value="500">
      </div>
      <!-- Rating Filter -->
      <div class="mb-4">
        <label class="form-label"><b>Rating:</b></label>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="rating[]" value="5" id="rating5">
          <label class="form-check-label" for="rating5"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></label>
        </div>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="rating[]" value="4" id="rating4">
          <label class="form-check-label" for="rating4"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></label>
        </div>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="rating[]" value="3" id="rating3">
          <label class="form-check-label" for="rating3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></label>
        </div>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="rating[]" value="2" id="rating2">
          <label class="form-check-label" for="rating2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></label>
        </div>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="rating[]" value="1" id="rating1">
          <label class="form-check-label" for="rating1"><i class="fa-solid fa-star"></i></label>
        </div>
      </div>

      <!-- Stock Filter -->
      <div class="mb-4">
        <label class="form-label"><b>Stock:</b></label>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="stock[]" value="in" id="stockIn">
          <label class="form-check-label badge bg-success" for="stockIn">In Stock</label>
        </div>
        <div class="form-check">
          <input class="form-check-input filter-control" type="checkbox" name="stock[]" value="out" id="stockOut">
          <label class="form-check-label badge bg-danger" for="stockOut">Out of Stock</label>
        </div>
      </div>
      <!-- Filter Button -->
      <button id="filter-btn" class="btn btn-secondary w-100">Filter</button>
    </div>

    <!-- Product Listing Area -->
    <div class="col-md-9 ps-4">
	  <div class="d-flex justify-content-between align-items-center mb-3">
		<h3 class="m-0">Products</h3>
		<div class="input-group w-50">
		  <input type="text" id="keyword" class="form-control me-2" placeholder="Search products...">
		  <button id="search-btn" class="btn btn-secondary">Search</button>
		</div>
	</div>  
    <hr>
      <!-- Product Grid -->
      <div id="product-list" class="row">
        <!-- AJAX-loaded product cards go here -->
      </div>
      <!-- Pagination / Load More 
      <div class="text-center mt-4">
        <button id="load-more-btn" class="btn btn-secondary d-none">Load More</button>
        <p id="end-message" class="text-muted mt-2 hidden"></p>
      </div>
	  -->
    </div>
  </div>
</div>
