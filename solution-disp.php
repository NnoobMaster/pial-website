<?php
include "includes/common_front.php";

$fileNAME = basename($_SERVER['SCRIPT_FILENAME']);

if(URL_REWRITTING=='ON')
{
	if(isset($_GET['idstr'])) {
		$idurlname = $_GET['idstr'];
		$txtsol_id = GetIDFromSeo($idurlname, 'iSID', 'solutions');
		$txtcat_id = GetXFromYID("select iCatID from product where iSID=$txtsol_id");
	}
	else
		ForceOut();
}
else
{
	if(isset($_GET['id'])) {
		$txtsol_id = $_GET['id'];
		$txtcat_id = GetXFromYID("select iCatID from product where iSID=$txtsol_id");
	}
	else
		ForceOut();
}

?>
<!DOCTYPE HTML>
<html>
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include("_tag-manager-head.php");?> 
    <!-- Getting the Seo for the page -->
    <?php echo GetSEOFromTable('Solutions', 'iSID', $txtsol_id, 'solutions', $ACTUAL_LINK); ?> 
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
            if($txtcat_id==0)
			    $q = "select * from product where iCatID=$txtcat_id and iSID=".$txtsol_id;
            else
                $q = "select * from category where cStatus='A' and iSID=".$txtsol_id;

			$r = sql_query($q, 'PROD_DISP.71');

			$o = sql_fetch_object($r);
			$cat_id = $o->iCatID;
			$sol_id = $o->iSID;
            
            if($txtcat_id!=0)
                $sol_prod = $o->cIsProduct;
			
            $sol_name = db_output(GetXFromYID("select vName from solutions where iSID=".$sol_id));
			$cat_name =  db_output($o->vName);
			$cover_img = (!empty($o->vCoverPic))?CATEGORY_IMG_PATH.$o->vCoverPic : $cover_img= SITE_ADDRESS.'images/slider3.jpg';

		?>
        <aside id="pial-hero" class="pial-banner">
            <div class="flexslider">
                <ul class="slides">
                    <li style="background-image: url(<?php echo $cover_img; ?>);">
                        <div class="overlay"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-md-7 col-md-offset-2 col-md-pull-2 slider-text">
                                    <div class="slider-text-inner">
                                        <h2 class="page-title"><?php echo $sol_name; ?></h2>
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
						<li><a href="#"><?php echo $sol_name; ?></a></li>
					</ul>
                </div>
            </div>
        </div>
		
        <!--international about-->
        <div id="pial-sprinklers">
            <div class="container">
                <div class="row clear">
                    <div class="animate-box p-spacer">
                        <span class="icon float-left" style="">
							<div class="icon-p" style="background-image:url(images/icon-sprinkles.png)"></div>
						</span>
						<h3 class=""><?php echo $sol_name; ?></h3>
                    </div>
					<div class="clear"></div>
                    <div class="sp-content">
						<?php 
                            if($txtcat_id==0)
                               echo GetProductList($txtcat_id, "and iSID=$sol_id");
                            else
    					       echo GetCategoryList($sol_id);
						?>
					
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
</body>
</html>

