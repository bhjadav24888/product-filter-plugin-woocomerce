jQuery(document).ready(function($) {
	var currentPage = 1;

    function loadProducts(page = 1, append = false) {
		currentPage = page;
        var data = {
            action: 'pfp_filter_products',
            keyword: $('#keyword').val(),
            price_min: $('#price_min').val(),
            price_max: $('#price_max').val(),
            rating: $('input[name="rating[]"]:checked').map(function(){ return this.value; }).get(),
            stock: $('input[name="stock[]"]:checked').map(function(){ return this.value; }).get(),
            page: page
        };

        // Show loading
        $('#product-list').html('<div class="loading">Loading...</div>');

        $.post(pfp_ajax_obj.ajax_url, data, function(response) {
            $('#product-list').html(response);
		    // Update URL without reload
            //history.pushState(null, '', '?page=' + page);
        });
    }

    $("#price-range").slider({
        range: true,
        min: 0,
        max: 1000,
        values: [0, 1000],
        slide: function (event, ui) {
            $("#price-range-value").text("$" + ui.values[0] + " - $" + ui.values[1]);
            $("#price_min").val(ui.values[0]);
            $("#price_max").val(ui.values[1]);
        },
        stop: function () {
            $(".filter-control").trigger("change");
        }
    });

    $('#filter-btn').on('click', function() {
        currentPage = 1;
        loadProducts(1, false); // 👈 false = replace mode
    });
	
	$('#search-btn').on('click', function() {
		currentPage = 1;
		$('#product-list').html('');
		loadProducts(1, false);
	});
	
	// Pagination click
    $(document).on('click', '.pagination-link', function(e) {
        e.preventDefault();
        var nextPage = $(this).data('page');
		$("#cust_pre_page").attr('data-page', nextPage - 1);
		$("#cust_next_page").attr('data-page', nextPage + 1);
        loadProducts(nextPage);
    });

    // Initial load
    //var urlParams = new URLSearchParams(window.location.search);
    //var initialPage = urlParams.get('page') ? parseInt(urlParams.get('page')) : 1;
    //loadProducts(initialPage);
	
    $("#price-range-value").text("$0 - $1000");

    // Initial load
    loadProducts();
});
