<?php
include "includes/common_front.php";
$fileNAME = basename($_SERVER['SCRIPT_FILENAME']);

if(URL_REWRITTING=='ON')
{
	if(isset($_GET['idstr'])) {
		$idurlname = $_GET['idstr'];
		$txtid = GetIDFromSeo($idurlname, 'iCropID', 'crop_manual');
	}
	else
		ForceOut();
}
else
{
	if(isset($_GET['id'])) {
		$txtid = $_GET['id'];
	}
	else
		ForceOut();
}

?>
<!DOCTYPE HTML>
<html>
	<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include("_tag-manager-head.php");?> 
	<!-- Getting the Seo for the page -->
    <?php echo GetSEOFromTable('Crop-Manual', 'iCropID', $txtid, 'crop_manual', $ACTUAL_LINK); ?> 
    <!--  -->
    <?php include("_head-include.php");?> 
</head>
<body>
	<?php include("_tag-manager-body.php");?> 
	<div id="page">
    	<!--header-->
    	<?php include("_header.php");?> 
		<!--slider-->
		<?php 
			$q = "select * from crop_manual where iCropID=".$txtid;
			$r = sql_query($q, 'CROP_M_D.08');

			$record_count = sql_num_rows($r);
			if($record_count)
			{
				$o = sql_fetch_object($r);
				$txtname = db_output($o->vName);
				$txtdetail = db_output2($o->vManual);
			}
		?>
        <aside id="pial-hero" class="pial-banner">
            <div class="flexslider">
                <ul class="slides">
                    <li style="background-image: url(images/slider-33.jpg);">
                        <div class="overlay"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">
                                    <div class="slider-text-inner">
                                        <h2 class="page-title"><?php echo $txtname.' Crop Manual';  ?></h2>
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
						<li><a href="<?php echo SITE_ADDRESS."index.php"; ?>">Home</a></li>
						<li><a href="<?php echo SITE_ADDRESS."crop-manual-list.php"; ?>">Crop Manual</a></li>
						<li><a href="#"><?php echo $txtname.' Crop Manual'; ?></a></li>
					</ul>
                </div>
            </div>
        </div>
		
        <!--international about-->
        <div id="pial-international" class="crop-block">
            <div class="container">
                <div class="row clear">
                    <div class="col-md-9 col-sm-12 col-xs-12 animate-box float-left">
                    	<?php 
                    		//echo '<h2>'.$txtname.' Crop Manual</h2>';
                    		echo '<p>'.$txtdetail.'</p>';
                    	?>
                        <!-- <p class="gray-text">For developing agricultural economies Premier Irrigation Adritec has forty years, and continuing, experience in: 
                        </p>
						
						<ul>
							<li>Introducing farmers to new irrigation techniques and methods</li>
							<li>Supplying rugged and durable cost effective products</li>
							<li>Supplying complete, self contained systems </li>
							<li>Designing systems for practically all crops and conditions </li>
							<li>Supplying Irripacks for fast implementation of irrigation development </li>
							<li>Installing, commissioning and training </li>
							<li>Working with poor infrastructure and conditions</li>
						</ul>
						
						<p class="gray-text txtp">We have proven solutions for irrigating a vast range of crops and supporting them with field level expertise and service. Since we ourselves manufacture a wide range of equipment we can provide expertise for local and phased manufacture on a medium/long term basis. To learn more contact us at: 
						<a href="#">exports@premierworld.com</a></p> -->
                    </div>
					
					
                    <div class="col-md-3 col-sm-12 col-xs-12 animate-box float-right p-relative">
                        <div class="right-sub-menu">
                        	<?php
                        		echo GetCropManualSideMenu();
                        	?>
							<!-- <button >Manual 1</button>
							<button class="active">Manual manual 2</button>
							<button>Manual 3</button>
							<button>Manual 4</button> -->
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
    <script type="text/javascript">
    	$(document).ready(function(){
    		var id = "<?php echo $txtid; ?>";

    		$("#"+id).addClass('active');

            // insert div container for tables
            $( "table" ).wrap( "<div class='crop-block table-overflow'></div>" );
    	});
    </script>
</body>
</html>

