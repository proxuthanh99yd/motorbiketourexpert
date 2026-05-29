(function ($) {
  $doc = $(document);

  // Function to get URL parameter by name
  function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
  }

  $doc.ready(function () {
    /**
     * Retrieve posts
     */
    function get_posts($params) {
      $container = $("#container-async");
      $content = $container.find("#blog-post");
      $status = $container.find(".status");
      $status.text("Loading posts ...");
      
      $.ajax({
        url: '/wp-admin/admin-ajax.php',
        data: {
          action: "do_filter_posts",
          params: $params,
        },
        type: "POST",
        dataType: "json",
        beforeSend: function () {
          const loadingBlog = document.querySelector("#blog-post .loader");
          if (loadingBlog) {
            loadingBlog.classList.add("active");
          }
        },
        success: function (data, textStatus, XMLHttpRequest) {
          if (data.status === 200) {
            document
              .querySelector("#blog-post .loader")
              .classList.remove("active");
            $content.html(data.content);
          } else if (data.status === 201) {
            $content.html(data.message);
          } else {
            $status.html(data.message);
          }
        },
        error: function (MLHttpRequest, textStatus, errorThrown) {
          $status.html(textStatus);
        },
        complete: function (data, textStatus) {
          msg = textStatus;

          if (textStatus === "success") {
            msg = data.responseJSON.found;
          }

          $status.text("Posts found: " + msg);
        },
      });
    }

    /**
     * Bind get_posts to tag cloud and navigation
     */
    $("#container-async").on(
      "click",
      "a[data-filter], .pagination span",
      function (event) {
        if (event.preventDefault) {
          event.preventDefault();
        }

        $this = $(this);
        /**
         * Set filter active
         */
        if ($this.data("filter")) {
          $(".maybe-ydk-category-item a").removeClass("active");
          $this.addClass("active");
          $page = $this.data("page");

          $params = {
            page: $page,
            tax: $this.data("filter"),
            term: $this.data("term"),
            qty: $this.closest("#container-async").data("paged"),
          };

          // Run query
          get_posts($params);
        } else {
          /**
           * Pagination
           */
//           $page = parseInt($this.attr("href").replace(/\D/g, ""));
	      $page = parseInt($(this).data('page'));
          $current = $("#container-async .maybe-ydk-category-list .active a");
          var tax_pani = $current.attr("data-filter");
          var term_pani = $current.attr("data-term");
          var qty_pani = $current.closest("#container-async").data("paged");
          $this = $(".nav-filter .active a");

          $params = {
            page: $page,
            tax: tax_pani,
            term: term_pani,
            qty: qty_pani,
          };
          get_posts($params);
        }
      }
    );

    // Get the 'term' parameter from the URL and trigger the get_posts function if it exists
    var term = getUrlParameter('term');
    if (term) {
      var $params = {
        page: 1, // Default to the first page
        tax: 'post-category', // Replace with your actual taxonomy name
        term: term,
        qty: $("#container-async").data("paged"),
      };
      get_posts($params);
    }

    // $('a[data-term="all-terms"]').trigger("click");
  });
})(jQuery);
