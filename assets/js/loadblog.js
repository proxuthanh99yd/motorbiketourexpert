(function ($) {
  $(document).ready(function () {
	  function loadPosts() {
		  $.ajax({
			type: "POST",
			url:  window.ajaxUrl,
			data: {
			  action: "filter_ajax",
			  category: category,
			  slug: slug,
			  page: page,
			},

			success: function (result) {
			  $("#blog-post .maybe-ydk-list").html(result); 
				
			},
		  });
	  }
	  loadPosts();
	  // get by category
		$(document).on("click", ".maybe-ydk-category-item > a", function (e) {
		  e.preventDefault();
			var category = $(this).attr("data-categoy");
			var slug = $(this).attr("data-slug");
			var page = 1;
			loadPosts();
		});
	  // get pagination
	  $(document).on("click", ".all-blogs-pagination . fz-pagination > a", function (e) {
		   e.preventDefault();
		  var page = $(this).text();
		  loadPosts();
	  });
	  
  });
})(jQuery);