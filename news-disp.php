<?php 
include "includes/common_front.php";

if(isset($_GET['id']) && !empty($_GET['id']))
{
	$txtid = $_GET['id'];

	$q = "select * from news where iPostID=$txtid";
	$r = sql_query($q, 'NEWS-DISP.09');

	$o = sql_fetch_object($r);

	$title = db_output($o->vTitle);	
	$desc = db_output2($o->vPost);	
	$pic = $o->vPic;
	$img_str = !empty($pic)? BLOG_IMG_PATH.$pic: IMAGE_PATH.'1.jpg';
	$url = 'news-disp.php?id='.$txtid;
}
else
{
	header("location: index.php");
	exit; 
}

$disp_url = 'news-list.php';
?>
<!DOCTYPE HTML>
<html>
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Premier Irrigation Adritec Private Limited</title>
    <?php include("_tag-manager-head.php");?> 
	<meta name="keywords" content=" "/>
    <meta name="description" content=" "/>
    <link rel="canonical" href=" "/>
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
    <meta property="og:title" content=" ">
    <meta property="og:url" content=" ">
    <meta property="og:description" content=" ">
    <meta property="og:image" content=" ">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content=" ">
    <meta name="twitter:title" content=" ">
    <meta name="twitter:description" content=" ">
    <meta name="twitter:image" content=" ">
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
                                        <h2 class="page-title"><?php echo $title; ?></h2>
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
						<li><a href="<?php echo $disp_url; ?>">News & Updates</a></li>
						<li><a href="#"><?php echo $title; ?></a></li>
					</ul>
                </div>
            </div>
        </div>
		
  <div id="pial-international" class="crop-block news-detail-block">
            <div class="container">
                <div class="row clear">
                    <div class="col-md-9 col-sm-12 col-xs-12 animate-box float-left">
					
						<img src="<?php echo $img_str; ?>" class="news-pic" />
						<?php echo $desc; ?>
                    </div>
					
					
                    <!-- <div class="col-md-3 col-sm-12 col-xs-12 animate-box float-right p-relative">
                        <div class="right-sub-menu">
                        	<h5>Related News</h5>
							<ul>
								<li><a href="#">Lorem ipsum dolor sit amet, consectetur adipisicing elit,</a></li>
								<li><a href="#">Lorem ipsum dolor sit amet,</a> </li>
								<li><a href="#">Lorem ipsum dolor sit amet, adipisicing elit,</a></li>
								<li><a href="#">Lorem ipsum dolor sit adipisicing elit,</a></li>
							</ul>
						</div>
                        <div class="clearfix"></div>
                    </div> -->
                </div>
            </div>
        </div>
	</div>
	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	
	<?php include("_footer.php");?> 
    <?php include("_footer-include.php");?> 
</body>
</html>

