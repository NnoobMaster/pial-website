<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



include "includes/common_front.php";



function CreateSolutionUrl($id,$prod='N')
{

    $url = '#';
    if(!empty($id))
    {
    	$_url = GetParentSolutionDetails($id);
    	if(URL_REWRITTING=='ON')
    		$url = GetSeoURL($id,0, substr($_url, 0, -1),"");
    	else
        	$url = "solution-disp.php?id=$id";
    }

    return $url; 
}

?>





<!DOCTYPE HTML>

<html>

    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">


    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Premier Irrigation Adritec Private Limited</title>

    <?php include("_tag-manager-head.php");?> 

    <meta name="keywords" content="irrigation products, irrigation companies in india, drip irrigation system,drip irrigation system in india, sprinkler company in india"/>

    <!--<meta name="description" content="One of the best irrigation companies in India is PIAL. Get the best in water economy 
    for your high-value crops with our world-class Drip Irrigation Systems"/>-->
    <meta name="description" content="Serving the farmers community for over 50 years through its modern irrigation system and motto of “Chalo Banaye Mitti Sona”" />

    <link rel="canonical" href="https://pial.in/"/>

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

    <meta property="og:title" content="Premier Irrigation Adritec Private Limited">

    <meta property="og:url" content="https://pial.in/">

    <!--<meta property="og:description" content="One of the best irrigation companies in India is PIAL. Get the best in water economy 
    for your high-value crops with our world-class Drip Irrigation Systems">-->
    <meta property="og:description" content="Serving the farmers community for over 50 years through its modern irrigation system and motto of “Chalo Banaye Mitti Sona”" />

    <meta property="og:image" content="https://pial.in/images/pial-og-image.png">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@pial">
    <meta name="twitter:title" content="Premier Irrigation Adritec Private Limited">
    <!--<meta name="twitter:description" content="One of the best irrigation companies in India is PIAL. Get the best in water economy 
    for your high-value crops with our world-class Drip Irrigation Systems">-->
    <meta name="twitter:description" content="Serving the farmers community for over 50 years through its modern irrigation system and motto of “Chalo Banaye Mitti Sona”" />
    <meta name="twitter:image" content="https://pial.in/images/pial-og-image.png">
    <?php include("_head-include.php");?> 
    <meta name="google-site-verification" content="vB9zDiHBqrPjN5SnFpk_tC_vyKuImjBNVbcX2WEhFqQ" />
</head>


    

<body>


   

    <?php include("_tag-manager-body.php");?> 

    <!-- Moodal Start -->

   
<?php include('premier-modal.html'); ?>

    <!-- modal End -->

    <div id="page">

        <!--header-->

        <?php include("_header.php");?> 
        
       

        <!--slider-->

        <aside id="pial-hero">

            <div class="flexslider">

                <ul class="slides">

                    <li style="background-image: url(images/banner-drip.jpg);">

                        <div class="overlay"></div>

                        <div class="overlay-black"></div>

                        <div class="container">

                            <div class="row">

                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">

                                    <div class="slider-text-inner">

                                        <!--<h2>Micro irrigation changes<br>the <span class="strong-text">economics of agriculture</span>.</h2>-->

                                        <h2>Drip Irrigation</h2>

                                        <p>Get the best in water economy for your high-value crops with our world-class Drip Irrigation Systems.</p>

                                        <a class="btn btn-primary btn-lg btn-learn k-btn" href="<?php echo CreateSolutionUrl(2); ?>">Know more</a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </li>

                    <li style="background-image: url(images/banner-Sprinkler.jpg);">

                        <div class="overlay"></div>

                        <div class="overlay-black"></div>

                        <div class="container">

                            <div class="row">

                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">

                                    <div class="slider-text-inner">

                                        <h2>Sprinkler Irrigation</h2>

                                        <p>Rugged, reliable and durable high-pressure sprinkler and piping systems from the pioneer in Sprinkler Irrigation.</p>

                                        <a class="btn btn-primary btn-lg btn-learn k-btn" href="<?php echo CreateSolutionUrl(1); ?>">Know more</a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </li>

                    <li style="background-image: url(images/banner-garden.jpg);">

                        <div class="overlay"></div>

                        <div class="overlay-black"></div>

                        <div class="container">

                            <div class="row">

                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">

                                    <div class="slider-text-inner">

                                        <h2>Landscape Irrigation</h2>

                                        <p>Let your landscapes flourish with end-to-end Landscape Irrigation Systems designed, developed and installed by experts.</p>

                                        <a class="btn btn-primary btn-lg btn-learn k-btn" href="https://pial.in/landscape-and-sports-field-irrigation-application-solutions-india.html">Know more</a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </li>

                    <li style="background: url(images/banner-sports.jpg) no-repeat; background-size:cover;">

                        <div class="overlay"></div>

                        <div class="overlay-black"></div>

                        <div class="container">

                            <div class="row">

                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">

                                    <div class="slider-text-inner">

                                        <h2>Sports Field Irrigation</h2>

                                        <p>From design and installation to support, irrigating sporting surfaces just got easier with our range of Sports Field Irrigation Solutions</p>

                                        <a class="btn btn-primary btn-lg btn-learn k-btn" href="https://pial.in/landscape-and-sports-field-irrigation-application-solutions-india.html">Know more</a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </li>

                </ul>

            </div>

            

            

        </aside>

        

        <!--highlights-->

        <div id="pial-counter" class="pial-counters">

            <div class="overlay"></div> 

            <div class="down-arrow">

                <a id="arrow" href="#scroll"><i class="fa fa-angle-down" aria-hidden="true" style="color:#fff; font-size:28px;"></i></a>

            </div>          

            <div class="container">

                <div class="row">

                    <div class="counter-wrap">

                        <div class="row">

                            <div class="col-md-4 col-sm-4 animate-box">

                                <div class="desc " > <!--style="background-image:url(images/1.png);"-->

                                    <img src="images/1.png" class="ico img-one" alt="50 years experience supporting farmers and planters at PIAL" />

                                    <div class="h-box sp-1">

                                        <h4>50 years experience supporting farmers and planters</h4>

                                        <!--<p>Adipiscing elit, sed do eiusmod tempor</p>-->

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-4 col-sm-4 animate-box">

                                <div class="desc ">

                                <img src="images/2.png" class="ico img-two" alt="Solutions for all crops, soils and conditions at PIAL"/>

                                    <div class="h-box">

                                        <h4>Solutions for all <br>crops, soils and conditions</h4>

                                       <!-- <p>Adipiscing elit, sed do eiusmod tempor</p>-->

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-4 col-sm-4 animate-box">

                                <div class="desc ">

                                <img src="images/5.png" class="ico img-three" Highest quality standards and after sales service />

                                    <div class="h-box sp-3">

                                        <h4>Highest quality standards and after sales service</h4>

                                        <!--<p>Adipiscing elit, sed do eiusmod tempor</p>-->

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        

        <!--products-->

        <div id="pial-services">

            <div class="container">

                <div class="row">

                    <div class="col-md-12" id="scroll">

                        <div class="head show-at-768">

                            <h1>Products & Solutions</h1>

                        </div>

                        <div class="services-flex" >

                            <div class="one-fifth animate-box">

                                <div class="services">

                                    <span class="icon">

                                        <div class="icon-p" style="background-image:url(images/icon-drop.png)"></div>

                                    </span>

                                    <a href="<?php echo CreateSolutionUrl('2'); ?>" class="desc p-desc">

                                        <h3>Drip</h3>

                                        <span>view products</span>

                                    </a>

                                </div>

                            </div>

                            <div class="one-fifth no-border-bottom animate-box">

                                <div class="services">

                                    <span class="icon">

                                        <div class="icon-p" style="background-image:url(images/icon-sprinkles.png)"></div>

                                    </span>

                                    <a href="<?php echo CreateSolutionUrl('1'); ?>" class="desc p-desc">

                                        <h3>Sprinklers</h3>

                                        <span>view products</span>

                                    </a>

                                </div>

                            </div>

                            <div class="one-fifth no-border-bottom animate-box">

                                <div class="services">

                                    <span class="icon">

                                        <div class="icon-p" style="background-image:url(images/icon-pipe.png)"></div>

                                    </span>

                                    <a href="<?php echo CreateSolutionUrl('3','Y'); ?>" class="desc p-desc">

                                        <h3>Portable HDPE Piping Systems</h3>

                                        <span>view products</span>

                                    </a>

                                </div>

                            </div>

                            <div class="one-forth animate-box hide-at-768">

                                <div class="head">

                                    <h1>Products</h1>

                                </div>

                            </div>

                        </div>

                        <div class="services-no-flex">

                            <div class="one-fifth hide-service" style="border: 0 !important;">

                                <!--div class="services">

                                    <span class="icon">

                                        <div class="icon-p" style="background-image:url(images/icon-pump.png)"></div>

                                    </span>

                                    <a href="<?//php echo CreateSolutionUrl('5'); ?>" class="desc p-desc">

                                        <h3>Pumps</h3>

                                        <span>view products</span>

                                    </a>

                                </div-->

                            </div>

    

                            <div class="services-wrap-flex">

                                <div class="one-fifth services-img animate-box hide-at-768" style="background-image: url(images/fruits.jpg);"></div>

                                <div class="one-half">

                                    <div class="one-full-flex">

                                        <div class="one-fifth animate-box">

                                            <div class="services">

                                                <span class="icon">

                                                    <div class="icon-p" style="background-image:url(images/hdpe.png)"></div>

                                                </span>

                                                <a href="<?php echo CreateSolutionUrl('4'); ?>" class="desc p-desc">

                                                    <h3>HDPE Pipes</h3>

                                                    <span>view products</span>

                                                </a>

                                            </div>

                                        </div>

                                        <div class="one-fifth animate-box">

                                            <div class="services">

                                                <span class="icon">

                                                    <div class="icon-p" style="background-image:url(images/icon-pump.png)"></div>

                                                </span>

                                                <a href="<?php echo CreateSolutionUrl('5'); ?>" class="desc p-desc">

                                                    <h3>Pumps</h3>

                                                    <span>view products</span>

                                                </a>

                                            </div>

                                        </div>

                                        <!--div class="one-fifth animate-box">

                                            <div class="services">

                                                <span class="icon">

                                                    <div class="icon-p" style="background-image:url(images/valve2.png)"></div>

                                                </span>

                                                <a href="<?//php echo CreateSolutionUrl('6'); ?>" class="desc p-desc">

                                                    <h3>Air and Vacuum Relief Valves</h3>

                                                    <span>view products</span>

                                                </a>

                                            </div>

                                        </div-->

                                        <div class="one-fifth animate-box">

                                            <div class="services">

                                                <span class="icon">

                                                    <div class="icon-p" style="background-image:url(images/pipe2.png)"></div>

                                                </span>

                                                <a href="<?php echo CreateSolutionUrl('7'); ?>" class="desc p-desc">

                                                    <h3>Portable Aluminium Piping System</h3>

                                                    <span>view products</span>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="one-full-flex animate-box">

                                        <div class="services-desc">

                                            <div class="desc">

                                                <p class="gray-text">With Premier Irrigation Adritec<sup>TM</sup>’s wide portfolio of world-class products and systems, designed and developed to meet every irrigation need, you are sure to find a solution for your requirement.</p>

                                                <!-- <a href="#" class="btn btn-primary k-btn">View services</a> -->

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        

        <!--about-->

        <div id="pial-about">

            <div class="container">

                <div class="row clear">

                    <div class="col-md-6 col-sm-6 col-xs-12 animate-box float-left mb-25">

                        <h2>About Us</h2>

                        <div class="design"></div>
                        <p class="gray-text">A pioneer in the field of modern irrigation systems in India, PIAL is today synonymous with water-saving drip irrigation and sprinklers. A key contributor to India’s Green Revolution since 1965, PIAL has over the course of its history crossed many milestones and set the standard for efficient irrigation – not just in India but across the world where our products are helping farmers harvest better returns.</p>

                        <a href="about-us.php">Read more <i class="icon-arrow-right3"></i></a>

                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12 animate-box float-right">
                        <h2>CBMS</h2>

                        <div class="design"></div>

                        <p class="gray-text">For more than fifty years, Premier Irrigation Adritec has been working with farmers in India and across the world to help their land yield more, in keeping with our aim of improving farm output everywhere through modern water management systems. We invite all farmers to join us in this mission to transform their soil into gold or as we say in Hindi, “Chalo Banaye Mitti Sona”, to deliver which, PIAL has embarked on many programs with Krishideeksha and Krishiseva being the flagship initiatives.</p>

                        <a href="cbms.php">Read more <i class="icon-arrow-right3"></i></a>
                        <!-- <img class="img-responsive about-img" src="images/farmer.jpg" alt="">

                        <div class="clearfix"></div> -->

                    </div>

                </div>

            </div>

        </div>



        <!--sustain-->

        <div id="pial-choose">

            <div class="container-fluid">

                <div class="row">

                    <div class="choose">

                        <div class="half img-bg" style="background-image: url(images/cover_bg_1.jpg);"></div>

                        <div class="half features-wrap">

                            <div class="features-services animate-box">

                                <div class="pial-heading animate-box">

                                    <h2>Economic Irrigation</h2>

                                    <div class="design"></div>

                                </div>

                                <div class="row">

                                <p class="gray-text p-padding">With Drip and Sprinkler Irrigation systems, you can not only increase yield with lower efforts, but also conserve water and energy with sustainable farming for a greener tomorrow.

                                </p>

                                    <div class="col-md-6">

                                        <div class="features animate-box">

                                            <span class="icon text-center"> <!--style="background:url(images/icon-drop.png);"--> <img src="images/icon-drop.png" class="economic-icon drip" alt="drip irrigation system in india at PIAL" /></span>

                                            <div class="desc">

                                               <a href="<?php echo CreateSolutionUrl('2'); ?>"><h3>Drip Irrigation</h3></a>

                                                <p class="gray-text eco-p">The most economical in water use, drip is recommended for horticultural and high-value crops, even with... </p><a onClick="GoToPage('<?php echo CreateSolutionUrl('2'); ?>');" href="<?php echo CreateSolutionUrl('2'); ?>">Read more <i class="icon-arrow-right3"></i></a> 

                                            </div>

                                        </div>

                                      <!--  <div class="features animate-box">

                                            <span class="icon text-center" style="background:url(images/icon-crop.png);"></span>

                                            <div class="desc">

                                                <h3>Sample comes here</h3>

                                                <p class="gray-text">Premier Irrigation&reg; is the pioneer manufacturer of modern water saving irrigation systems and equipment in India.</p>

                                            </div>

                                        </div>-->

                                    </div>

                                    <div class="col-md-6">

                                        <div class="features animate-box">

                                            <span class="icon text-center"> <!--style="background:url(images/icon-sprinkles.png);"--> <img src="images/icon-sprinkles.png" class="economic-icon sprin" alt="sprinkler irrigation system in india at PIAL"/></span>

                                            <div class="desc">

                                                <a href="<?php echo CreateSolutionUrl('1'); ?>"><h3>Sprinkler Irrigation</h3></a>

                                                <p class="gray-text eco-p">Ideal for field/forage crops and tea/coffee plantations, sprinklers are recommended when low capital cost...</p> <a onClick="GoToPage('<?php echo CreateSolutionUrl('1'); ?>');" href="<?php echo CreateSolutionUrl('1'); ?>">Read more <i class="icon-arrow-right3"></i></a>

                                            </div>

                                        </div>

                                       <!-- <div class="features animate-box">

                                            <span class="icon text-center" style="background:url(images/icon-crop.png);"></span>

                                            <div class="desc">

                                                <h3>Sample comes here</h3>

                                                <p class="gray-text">Premier Irrigation&reg; is the pioneer manufacturer of modern water saving irrigation systems and equipment in India.</p>

                                            </div>

                                        </div>-->

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        

        <!--success-->

        <div id="pial-testimonial" class="pial-bg-section">

            <div class="container">

                <div class="row animate-box">

                    <div class="col-md-12 pial-heading">

                        <h2>Success Stories</h2>

                    </div>

                    <h6>Hear from farmers who have benefitted and profited by implementing PIAL's products and solutions.</h6>

                </div>

                <div class="row">

                    <div class="col-md-12 animate-box">

                        <div class="owl-carousel">

                            <div class="item">

                                <div class="testimony clear">

                                    <img src="images/Dhanpal-Tukaram.jpg" loading="lazy" alt="Dhanpal Tukaram farm in charge success stories at PIAL">

                                    <div class="testimony-right">

                                        <h4>Dhanpal Tukaram<br><span class="place">Farm In-Charge<br>Amgaon , Maharashtra</span></h4>

                                        <p>“Earlier, I used to flood irrigate – it used to take a lot of time and water was also wasted. But now, after adopting the PIAL drip system I am able to save water and time, and also bring down labour expenses.”</p>

                                    </div>

                                </div>

                            </div>

                            <div class="item">

                                <div class="testimony clear">

                                    <img src="images/Ramchandraiah.jpg" loading="lazy" alt="Ramchandraiah groundnut farmer success stories at PIAL" >

                                    <div class="testimony-right">

                                        <h4>Ramchandraiah<br><span class="place">Groundnut farmer<br>Jalalpuram, Andhra Pradesh</span></h4>

										<p>“We have been using the PIAL sprinkler system since the past 3 years and we are earning a good profit. With flood irrigation I would not get more than 10 bags of groundnut crop, but after adopting PIAL’s sprinkler system I have started getting 18-20 bags.”</p>

                                    </div>

                                </div>

                            </div>

                            <div class="item">

                                <div class="testimony clear">

                                    <img src="images/Vijayabhaskar-Reddy.jpg" alt="Vijayabhaskar Reddy tomato farmer success stories at PIAL">

                                    <div class="testimony-right">

                                        <h4>Vijayabhaskar Reddy<br><span class="place">Tomato farmer<br>Jammuladinne, Andhra Pradesh</span></h4>

                                        <p>“Earlier, I used to get a yield of 4 to 5 tons of tomatoes. Now, after adopting PIAL’s system, the yield has increased to 8 to 10 tons. Beyond that, I am also getting good field support from PIAL’s staff and dealers!”</p>

                                    </div>

                                </div>

                            </div>

                            <div class="item">

                                <div class="testimony clear">

                                    <img src="images/Bhupesh-Harimkhede.jpg" loading="lazy" alt="Bhupesh Harimkhede barbati farmer success stories at PIAL">

                                    <div class="testimony-right">

                                        <h4>Bhupesh Harimkhede<br><span class="place">Barbati farmer<br>Amgon, Maharashtra</span></h4>

                                        <p>“I have been using PIAL’s system for 3 years now. The crop yield has increased 1.5 times with the drip system. The thickness of PIAL’s drip line is better than that of the others available in the market so it lasts longer as well. Our income has increased and I can now invest in another 15 acre plot!”</p>

                                    </div>

                                </div>

                            </div>

                            <div class="item">

                                <div class="testimony clear">

                                    <img src="images/Narasimha-Reddy.jpg" loading="lazy" alt="Narasimha Reddy banana farmer success stories at PIAL">

                                    <div class="testimony-right">

                                        <h4>Narasimha Reddy<br><span class="place">Banana farmer<br>Madhahalpalli, Andhra Pradesh</span></h4>

                                        <p>“Earlier, the yield I would get was not very good. But now, after adopting the PIAL drip system the yield has greatly improved and my income per acre has also gone up substantially. With this extra income, I have purchased another 5 acres of land and I am also able to send my brother to an engineering college!”</p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!--knowledge-->

        <div id="pial-blog">

            <div class="container">

                <div class="row animate-box">

                    <div class="col-md-8 col-md-offset-2 text-center pial-heading">

                        <h2>Crop Guide</h2>

                        <p class="gray-text" id="p-margin">Discover and learn all requirements, recommendations and suggested solutions for various crop types.</p>

                    </div>

                </div>

                <div class="row">

                    <div class="row-cont">

                        <div class="owl-carousel2 owl-theme">

                            <?php echo GetCropGuideCorusal(); ?>

                            <!--<div class="item">

                                <div class="animate-box">

                                    <div class="blog-entry">

                                        <a href="#" class="blog-img" style="background-image: url(images/article-1.jpg);"></a>

                                        <div class="desc">

                                            <h3><a href="#">Article about crop come here</a></h3>

                                            <p class="gray-text">To maximize both your yields and your long-term success, our agronomists work with you, offering personalized support, guidance</p>

                                            <p><a href="#">Read more <i class="icon-arrow-right3"></i></a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>-->

                        </div>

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

<script>

$(document).ready(function(){

  $("#arrow").on('click', function(event) {

    if (this.hash !== "") {

      event.preventDefault();

      var hash = this.hash;

      $('html, body').animate({

        scrollTop: $(hash).offset().top

      }, 1200, function(){



        // Add hash (#) to URL when done scrolling (default click behavior)

        window.location.hash = hash;

      });

    } 

  });

});

</script>   

//Modal 
//<script>
//    window.onload = function() {
//        document.getElementById('revampModal').style.display = 'flex';
//    };
//    function closeRevampModal() {
//        document.getElementById('revampModal').style.display = 'none';
//    }
//    document.getElementById('revampModal').addEventListener('click', function(e) {
//        if (e.target === this) closeRevampModal();
//    });
//</script>





</body>

</html>