(function ($) {
  $(document).ready(function () {
    function get_tour($params) {
      $container = $(".all-tours-list-container");
      $content = $container.find(".all-tours-list");
      $status = $container.find(".status");
      $status.text("Loading posts ...");
      $.ajax({
        async: false,
        url: "/wp-admin/admin-ajax.php",
        data: {
          action: "do_filter_tours",
          params: $params,
        },
        type: "POST",
        dataType: "json",

        success: function (data, textStatus, XMLHttpRequest) {
          if (data.status === 200) {
            $content.html(data.content);
            // fix hover eye when search
            const tourItemBtn1 =
              document.querySelectorAll(".tour-item-btn>div");
            const tourItemHover1 = document.querySelectorAll(
              ".tourList-slide-info-img-hover"
            );
            const popularTourSlide1 =
              document.querySelectorAll(".all-tours-item");

            function myViewFunction1(x1) {
              if (x1.matches) {
                // If media query matches
                let viewed = [];
                tourItemBtn1.forEach((item, index) => {
                  viewed[index] = false;
                  item.addEventListener("click", () => {
                    if (!viewed[index]) {
                      tourItemHover1[index].style.visibility = "visible";
                      tourItemHover1[index].style.opacity = "1";
                      viewed[index] = true;
                    } else {
                      tourItemHover1[index].style.visibility = "hidden";
                      tourItemHover1[index].style.opacity = "0";
                      viewed[index] = false;
                    }
                  });
                });
              } else {
                tourItemBtn1.forEach((item, index) => {
                  item.addEventListener("mouseenter", () => {
                    tourItemHover1[index].style.visibility = "visible";
                    tourItemHover1[index].style.opacity = "1";
                    popularTourSlide1[index].style.zIndex = "2";
                  });
                  item.addEventListener("mouseleave", () => {
                    tourItemHover1[index].style.visibility = "hidden";
                    tourItemHover1[index].style.opacity = "0";
                    popularTourSlide1[index].style.zIndex = "1";
                  });
                });
              }
            }

            // Create a MediaQueryList object
            var x1 = window.matchMedia("(max-width: 767px)");

            // Call listener function at run time
            myViewFunction1(x1);

            // Attach listener function on state changes
            x1.addEventListener("change", function () {
              myViewFunction1(x1);
            });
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

    function getContent($params) {
      $container = $(".northern-vietnam-overview");
      $title = $container.find(".section-title");
      $content = $container.find(".northern-vietnam-content");
      $status = $container.find(".status");
      $containerTitle = $(".child-page-banner-container");
      $titleBanner = $container.find(".child-page-banner-title");
      $status.text("Loading posts ...");
      $.ajax({
        async: false,
        url: "/wp-admin/admin-ajax.php",
        data: {
          action: "filterContent",
          params: $params,
        },
        type: "POST",
        dataType: "json",

        success: function (data, textStatus, XMLHttpRequest) {
          console.log(data);
          if (data.title == null && data.title == null) {
            $(".northern-vietnam-overview button").hide();
          } else {
            $(".northern-vietnam-overview .button-seemore").show();
            $title.html(data.title);
            $titleBanner.html(data.titleBanner);
            $content.html(data.content);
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

    $(document).ready(function () {
      var our_tour = $(
        ".banner-search-tour-input.our-tour-all .banner-search-tour-input-label"
      )
        .find("span")
        .text();
      var start = $(
        $(".banner-search-tour-input.start-all .banner-search-tour-input-label")
      )
        .find("span")
        .text();
      var number_day = $(
        ".banner-search-tour-input.number-day-all .banner-search-tour-input-label"
      )
        .find("span")
        .text();
      var level = $(
        ".banner-search-tour-input.level-all .banner-search-tour-input-label"
      )
        .find("span")
        .text();

      if (start == "Choose start city") {
        startValue = "";
      } else {
        startValue = start;
      }

      if (our_tour == "Choose Our Tour") {
        ourTourValue = "";
      } else {
        ourTourValue = our_tour;
      }
      if (number_day == "Number of days") {
        dayValue = "";
      } else {
        dayValue = number_day;
      }
      if (level == "Tour level") {
        levelValue = "";
      } else {
        levelValue = level;
      }
      $page = 1;
      let params = {
        page: $page,
        start: startValue,
        ourTour: ourTourValue,
        numberDay: dayValue,
        level: levelValue,
      };

      let content = {
        ourTour: ourTourValue,
      };
      getContent(content);
      get_tour(params);

      $(document).on(
        "click",
        ".all-tours .banner-search-tour-input-choose > li, #number-pages",
        function (event) {
          event.preventDefault();

          $this = $(this);

          var filteredItems = $(
            ".alltour-filter-selected .filter-left .filter-item"
          ).filter(function () {
            return $(this).css("display") === "block";
          });

          // Kiểm tra xem có phần tử nào được lọc hay không
          if (filteredItems.length > 0) {
            if ($(event.target).closest(".pagination a").length) {
              let clickedPagination = $(event.target).closest(".pagination a");
              $(".all-tours-list .pagination a").removeClass("current");
              clickedPagination.addClass("current");
              let page = clickedPagination.text();
              var ourTourValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="our_tour"] span'
              ).text();
              var startValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="start"] span'
              ).text();
              var dayValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="day"] span'
              ).text();
              var levelValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="level"] span'
              ).text();
              let params = {
                page: page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              getContent(content);
              get_tour(params);
            } else {
              var ourTourValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="our_tour"] span'
              ).text();
              var startValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="start"] span'
              ).text();
              var dayValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="day"] span'
              ).text();
              var levelValue = $(
                '.alltour-filter-selected .filter-left .filter-item[type="level"] span'
              ).text();
              $page = 1;
              let params = {
                page: $page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            }
          }
        }
      );

      $(document).on("click", "#sortby > li", function (event) {
        event.preventDefault();
        $this = $(this);

        var filteredItems = $(
          ".alltour-filter-selected .filter-left .filter-item"
        ).filter(function () {
          return $(this).css("display") === "block";
        });

        let tax = $(this).data("filter");
        let sort = $(this).data("sort");

        if (filteredItems.length > 0) {
          var ourTourValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="our_tour"] span'
          ).text();
          var startValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="start"] span'
          ).text();
          var dayValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="day"] span'
          ).text();
          var levelValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="level"] span'
          ).text();

          if (tax == "popular") {
            if ($(event.target).closest(".pagination a").length) {
              let clickedPagination = $(event.target).closest(".pagination a");
              $(".all-tours-list .pagination a").removeClass("current");
              clickedPagination.addClass("current");
              let page = clickedPagination.text();
              let params = {
                popular: tax,
                page: page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            } else {
              $page = 1;
              let params = {
                popular: tax,
                page: $page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            }
          } else {
            if ($(event.target).closest(".pagination a").length) {
              let clickedPagination = $(event.target).closest(".pagination a");
              $(".all-tours-list .pagination a").removeClass("current");
              clickedPagination.addClass("current");
              let page = clickedPagination.text();
              let params = {
                popular: tax,
                order: sort,
                page: page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            } else {
              $page = 1;
              let params = {
                tax: tax,
                order: sort,
                page: $page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            }
          }
        } else {
          if (tax == "popular") {
            if ($(event.target).closest(".pagination a").length) {
              let clickedPagination = $(event.target).closest(".pagination a");
              $(".all-tours-list .pagination a").removeClass("current");
              clickedPagination.addClass("current");
              let page = clickedPagination.text();
              let params = {
                popular: tax,
                page: page,
              };

              get_tour(params);
            } else {
              $page = 1;
              let params = {
                popular: tax,
                page: $page,
              };

              get_tour(params);
            }
          } else {
            if ($(event.target).closest(".pagination a").length) {
              let clickedPagination = $(event.target).closest(".pagination a");
              $(".all-tours-list .pagination a").removeClass("current");
              clickedPagination.addClass("current");
              let page = clickedPagination.text();
              let params = {
                popular: tax,
                order: sort,
                page: page,
              };

              get_tour(params);
            } else {
              $page = 1;
              let params = {
                tax: tax,
                order: sort,
                page: $page,
              };

              get_tour(params);
            }
          }
        }
      });

      $(document).on("click", ".pagination a", function (event) {
        event.preventDefault();
        $this = $(this);

        var filteredItems = $(
          ".alltour-filter-selected .filter-left .filter-item"
        ).filter(function () {
          return $(this).css("display") === "block";
        });

        var sort = $(
          ".alltour-filter-selected .filter-right .filter-right-wrapper span"
        );

        if (sort.length > 0 && filteredItems.length > 0) {
          let clickedPagination = $(event.target).closest(".pagination a");
          let page = clickedPagination.text();

          let tax = $("#sortby > li").data("filter");
          let sort = $("#sortby > li").data("sort");

          var ourTourValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="our_tour"] span'
          ).text();
          var startValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="start"] span'
          ).text();
          var dayValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="day"] span'
          ).text();
          var levelValue = $(
            '.alltour-filter-selected .filter-left .filter-item[type="level"] span'
          ).text();

          if (tax == "popular") {
            let params = {
              popular: tax,
              page: page,
              start: startValue,
              ourTour: ourTourValue,
              numberDay: dayValue,
              level: levelValue,
            };
            let content = {
              ourTour: ourTourValue,
            };
            console.log(content);
            getContent(content);
            get_tour(params);
          } else {
            let params = {
              popular: tax,
              order: sort,
              page: page,
              start: startValue,
              ourTour: ourTourValue,
              numberDay: dayValue,
              level: levelValue,
            };
            let content = {
              ourTour: ourTourValue,
            };
            console.log(content);
            getContent(content);
            get_tour(params);
          }
        } else {
          if (filteredItems.length > 0) {
            let clickedPagination = $(event.target).closest(".pagination a");
            let page = clickedPagination.text();

            var ourTourValue = $(
              '.alltour-filter-selected .filter-left .filter-item[type="our_tour"] span'
            ).text();
            var startValue = $(
              '.alltour-filter-selected .filter-left .filter-item[type="start"] span'
            ).text();
            var dayValue = $(
              '.alltour-filter-selected .filter-left .filter-item[type="day"] span'
            ).text();
            var levelValue = $(
              '.alltour-filter-selected .filter-left .filter-item[type="level"] span'
            ).text();
            let params = {
              page: page,
              start: startValue,
              ourTour: ourTourValue,
              numberDay: dayValue,
              level: levelValue,
            };
            let content = {
              ourTour: ourTourValue,
            };
            console.log(content);
            getContent(content);
            get_tour(params);
          } else {
            if ($(event.target).closest(".pagination a").length) {
              let clickedPagination = $(event.target).closest(".pagination a");
              $(".all-tours-list .pagination a").removeClass("current");
              clickedPagination.addClass("current");
              let page = clickedPagination.text();
              let params = {
                page: page,
              };
              get_tour(params);
            }
          }
        }
      });

      $(document).on(
        "click",
        ".alltour-filter-selected .filter-item .close, .pagination a, #sortby > li",
        function (e) {
          e.preventDefault();

          $this = $(this);

          if ($(e.target).closest(".pagination a").length) {
            let clickedPagination = $(event.target).closest(".pagination a");
            $(".all-tours-list .pagination a").removeClass("current");
            clickedPagination.addClass("current");
            let page = clickedPagination.text();
            let type = $(e.currentTarget).closest(".filter-item").attr("type");

            var filteredItems = $(
              ".alltour-filter-selected .filter-left .filter-item"
            ).filter(function () {
              return $(this).css("display") === "block";
            });

            if (filteredItems.length > 0) {
              var our_tour = $(
                ".banner-search-tour-input.our-tour-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var start = $(
                $(
                  ".banner-search-tour-input.start-all .banner-search-tour-input-label"
                )
              )
                .find("span")
                .text();
              var number_day = $(
                ".banner-search-tour-input.number-day-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var level = $(
                ".banner-search-tour-input.level-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();

              if (start == "Choose start city") {
                startValue = "";
              } else {
                startValue = start;
              }

              if (our_tour == "Choose Our Tour") {
                ourTourValue = "";
              } else {
                ourTourValue = our_tour;
              }
              if (number_day == "Number of days") {
                dayValue = "";
              } else {
                dayValue = number_day;
              }
              if (level == "Tour level") {
                levelValue = "";
              } else {
                levelValue = level;
              }
              $page = page;
              let params = {
                page: $page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            }
          } else if ($(e.target).closest("#sortby > li").length) {
            let tax = $(this).data("filter");
            let sort = $(this).data("sort");
            let type = $(e.currentTarget).closest(".filter-item").attr("type");
            var filteredItems = $(
              ".alltour-filter-selected .filter-left .filter-item"
            ).filter(function () {
              return $(this).css("display") === "block";
            });

            if (filteredItems.length > 0) {
              var our_tour = $(
                ".banner-search-tour-input.our-tour-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var start = $(
                $(
                  ".banner-search-tour-input.start-all .banner-search-tour-input-label"
                )
              )
                .find("span")
                .text();
              var number_day = $(
                ".banner-search-tour-input.number-day-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var level = $(
                ".banner-search-tour-input.level-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();

              if (start == "Choose start city") {
                startValue = "";
              } else {
                startValue = start;
              }

              if (our_tour == "Choose Our Tour") {
                ourTourValue = "";
              } else {
                ourTourValue = our_tour;
              }
              if (number_day == "Number of days") {
                dayValue = "";
              } else {
                dayValue = number_day;
              }
              if (level == "Tour level") {
                levelValue = "";
              } else {
                levelValue = level;
              }
              $page = 1;
              if (tax == "popular") {
                $page = 1;
                let params = {
                  popular: tax,
                  page: $page,
                  start: startValue,
                  ourTour: ourTourValue,
                  numberDay: dayValue,
                  level: levelValue,
                };
                let content = {
                  ourTour: ourTourValue,
                };
                console.log(content);
                getContent(content);
                get_tour(params);
              } else {
                $page = 1;
                let params = {
                  tax: tax,
                  order: sort,
                  page: $page,
                  start: startValue,
                  ourTour: ourTourValue,
                  numberDay: dayValue,
                  level: levelValue,
                };
                let content = {
                  ourTour: ourTourValue,
                };
                console.log(content);
                getContent(content);
                get_tour(params);
              }
            }
          } else if (
            $(e.target).closest(".pagination a").length &&
            $(e.target).closest("#sortby > li").length
          ) {
            let clickedPagination = $(event.target).closest(".pagination a");
            $(".all-tours-list .pagination a").removeClass("current");
            clickedPagination.addClass("current");
            let page = clickedPagination.text();
            let tax = $(this).data("filter");
            let sort = $(this).data("sort");

            var filteredItems = $(
              ".alltour-filter-selected .filter-left .filter-item"
            ).filter(function () {
              return $(this).css("display") === "block";
            });

            if (filteredItems.length > 0) {
              var our_tour = $(
                ".banner-search-tour-input.our-tour-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var start = $(
                $(
                  ".banner-search-tour-input.start-all .banner-search-tour-input-label"
                )
              )
                .find("span")
                .text();
              var number_day = $(
                ".banner-search-tour-input.number-day-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var level = $(
                ".banner-search-tour-input.level-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();

              if (start == "Choose start city") {
                startValue = "";
              } else {
                startValue = start;
              }

              if (our_tour == "Choose Our Tour") {
                ourTourValue = "";
              } else {
                ourTourValue = our_tour;
              }
              if (number_day == "Number of days") {
                dayValue = "";
              } else {
                dayValue = number_day;
              }
              if (level == "Tour level") {
                levelValue = "";
              } else {
                levelValue = level;
              }

              if (tax == "popular") {
                $page = 1;
                let params = {
                  popular: tax,
                  page: page,
                  start: startValue,
                  ourTour: ourTourValue,
                  numberDay: dayValue,
                  level: levelValue,
                };
                let content = {
                  ourTour: ourTourValue,
                };
                console.log(content);
                getContent(content);
                get_tour(params);
              } else {
                $page = 1;
                let params = {
                  tax: tax,
                  order: sort,
                  page: $page,
                  start: startValue,
                  ourTour: ourTourValue,
                  numberDay: dayValue,
                  level: levelValue,
                };
                let content = {
                  ourTour: ourTourValue,
                };
                console.log(content);
                getContent(content);
                get_tour(params);
              }
            }
          } else {
            let type = $(e.currentTarget).closest(".filter-item").attr("type");

            if (type == "day") {
              $(
                ".banner-search-tour-input.number-day-all .banner-search-tour-input-label"
              )
                .find("span")
                .text("");
            } else if (type == "level") {
              $(
                ".banner-search-tour-input.level-all .banner-search-tour-input-label"
              )
                .find("span")
                .text("");
            } else if (type == "start") {
              $(
                ".banner-search-tour-input.start-all .banner-search-tour-input-label"
              )
                .find("span")
                .text("");
            } else {
              $(
                ".banner-search-tour-input.our-tour-all .banner-search-tour-input-label"
              )
                .find("span")
                .text("");
            }

            var filteredItems = $(
              ".alltour-filter-selected .filter-left .filter-item"
            ).filter(function () {
              return $(this).css("display") === "block";
            });

            if (filteredItems.length > 0) {
              var our_tour = $(
                ".banner-search-tour-input.our-tour-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var start = $(
                $(
                  ".banner-search-tour-input.start-all .banner-search-tour-input-label"
                )
              )
                .find("span")
                .text();
              var number_day = $(
                ".banner-search-tour-input.number-day-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();
              var level = $(
                ".banner-search-tour-input.level-all .banner-search-tour-input-label"
              )
                .find("span")
                .text();

              if (start == "Choose start city") {
                startValue = "";
              } else {
                startValue = start;
              }

              if (our_tour == "Choose Our Tour") {
                ourTourValue = "";
              } else {
                ourTourValue = our_tour;
              }
              if (number_day == "Number of days") {
                dayValue = "";
              } else {
                dayValue = number_day;
              }
              if (level == "Tour level") {
                levelValue = "";
              } else {
                levelValue = level;
              }

              $page = 1;
              let params = {
                page: $page,
                start: startValue,
                ourTour: ourTourValue,
                numberDay: dayValue,
                level: levelValue,
              };
              let content = {
                ourTour: ourTourValue,
              };
              console.log(content);
              getContent(content);
              get_tour(params);
            }
          }
        }
      );
    });
  });
})(jQuery);
