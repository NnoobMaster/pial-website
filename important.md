## 2019-12-05 ##
crop-manual.php
crop-manual-list.php
contact-us.php
about-us.php
#header.php

includes/	custom.php
includes/	define.inc.php
includes/	generic.inc.php
includes/	ajax.inc.php

ctrl/	load.menu.php
ctrl/	load.user.php
ctrl/	product_disp.php
ctrl/	category_disp.php
ctrl/	news_disp.php
ctrl/	news_edit.php
ctrl/	crop_disp.php
ctrl/	logout.php
ctrl/	auto_tag.php

css/	pial-style.css

js/custom/	common.js


#new table blog_cat, blog_post, blog_tag, blog_post_dat
#new folder uploads/blog_imgs

ALTER TABLE news ADD vSeoTitle VARCHAR(255)  AFTER vPic
ALTER TABLE news ADD vSeoDesc LONGTEXT AFTER vSeoTitle
ALTER TABLE news ADD vSeoKeywords LONGTEXT AFTER vSeoDesc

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

##-- 2020-01-17

includes/custom.php
ctrl/product_edit.php
ctrl/category_edit.php

product_detail.php
product_disp.php