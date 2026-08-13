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
	<title>Premier Irrigation Adritec Private Limited</title>
    <?php include("_tag-manager-head.php");?> 
	<meta name="keywords" content="irrigation products, irrigation companies in india, drip irrigation system,drip irrigation system in india, sprinkler company in india "/>
    <meta name="description" content="PIAL has irrigation products in place for working with its local business
    partners alongside local farmers to match their specific needs and ensure success. "/>
    <link rel="canonical" href="https://pial.in/export.php "/>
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
    <meta property="og:title" content="Export Services: Premier Irrigation Adritec Private Limited">
    <meta property="og:url" content="https://pial.in/export.php ">
    <meta property="og:description" content="PIAL has irrigation products in place for working with its local business
    partners alongside local farmers to match their specific needs and ensure success. ">
    <meta property="og:image" content="https://pial.in/images/banner-drip.jpg ">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content=" @pial">
    <meta name="twitter:title" content=" Export Services: Premier Irrigation Adritec Private Limited">
    <meta name="twitter:description" content="PIAL has irrigation products in place for working with its local business
    partners alongside local farmers to match their specific needs and ensure success. ">
    <meta name="twitter:image" content="https://pial.in/images/banner-drip.jpg ">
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
                                        <h2 class="page-title">Export</h2>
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
						<li>Export</li>
					</ul>
                </div>
            </div>
        </div>
		
        <!--international about-->
        <div id="pial-international">
            <div class="container">
                <div class="row clear">
                    <div class="col-md-9 col-sm-12 col-xs-12 animate-box float-left fadeInUp animated-fast">
						<!--<div class="col-md-12 col-sm-12 col-xs-12 animate-box" align="center">
						<img src="images/export.jpg" alt="Image"><br><br><br></div>-->

                    	<p class="gray-text">Over the years, farmers, horticulturists and plantation owners from many developing agricultural economies across Asia, Middle East and Africa have benefited from PIAL’s expertise. With the experience of over fifty years across a very wide range of crops irrigated in India with its diverse climatic and soil conditions, combined with the need for practical and economic solutions gives PIAL unmatched insights that our worldwide customers benefit from.</p>
                    	 
                    	<p class="gray-text"><br>PIAL has facilities and processes in place for working with its local business partners alongside local farmers to evolve solutions to match their specific needs and ensure success. PIAL can draw upon its comprehensive range of equipment, experience and expertise. For instance, low-cost Gravity Kits are popular in many countries, but when a business partner from a country practicing terraced farming wanted a lower-cost solution for systems that can work in difficult terrain, PIAL developed a radical re-design coupled with indigenization to offer the partner – and its customers – a highly economic solution with major materials sourced from within that country. Improvisation and adaptation of robust but economical product designs suitable for demanding tropical site conditions has served PIAL’s customers well, across countries in Asia and Africa for over two decades now.</p>
                    	 
                    	<p class="gray-text"><br>International business partners and their key staff are trained locally and at PIAL’s Training Centre & Factory at Nagpur, India, on critical aspects of need identification, design, survey, product familiarisation and after-sales techniques so that expert pre and post-sales service is available to all international customers within their respective country, at their doorstep.</p>
                   
                     <div id="export-from">
        				<div class="form-block">
        					<h5>GET IN TOUCH WITH US</h5>
        					<form method="post" id="contact_frm" class="contact-form" action="send_mail2.php" onsubmit="return Validate();">
        					    <div class="half-bx">
            						<label class="con-form-lab">Full Name</label>
            						<input type="text" name="txtname" id="txtname" required="required" class="input-box">
        						</div>
        						
        						<div class="half-bx">
            						<label class="con-form-lab">Subject</label>
            						<select id="cmbsubject" name="cmbsubject" class="sel-sub input-box" required="required">
            						  <option value="">- Choose a Subject -</option>
            						  <option value="Sales">Sales</option>
            						  <option value="Become a Partner">Become a Partner</option>
            						  <option value="Join Us">Join Us</option>
            						  <option value="Support">Support</option>
            						  <option value="Oher">Other</option>
            						</select>
        						</div>
        						
        						<div class="half-bx">
            						<!--input type="text"  id="" required="" class="input-box"/-->
            						<label class="con-form-lab">Email</label>
            						<input type="email" class="input-box" name="txtemail" id="txtemail" required="required">
        						</div>
        						
        						<div class="half-bx">
            						<label class="con-form-lab">Phone Number</label>
            						<input type="text" class="input-box" required="required" name="txtphone" id="txtphone" onkeypress="return numbersonly(event);">
        						</div>
        						
        						<div class="half-bx">
            						<label class="con-form-lab">State</label>
            						<input type="text" class="input-box" required="required" name="txtstate" id="txtstate">
        						</div>
        						
        						<div class="half-bx">
            						<label class="con-form-lab">District</label>
            						<input type="text" class="input-box" name="txtdistrict" id="txtdistrict">
        						</div>
        						
        						<div style="clear:both;"></div>
        						
        						<label class="con-form-lab">Message</label>
        						<textarea rows="3" class="input-box" required="required" name="txtmessage" id="txtmessage"></textarea>
        						
        						<div class="col-12">
        						  <div class="recaptcha-holder">
        						    <div id="recaptcha" class="g-recaptcha" data-sitekey="6Lc6dFsaAAAAAH_3hybN2GDkn10_20XFe_pUrfpB" style="transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0;"> </div>
        						  </div>
        						  <span id="recaptcha_span" style="color: red;"></span>
        						</div>

        						<br>
        						<input type="submit" class="submit-btn " value="SUBMIT" name="submit">
        					</form>
        				</div>
                     </div>
                   
                   
                    </div>
                    <div class="col-md-3 col-sm-12 col-xs-12 animate-box float-right p-relative fadeInUp animated-fast">
                        <div class="right-sub-menu">
                        	<a href="<?php echo SITE_ADDRESS.'export.php'; ?>"><button class="active">Export</button></a>
                        	<a href="<?php echo SITE_ADDRESS.'subsidy.php'; ?>"><button>Subsidy</button></a>
                        	<a href="<?php echo SITE_ADDRESS.'non-subsidy.php'; ?>"><button>Non-Subsidy</button></a>
                        	<a href="<?php echo SITE_ADDRESS.'plantation.php'; ?>"><button>Plantation</button></a>
						</div>
                        <div class="clearfix"></div>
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
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    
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