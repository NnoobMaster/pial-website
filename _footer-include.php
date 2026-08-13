<!-- jQuery -->
<script src="<?php echo SITE_ADDRESS."js/jquery.min.js"; ?>" ></script>

<!-- Modernizr JS -->
<script src="<?php echo SITE_ADDRESS."js/modernizr-2.6.2.min.js"; ?>" ></script>
<!-- jQuery Easing -->
<script src="<?php echo SITE_ADDRESS."js/jquery.easing.1.3.js"; ?>" ></script>
<!-- Bootstrap -->
<script src="<?php echo SITE_ADDRESS."js/bootstrap.min.js"; ?>" ></script>
<!-- Waypoints -->
<script src="<?php echo SITE_ADDRESS."js/jquery.waypoints.min.js"; ?>" ></script>
<!-- Stellar Parallax -->
<script src="<?php echo SITE_ADDRESS."js/jquery.stellar.min.js"; ?>" ></script>
<!-- Carousel -->
<script src="<?php echo SITE_ADDRESS."js/owl.carousel.min.js"; ?>" ></script>
<!-- Flexslider -->
<script src="<?php echo SITE_ADDRESS."js/jquery.flexslider-min.js"; ?>" ></script>
<!-- countTo -->
<script src="<?php echo SITE_ADDRESS."js/jquery.countTo.js"; ?>" ></script>
<!-- Magnific Popup -->
<script src="<?php echo SITE_ADDRESS."js/jquery.magnific-popup.min.js"; ?>" ></script>
<script src="<?php echo SITE_ADDRESS."js/magnific-popup-options.js"; ?>" ></script>
<!-- Sticky Kit -->
<script src="<?php echo SITE_ADDRESS."js/sticky-kit.min.js"; ?>" ></script>
<!-- Main -->
<script src="<?php echo SITE_ADDRESS."js/main.js"; ?>" ></script>

<script>
	$(".btn-cookie").click(function(){
		$(".bck-clr").hide();
	});
	
</script>

<script>
	$(document).ready(function(){
		
		$(".sub").hide();

		$(".has-sub").click(function(){
	  		// $(".sub").hide();
	  		if( $(this).children('ul').is(':visible') ) {
				$(this).children('ul').slideToggle();	  			
	  		}
	  		else {
	  			$(".sub").hide();
				$(this).children('ul').slideToggle();
	  		}
	  	});
	  
	  	$(".sub-two").hide();
	  	
	  	$(".has-sub-two").click(function(){
			$(".sub-two").slideToggle();
	  	});

	});
	
</script>
<script>
	$(document).ready(function(){
	
	$('.tab-btn').click(function(){
		var tab_id = $(this).attr('data-tab');

		$('.tab-btn').removeClass('show');
		$('.tab-content').removeClass('dshow');

		$(this).addClass('show');
		$("."+tab_id).addClass('dshow');
	})
	
	

})
</script>
<script type="text/javascript">
	function GoToPage(page)
	{
		window.document.location.href=page;
	}

	function numbersonly(e)
	{
		var unicode = e.charCode ? e.charCode : e.keyCode;
		
		if( unicode != 8 && unicode!=46 && unicode!=43)   //if the key isn't the backspace key (which we should allow)
		{
			if(unicode < 48 || unicode > 57)   //if not a number
					return false;  //disable key press
			else
				return true;   // enable keypress
		}
		else
		{
			return true;   // enable keypress
		}
	}
</script>



