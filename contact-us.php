<?php 

include "includes/common_front.php";



$done = (isset($_GET['done']))?$_GET['done']:'';



$msg = '';

if($done=='1')

	$msg = 'Mail successfully sent!!!';

elseif($done=='2')

	$msg = 'Mail could not be sent. Please try after sometime!!!';

elseif($done=='3')

	$msg = 'Incorrect Google Captcha!!!';



?>

<!DOCTYPE HTML>

<html>

	<head>

	<meta charset="utf-8">

	<meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

	<title> Contact us | Premier Irrigation Adritec Private Limited</title>

    <?php include("_tag-manager-head.php");?> 

	<meta name="keywords" content=" irrigation products, irrigation companies in india, drip irrigation system,drip irrigation system in india, sprinkler company in india"/>

    <meta name="description" content=" PIAL, is one of the leading manufacturers of drip irrigation system in India. 
    Contact us for all the other irrigation products that you need."/>

    <link rel="canonical" href=" https://pial.in/contact-us.php"/>

    <script type="application/ld+json">

		{"@context": "http://schema.org", 

		"@type": "Website", 

		"image": " ", 

		"starRating" :{"@type" : "Rating", "ratingValue" : " "}, 

		"priceRange" : " ", 

		"address":{"@type": "PostalAddress",

		"streetAddress": " ",

		"addressLocality": " ",

		"addressRegion": " ",

		"postalCode": " ", 

		"addressCountry": " "}, 

		"description": " ", 

		"name": "", 

		"alternateName": " ", 

		"logo": " ", 

		"telephone": " ", 

		"email": " ", 

		"url": " ",}, 

		"hasMap": ""}, 

		"potentialAction":{"@type":"ReserveAction",

		 "target":{"@type":"EntryPoint", "urlTemplate":" ", 

		 "http://schema.org/IOSPlatform","http://schema.org/AndroidPlatform"]}, 

		 "result":{"@type":"LodgingReservation", "name":"Book Now"}}}

	</script>

    <meta property="og:type" content="Website">

    <meta property="og:title" content="  Contact us | Premier Irrigation Adritec Private Limited">

    <meta property="og:url" content=" https://pial.in/contact-us.php">

    <meta property="og:description" content="PIAL, is one of the leading manufacturers of drip irrigation system in India. 
    Contact us for all the other irrigation products that you need. ">

    <meta property="og:image" content=" https://pial.in/images/banner-drip.jpg">

    <meta name="twitter:card" content="summary_large_image">

    <meta name="twitter:site" content=" @pial">

    <meta name="twitter:title" content=" Contact us | Premier Irrigation Adritec Private Limited ">

    <meta name="twitter:description" content=" PIAL, is one of the leading manufacturers of drip irrigation system in India. 
    Contact us for all the other irrigation products that you need.">

    <meta name="twitter:image" content=" https://pial.in/images/banner-drip.jpg">



    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <?php include("_head-include.php");?> 

</head>

<body>

	<?php include("_tag-manager-body.php");?> 

	<div id="page">

    	<!--header-->

    	<?php include("_header.php");?> 

		<!--slider-->

        <aside id="pial-hero" class="pial-banner">

            <div class="flexslider">

                <ul class="slides">

                    <li style="background-image: url(images/slider-33.jpg);">

                        <div class="overlay"></div>

                        <div class="container">

                            <div class="row">

                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">

                                    <div class="slider-text-inner">

                                        <h2 class="page-title">CONTACT US</h2>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </li>

                </ul>

            </div>

        </aside>

		

        <!--breadcrum-->

        <div id="" class="pial-counters breadcrum">

            <div class="overlay"></div>         

            <div class="container">

                <div class="row">

                    <ul class="breadcrum-list">

						<li><a href="index.php">Home</a></li>

						<li>Contact Us</li>

					</ul>

                </div>

            </div>

        </div>

		

        <div id="pial-outer-block">

            <div class="container">

                <div class="row clear">

					<div class="col-md-8 col-sm-12 col-xs-12">

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>KOLKATA - Registered Office</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								17-1C, Alipore Road<br>

								Kolkata–700027,West Bengal,India<br>

								Phone:(033) 40121111,<br> 

								Fax:(033) 40121155<br>

								E-mail: <a href="mailto:sales@pial.in">sales@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>FACTORY</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								Plot No. B-9, M.I.D.C. Butibori<br>

								Nagpur - 441 122<br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>BANGALORE</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

							271 Mysore Road

							Bangalore–560026<br>

							Phone:(080) 26745844/26745039<br>

							Tele Fax:(080) 26746446<br>

							E-mail: <a href="mailto:bgl@pial.in">bgl@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>VADODARA</h4>

							<p>Premier irrigation Adritec Pvt Ltd.<br>

							B-7, Swagat Bungalows,<br>

                            Behind Sitaram Super market,Channi Canal road, <br>

							Chhani, Vadodara-391740<br>

							Phone: (+91) 7490037236<br>

							E-mail: <a href="mailto:brd@pial.in">brd@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>NAGPUR</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

							Plot No.1, Rahate Layout

							Opp. Durga Mandir

							Pratap Nagar, Nagpur 440022<br>

							Phone: (0712) 2242539,<br> 

							Tele Fax: (0712) 2242671<br>

							E-mail: <a href="mailto:ngp@pial.in">ngp@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>SECUNDRABAD</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

							10-2-274/A, Misrabhavan

							214 – Sardar Patel Road

							West Marredpally, Secunderabad – 500026<br>

							Phone:(040) 39124804/27715044<br>

							Fax:(040) 27714252<br>

							E-mail: <a href="mailto:hyd@pial.in">hyd@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>JABALPUR</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

                      			Plot No. 201, Manmohan Nagar,<br>

                                Near Aghori Baba Mandir,

                      			Jabalpur – 482002 (MP)<br>

                      			Tele Fax:(0761) 2341084/4002712<br>

                     			E-mail: <a href="mailto:jbp@pial.in">jbp@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>BHOPAL</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

                      			31 Bhadbhada Road,<br>

                      			Opp. G.T.B Complex, T.T. Nagar,<br>

                     			Bhopal–462003<br>

                      			Tele Fax:(0755) 2557058/4234533<br>

                      			E-mail: <a href="mailto:bpl@pial.in">bpl@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>RAIPUR</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

                      			49 Anand Nagar<br>

                      			Raipur–492001<br>

                      			Phone:(0771) 4264681<br> 

                      			Tele Fax:(0771) 2433532<br>

                      			E-mail: <a href="ailto:raipur@pial.in">raipur@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>COIMBATORE</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								6/365 Kolamarathottam <br>

								Pannimadai <br>

								Coimbatore-641 006<br>

								Phone:(0422) 265 8282 <br>

								E-mail: <a href="mailto:cbe@pial.in">cbe@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>BHUBANESHWAR</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								B-1-103 Lingaraj Bihar<br>

								Pokhariput, Bhubaneshwar – 751 020<br>

								E-mail: <a href="mailto:bbsr@pial.in">bbsr@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>PATNA</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								109 Sukriti Complex, S P Verma Road<br>

								Patna – 800 001<br>

								E-mail:<a href="mailto:patna@pial.in">patna@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>PUNE</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								Shop No. 8, Rahi Chambers<br>

								20 Sadashiv Peth, Poona Hospital Lane<br>

								Pune – 411030<br>

								Phone: (020) 30263122<br>

								E-mail: <a href="mailto:pune@pial.in">pune@pial.in</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>AURANGABAD</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								Plot No.C-263, MIDC Waluj<br>

								Near Bajaj Nagar Residential Area<br>

								Aurangabad - 431 136<br>

								Mob: 09689892234<br> 

								E-mail: <a href="mailto:mgpande@pial.in">mgpande@pial.in</a><br></p>

						</div>

                        <div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>NOIDA</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								Plot No 298, Udyog Kendra II,<br>

                                Ecotech III,<br>

								Greater Noida, UP - 201306<br>

								Mob: 09873433099<br> 

								E-mail: <a href="mailto:up@pial.in">up@pial.in</a><br></p>

						</div>

                        <div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>EXPORT</h4>

							<p>Premier Irrigation Adritec Pvt Ltd.<br>

								17-1c, Alipore Road<br>

								Kolkata – 700027, West Bengal, India<br>

                                Phone: (033) 40121111<br>

								Fax: (033) 40121155<br> 

								E-mail: <a href="mailto:abiswas@premierworld.com">abiswas@premierworld.com</a><br></p>

						</div>

						<div class="inner-blocks col-md-6 col-sm-6 col-xs-12">

							<h4>OTHER OFFICES</h4>

							<p><strong>Anatapur (Andhra Pradesh)<br>

								Bagalkot (Karnataka)<br>

								Ranchi (Jharakhand)</strong><br>

								E-mail<strong>: </strong><a href="mailto:snsharma@pial.in">snsharma@pial.in</a><br>

								<strong>Ghaziabad (Uttar Pradesh)</strong><br>

								E-mail: <a href="mailto:up@pial.in">up@pial.in</a><br>

								<strong>Sirsa (Haryana)</strong><br>

								E-mail: <a href="mailto:schoudhary@pial.in">schoudhary@pial.in</a><br></p>

						</div>

						

					</div>

					<div class="form-block col-md-4 col-sm-12 col-xs-12">

						<h5>GET IN TOUCH WITH US</h5>

						<form method="post" id="contact_frm" class="contact-form" action="send_email.php" onsubmit="return Validate();">

							<label class="con-form-lab">Full Name</label>

							<input type="text" name="txtname" id="txtname" required="" class="input-box"/>

                            <label class="con-form-lab">Subject</label>

                            <select id="txtsubject" name="txtsubject" class="sel-sub input-box" required="">

                              <option value="">- Choose a Subject -</option>

                              <option value="sales">Sales</option>

                              <option value="partner">Become a Partner</option>

                              <option value="join-us">Join Us</option>

                              <option value="support">Support</option>

                              <option value="other">Other</option>

                            </select>

							<!--input type="text"  id="" required="" class="input-box"/-->

							<label class="con-form-lab">Email</label>

							<input type="email" class="input-box" name="txtemail" id="txtemail" required="" />

							<label class="con-form-lab">Phone Number</label>

							<input type="text" class="input-box" required="" name="txtphone" id="txtphone" onkeypress="return isNumber(event);" />

							<label class="con-form-lab">State</label>

							<input type="text" class="input-box" required="" name="txtstate" id="txtstate" />

                            <label class="con-form-lab">District</label>

							<input type="text" class="input-box" name="txtdistrict" id="txtdistrict" />

							<label class="con-form-lab">Message</label>

							<textarea rows="3" class="input-box" required="" name="txtmesg" id="txtmesg"></textarea>



							<div class="col-12">
							  <div class="recaptcha-holder">
							    <div id="recaptcha" class="g-recaptcha" data-sitekey="6LfOr4crAAAAAE8ZhlT1HfaJ78ByVf3Es_Fyvxa0" style="transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0;"> </div>
							  </div>
							  <span id="recaptcha_span" style="color: red;"></span>
							</div>

							

							<input type="submit" class="submit-btn " value="SUBMIT" name="submit" />

						</form>

					</div>

					

                </div>

            </div>

        </div>

	</div>

	<div class="gototop js-top">

		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>

	</div>

	

	

	<?php include("_footer.php");?> 

    <?php include("_footer-include.php");?> 

    <script type="text/javascript">
    
    function Validate()
    {
        var err = 0;
        var ret_val = true;
    
        var $captcha = $( '#recaptcha' ),
          response = grecaptcha.getResponse();
      
        if (response.length === 0) 
        {
            $( '#recaptcha_span').html("Captcha is mandatory");
            return false;
        } 
        else 
        {
            $( '#recaptcha_span').html("");
            return true;
        }
    }

    	function isNumber(evt) {

    		evt = (evt) ? evt : window.event;

    		var charCode = (evt.which) ? evt.which : evt.keyCode;

    		if (charCode > 31 && (charCode < 48 || charCode > 57)) {

    		    return false;

    		}

    	return true;

    	}

    </script>



    <script type="text/javascript">

    <?php

    if(!empty($msg))

    {

    ?>

    	$(document).ready(function() {

    		alert('<?php echo $msg; ?>');

    	});

    <?php

    }

    ?>

	</script>

</body>

</html>



