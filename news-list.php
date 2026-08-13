<?php 
include "includes/common_front.php";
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
                                        <h2 class="page-title">News & Updates</h2>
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
						<li><a href="#">News & Updates</a></li>
					</ul>
                </div>
            </div>
        </div>
		
        <div id="pial-outer-block" class="list-page news-box">
            <div class="container">
                <div class="row clear">
                	<?php 
                		$q = "select * from news where cStatus='A' order by iRank asc, dDoE desc";
                		$r = sql_query($q,'NEWS-LIST.95');

                		if(sql_num_rows($r))
                		{
                			for ($i=1; $o = sql_fetch_object($r); $i++) 
                			{ 
                				$txtid = $o->iPostID;
                				$title = db_output($o->vTitle);	
                				$desc = strip_tags(db_output2($o->vPost));	
                				$pic = $o->vPic;

                				$img_str = !empty($pic)? BLOG_IMG_PATH.$pic: IMAGE_PATH.'1.jpg';
                				$url = 'news-disp.php?id='.$txtid;
                			?>
                				<div class="inner-blocks col-md-4 col-sm-6 col-xs-12">
                					<a href="news-detail.php"><h4><?php echo $title; ?></h4></a>
                					<a href="news-detail.php"><img src="<?php echo $img_str; ?>" class="news-thumb"/></a>
                					<p><?php echo $desc; ?></p>
                					<a href="<?php echo $url; ?>" class="read-more">Read More <i class="icon-arrow-right3"></i></a>
                				</div>
                			<?php 
                			}
                		}
                		else
                		{
                			echo '- No news updates yet -';
                		}
                	?>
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

