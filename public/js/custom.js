jQuery( document ).ready(function( $ ) {
	"use strict";    
        $(function() {
            $( "#tabs" ).tabs();
        });

        // Page loading animation
        $("#preloader").animate({
            'opacity': '0'
        }, 600, function(){
            setTimeout(function(){
                $("#preloader").css("visibility", "hidden").fadeOut();
            }, 300);
        });
        

        $(window).scroll(function() {
          var scroll = $(window).scrollTop();
          var box = $('.header-text').height();
          var header = $('header').height();

          if (scroll >= box - header) {
            $("header").addClass("background-header");
          } else {
            $("header").removeClass("background-header");
          }
        });
        if ($('.owl-clients').length) {
            $('.owl-clients').owlCarousel({
                loop: true,
                nav: false,
                dots: true,
                items: 1,
                margin: 30,
                autoplay: false,
                smartSpeed: 700,
                autoplayTimeout: 6000,
                responsive: {
                    0: {
                        items: 1,
                        margin: 0
                    },
                    460: {
                        items: 1,
                        margin: 0
                    },
                    576: {
                        items: 3,
                        margin: 20
                    },
                    992: {
                        items: 5,
                        margin: 30
                    }
                }
            });
        }
		if ($('.owl-testimonials').length) {
            $('.owl-testimonials').owlCarousel({
                loop: true,
                nav: false,
                dots: true,
                items: 1,
                margin: 30,
                autoplay: false,
                smartSpeed: 700,
                autoplayTimeout: 6000,
                responsive: {
                    0: {
                        items: 1,
                        margin: 0
                    },
                    460: {
                        items: 1,
                        margin: 0
                    },
                    576: {
                        items: 2,
                        margin: 20
                    },
                    992: {
                        items: 2,
                        margin: 30
                    }
                }
            });
        }
        if ($('.owl-banner').length) {
            $('.owl-banner').owlCarousel({
                loop: true,
                nav: false,
                dots: true,
                items: 1,
                margin: 0,
                autoplay: false,
                smartSpeed: 700,
                autoplayTimeout: 6000,
                responsive: {
                    0: {
                        items: 1,
                        margin: 0
                    },
                    460: {
                        items: 1,
                        margin: 0
                    },
                    576: {
                        items: 1,
                        margin: 20
                    },
                    992: {
                        items: 1,
                        margin: 30
                    }
                }
            });
        }

        $(".Modern-Slider").slick({
            autoplay:true,
            autoplaySpeed:10000,
            speed:600,
            slidesToShow:1,
            slidesToScroll:1,
            pauseOnHover:false,
            dots:true,
            pauseOnDotsHover:true,
            cssEase:'linear',
           // fade:true,
            draggable:false,
            prevArrow:'<button class="PrevArrow"></button>',
            nextArrow:'<button class="NextArrow"></button>', 
        });

        $('.filters ul li').click(function(){
        $('.filters ul li').removeClass('active');
        $(this).addClass('active');
          
          var data = $(this).attr('data-filter');
          $grid.isotope({
            filter: data
          })
        });

        var $grid = $(".grid").isotope({
          itemSelector: ".all",
          percentPosition: true,
          masonry: {
            columnWidth: ".all"
          }
        })
        $('.accordion > li:eq(0) a').addClass('active').next().slideDown();

        $('.accordion a').click(function(j) {
            var dropDown = $(this).closest('li').find('.content');

            $(this).closest('.accordion').find('.content').not(dropDown).slideUp();

            if ($(this).hasClass('active')) {
                $(this).removeClass('active');
            } else {
                $(this).closest('.accordion').find('a.active').removeClass('active');
                $(this).addClass('active');
            }

            dropDown.stop(false, true).slideToggle();

            j.preventDefault();
        });
        
        /**
         * Extract the url parameters
         * @param {string} name 
         * @param {string} url 
         * @returns {string} || {null}
         */
        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, "\\$&");
            var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
                results = regex.exec(url);
            return results ? decodeURIComponent(results[2].replace(/\+/g, " ")) : null;
        }

        /**
         * Set the active class for the given page, based on the URL param
         * @param {string} urlParam 
         */
        function setCurrentActivePage(urlParam) {
            var parameterValue = getParameterByName('page');
            
            if (parameterValue === undefined || parameterValue === null) {
                $('.home').addClass('active');
                return;
            }        
            $('.nav-item').removeClass('active');
            $('.'+ parameterValue).addClass('active');
        }
        
        // Trigger set current active class for the navigation
        setCurrentActivePage(getParameterByName('page'))

        /**
         * Add item to cart list via ajax/POST request
         */
        $('.social-icons li a').on('click', function ($el) {
            let product_id = $(this).attr('id');
            let item = document.querySelector("#"+product_id);
            let product = item.getAttribute("data-product");

            $.ajax({
                type: "POST",
                url: "index.php?action=add-product",
                data: {
                    'product': product
                },
                dataType: "json"
            })
            .done(function(data, textStatus, jqXHR) {
                // Toast popup
                let toastLiveExample = document.getElementById('liveToast')
                let toast = new bootstrap.Toast(toastLiveExample)
                toast.show()

                // Counter session update
                $('.counter').text(data.cart.cart_quantity_total);
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
            })
            .always(function() {
            });
        });

        /**
         *  Update Quantity/Prices in UI
        */
        $('#plus, #minus').on('click', function($e){
            let operand = $(this).attr('id');
            let product_id = $(this).attr('data-product-id');

            $.ajax({
                type: "POST",
                url: "index.php?action=update-cart",
                data: {
                    'product_id': product_id,
                    'operand': operand
                },
                dataType: "json"
            })
            .done(function(data, textStatus, jqXHR) {
                // UI update values
                $('.counter').text(data.cart.cart_quantity_total);
                $('.cart_price_total strong').text(Math.round(data.cart.cart_price_total * 100) / 100);
                $('#product_total_'+product_id+' strong').text(Math.round(data.cart.items[product_id].product_total * 100) / 100);
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
            })
            .always(function() {
            });
        });

        /**
         *  Set Modal data attributes on.show
        */
        $('#exampleModal').on('show.bs.modal', function(e) {
            $('#delete-item').attr('delete-item', $(e.relatedTarget).data("bsId")); 
        });

        /**
         *  Delete item from the session cart
        */
        $('#delete-item').click(function(e) {
            let product_id = $(this).attr('delete-item');
            $.ajax({
                type: "POST",
                url: "index.php?action=delete-product",
                data: {
                    'product_id': product_id,
                },
                dataType: "json"
            })
            .done(function(data, textStatus, jqXHR) { 
                // UI update values
                $('.counter').text(data.cart.cart_quantity_total);
                $('.cart_price_total strong').text(Math.round(data.cart.cart_price_total * 100) / 100);

                $('.row #product_'+product_id).remove(); // UI update removed product
                
                $('#exampleModal').modal('toggle');
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
            })
            .always(function() {
            });
        });

}); // document.ready()
