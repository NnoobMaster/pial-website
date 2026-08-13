;(function () {
	
	'use strict';

	var isMobile = {
		Android: function() {
			return navigator.userAgent.match(/Android/i);
		},
			BlackBerry: function() {
			return navigator.userAgent.match(/BlackBerry/i);
		},
			iOS: function() {
			return navigator.userAgent.match(/iPhone|iPad|iPod/i);
		},
			Opera: function() {
			return navigator.userAgent.match(/Opera Mini/i);
		},
			Windows: function() {
			return navigator.userAgent.match(/IEMobile/i);
		},
			any: function() {
			return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
		}
	};

	var mobileMenuOutsideClick = function() {

		$(document).click(function (e) {
	    var container = $("#pial-offcanvas, .js-pial-nav-toggle");
	    if (!container.is(e.target) && container.has(e.target).length === 0) {

	    	if ( $('body').hasClass('offcanvas') ) {

    			$('body').removeClass('offcanvas');
    			$('.js-pial-nav-toggle').removeClass('active');
				
	    	}
	    
	    	
	    }
		});

	};


	var offcanvasMenu = function() {

		$('#page').prepend('<div id="pial-offcanvas" />');
		$('#page').prepend('<a href="#" class="js-pial-nav-toggle pial-nav-toggle pial-nav-white"><i></i></a>');
		var clone1 = $('.menu-1 > ul').clone();
		$('#pial-offcanvas').append(clone1);
		var clone2 = $('.menu-2 > ul').clone();
		$('#pial-offcanvas').append(clone2);

		/*$('#pial-offcanvas .has-dropdown').addClass('offcanvas-has-dropdown');
		$('#pial-offcanvas')
			.find('li')
			.removeClass('has-dropdown');*/

		// Hover dropdown menu on mobile
		$('.has-dropdown').mouseenter(function(){
			var $this = $(this);

			$this
				.addClass('active')
				.find('ul')
				.slideDown(500, 'easeOutExpo');				
		}).mouseleave(function(){

			var $this = $(this);
			$this
				.removeClass('active')
				.find('ul')
				.slideUp(500, 'easeOutExpo');				
		});
		


		$(window).resize(function(){

			if ( $('body').hasClass('offcanvas') ) {

    			$('body').removeClass('offcanvas');
    			$('.js-pial-nav-toggle').removeClass('active');
				
	    	}
		});
	};


	var burgerMenu = function() {

		$('body').on('click', '.js-pial-nav-toggle', function(event){
			var $this = $(this);


			if ( $('body').hasClass('overflow offcanvas') ) {
				$('body').removeClass('overflow offcanvas');
			} else {
				$('body').addClass('overflow offcanvas');
			}
			$this.toggleClass('active');
			event.preventDefault();

		});
	};



	var contentWayPoint = function() {
		var i = 0;
		$('.animate-box').waypoint( function( direction ) {

			if( direction === 'down' && !$(this.element).hasClass('animated-fast') ) {
				
				i++;

				$(this.element).addClass('item-animate');
				setTimeout(function(){

					$('body .animate-box.item-animate').each(function(k){
						var el = $(this);
						setTimeout( function () {
							var effect = el.data('animate-effect');
							if ( effect === 'fadeIn') {
								el.addClass('fadeIn animated-fast');
							} else if ( effect === 'fadeInLeft') {
								el.addClass('fadeInLeft animated-fast');
							} else if ( effect === 'fadeInRight') {
								el.addClass('fadeInRight animated-fast');
							} else {
								el.addClass('fadeInUp animated-fast');
							}

							el.removeClass('item-animate');
						},  k * 200, 'easeInOutExpo' );
					});
					
				}, 100);
				
			}

		} , { offset: '85%' } );
	};


	var dropdown = function() {

		$('.has-dropdown').mouseenter(function(){

			var $this = $(this);
			$this
				.find('.dropdown')
				.css('display', 'block')
				.addClass('animated-fast fadeInUpMenu');

		}).mouseleave(function(){
			var $this = $(this);

			$this
				.find('.dropdown')
				.css('display', 'none')
				.removeClass('animated-fast fadeInUpMenu');
		});

	};


	var goToTop = function() {

		$('.js-gotop').on('click', function(event){
			
			event.preventDefault();

			$('html, body').animate({
				scrollTop: $('html').offset().top
			}, 500, 'easeInOutExpo');
			
			return false;
		});

		$(window).scroll(function(){

			var $win = $(window);
			if ($win.scrollTop() > 200) {
				$('.js-top').addClass('active');
			} else {
				$('.js-top').removeClass('active');
			}

		});
	
	};


	// Loading page
	var loaderPage = function() {
		$(".loader").fadeOut("slow");
	};

	var counter = function() {
		$('.js-counter').countTo({
			 formatter: function (value, options) {
	      return value.toFixed(options.decimals);
	    },
		});
	};

	var counterWayPoint = function() {
		if ($('#pial-counter').length > 0 ) {
			$('#pial-counter').waypoint( function( direction ) {
										
				if( direction === 'down' && !$(this.element).hasClass('animated') ) {
					setTimeout( counter , 400);					
					$(this.element).addClass('animated');
				}
			} , { offset: '90%' } );
		}
	};

	var sliderMain = function() {
		
	  	$('#pial-hero .flexslider').flexslider({
			animation: "fade",
			slideshowSpeed: 5000,
			directionNav: true,
			start: function(){
				setTimeout(function(){
					$('.slider-text').removeClass('animated fadeInUp');
					$('.flex-active-slide').find('.slider-text').addClass('animated fadeInUp');
				}, 500);
			},
			before: function(){
				setTimeout(function(){
					$('.slider-text').removeClass('animated fadeInUp');
					$('.flex-active-slide').find('.slider-text').addClass('animated fadeInUp');
				}, 500);
			}

	  	});

	};

	var parallax = function() {

		if ( !isMobile.any() ) {
			$(window).stellar({
				horizontalScrolling: false,
				hideDistantElements: false, 
				responsive: true

			});
		}
	};

	// Owl Carousel
	var owlCrouselFeatureSlide = function() {
		var owl = $('.owl-carousel');
		owl.owlCarousel({
			autoplay: true,
		   loop: true,
		   margin: 30,
		   items: 1,
		   responsiveClass: true,
		   nav: true,
		   dots: false,
		   smartSpeed: 500,
		   autoplayHoverPause: true,
		   navText: [
		      "<i class='icon-arrow-left3 owl-direction'></i>",
		      "<i class='icon-arrow-right3 owl-direction'></i>"
	     	]
		});

		var owl2 = $('.owl-carousel2');
		owl2.owlCarousel({
			animateOut: 'fadeOut',
		   animateIn: 'fadeIn',
			autoplay: false,
		   loop: false,
		   margin: 0,
		   responsiveClass: true,
		   nav: true,
		   dots: false,
		   items: 1,
		   responsive:{
				0:{
					items:1,
					nav:true
				},
				601:{
					items:2,
					nav:true
				},
				992:{
					items:3,
					nav:true,
					loop:false
				}
			},
		   navigation: true,
		   smartSpeed: 500,
		   autoplayHoverPause: true,
		   navText: [
		      "<i class='icon-arrow-left3 owl-direction'></i>",
		      "<i class='icon-arrow-right3 owl-direction'></i>"
	     	]
		});
	};


	var stickyFunction = function() {

		var h = $('.image-content').outerHeight();

		if ($(window).width() <= 992 ) {
			$("#sticky_item").trigger("sticky_kit:detach");
		} else {
			$('.sticky-parent').removeClass('stick-detach');
			$("#sticky_item").trigger("sticky_kit:detach");
			$("#sticky_item").trigger("sticky_kit:unstick");
		}

		$(window).resize(function(){
			var h = $('.image-content').outerHeight();
			$('.sticky-parent').css('height', h);


			if ($(window).width() <= 992 ) {
				$("#sticky_item").trigger("sticky_kit:detach");
			} else {
				$('.sticky-parent').removeClass('stick-detach');
				$("#sticky_item").trigger("sticky_kit:detach");
				$("#sticky_item").trigger("sticky_kit:unstick");

				$("#sticky_item").stick_in_parent();
			}
			

			

		});

		$('.sticky-parent').css('height', h);

		$("#sticky_item").stick_in_parent();

	};

	
	var tab = function(){
		
		/*$(".b1").click(function () {
			$(".b1").addClass("show");
			$(".b2").removeClass("show");
			$(".b3").removeClass("show");
			$(".b4").removeClass("show");
			$(".tb1").addClass("dshow");
			$(".tb2").removeClass("dshow");
			$(".tb3").removeClass("dshow");
			$(".tb4").removeClass("dshow");
		});
		
		$(".b2").click(function () {
			$(".b2").addClass("show");
			$(".b1").removeClass("show");
			$(".b3").removeClass("show");
			$(".b4").removeClass("show");
			$(".tb2").addClass("dshow");
			$(".tb1").removeClass("dshow");
			$(".tb3").removeClass("dshow");
			$(".tb4").removeClass("dshow");
		});
		
		$(".b3").click(function () {
			$(".b3").addClass("show");
			$(".b1").removeClass("show");
			$(".b2").removeClass("show");
			$(".b4").removeClass("show");
			$(".tb3").addClass("dshow");
			$(".tb1").removeClass("dshow");
			$(".tb2").removeClass("dshow");
			$(".tb4").removeClass("dshow");
		});
		
		$(".b4").click(function () {
			$(".b4").addClass("show");
			$(".b1").removeClass("show");
			$(".b2").removeClass("show");
			$(".b3").removeClass("show");
			$(".tb4").addClass("dshow");
			$(".tb1").removeClass("dshow");
			$(".tb2").removeClass("dshow");
			$(".tb3").removeClass("dshow");
		});
		
		$('.tab-btn').click(function(){
			var tab_id = $(this).attr('data-tab');
			//alert('#'+tab_id);

			$('.tab-btn').removeClass('show');
			$('.tab-content').removeClass('dshow');

			$(this).addClass('show');
			$('#'+tab_id).addClass('dshow');
		});*/

	}
	
	$(function(){
		mobileMenuOutsideClick();
		offcanvasMenu();
		burgerMenu();
		contentWayPoint();
		dropdown();
		goToTop();
		loaderPage();
		counterWayPoint();
		counter();
		parallax();
		sliderMain();
		owlCrouselFeatureSlide();
		stickyFunction();
		tab();
	});


}());