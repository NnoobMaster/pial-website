<?php
include "includes/common_front.php";

$fileNAME = basename($_SERVER['SCRIPT_FILENAME']);

if(URL_REWRITTING=='ON')
{
	if(isset($_GET['idstr'])) {
		$idurlname = $_GET['idstr'];
		$txtcatid = GetIDFromSeo($idurlname, 'iCatID', 'category');
	}
	else
		ForceOut();
}
else
{
	if(isset($_GET['id'])) 
		$txtcatid = $_GET['id'];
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
    <?php echo GetSEOFromTable('Category', 'iCatID', $txtcatid, 'category', $ACTUAL_LINK); ?> 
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
			$q = "select * from category where cStatus='A' and iCatID=".$txtcatid;
			$r = sql_query($q, 'PROD_DISP.71');

			$o = sql_fetch_object($r);
			$cat_id = $o->iCatID;
			$sol_id = $o->iSID;
            $sol_prod = $o->cIsProduct;
            $sol_tm = ($o->cIsTrademark=="Y")?'&#8482;':'';
			$sol_name = db_output(GetXFRomYID("select vName from solutions where iSID=".$sol_id));
			$cat_name =  db_output($o->vName).$sol_tm;
			$sol_urlname = GetParentSolutionDetails($sol_id);
			(!empty($o->vCoverPic))? $cover_img = CATEGORY_IMG_PATH.$o->vCoverPic : $cover_img= 'images/slider-33.jpg';

			if(URL_REWRITTING=='ON')
				$sol_url = GetSeoURL($sol_id, 0, substr($sol_urlname, 0, -1), '');
			else
				$sol_url = SITE_ADDRESS.'solution-disp.php?id='.$sol_id;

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
                                        <h2 class="page-title"><?php echo $cat_name; ?></h2>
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
						<li><a href="<?php echo $sol_url; ?>"><?php echo $sol_name; ?></li>
						<li><a href="#"><?php echo $cat_name; ?></li>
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
							<div class="icon-p" style="background-image:url(<?php echo SITE_ADDRESS.'images/icon-sprinkles.png'; ?>)"></div>
						</span>
						<h3 class=""><?php echo $cat_name; ?></h3>
                    </div>
					<div class="clear"></div>
                    <div class="sp-content">
						<?php 

                            if($sol_prod=='N')
							     echo GetProductList($cat_id, "and cStatus='A'");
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

