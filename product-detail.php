<?php
include "includes/common_front.php";

$fileNAME = basename($_SERVER['SCRIPT_FILENAME']);


if(URL_REWRITTING=='ON')
{
	if(isset($_GET['idstr'])) {
		$idurlname = $_GET['idstr'];
		$txtprodid = GetIDFromSeo($idurlname, 'iProdID', 'product');
	}
	else
		ForceOut();
}
else
{
	if(isset($_GET['id'])) 
		$txtprodid = $_GET['id'];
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
    <?php echo GetSEOFromTable('Product', 'iProdID', $txtprodid, 'product', $ACTUAL_LINK); ?> 
    <!--  -->
    <?php include("_head-include.php");?> 
</head>
<body>
	<?php include("_tag-manager-body.php");?> 
	<div id="page">
    	<!--header-->
    	<?php include("_header.php");?> 
    	
    	<?php 
			$q = "select * from product where cStatus='A' and iProdID=".$txtprodid;
			$r = sql_query($q, 'PROD_DETAIL.72');

			$o = sql_fetch_object($r);
			$prod_id = $o->iProdID;
			$cat_id = $o->iCatID;
			$sol_id = $o->iSID;
			$prod_tm = ($o->cIsTrademark=="Y")?'&#8482;':'';
			$prod_name =  db_output($o->vName).$prod_tm;
			$prod_urlname =  db_output($o->vUrlName);
			$prod_desc = db_output($o->vDesc);
			//---------
			$prod_application = db_output2($o->vApplication);
			$prod_feat = db_output2($o->vKeyFeatures);
			$prod_attr = db_output2($o->vAttributes);
			$prod_spec = db_output2($o->vSpec);
			$prod_other = db_output2($o->vOtherSpec);
			$prod_techspec = db_output2($o->vTechSpec);
			$prod_techimg = db_output($o->vTechPic);
			$txtcaturlname = GetXFromYID("select vUrlName from category where iCatID=".$cat_id);

			$sol_prod = GetXFromYID("select cIsProduct from category where iCatID=$cat_id");
			$sol_urlname = GetParentSolutionDetails($sol_id);

			if(URL_REWRITTING=='ON')
				$sol_url = GetSeoURL($sol_id, 0, substr($sol_urlname, 0, -1), '');
			else
				$sol_url = SITE_ADDRESS.'solution-disp.php?id='.$sol_id;
			//---------

			(!empty($o->vDoc))?$prod_doc = PRODUCT_DOC_PATH.db_output($o->vDoc): $prod_doc='#';

			if(URL_REWRITTING=='ON')
				$disp_url = ($sol_prod=='N')?GetSeoUrl($cat_id, $sol_id, $txtcaturlname, 'CAT'):'#';
			else
			    $disp_url = ($sol_prod=='N')?'product-disp.php?id='.$cat_id:'#';

			$sol_name = db_output(GetXFRomYID("select vName from solutions where iSID=".$sol_id));
			$cat_name = db_output(GetXFRomYID("select vName from category where iCatID=".$cat_id));
			$cover = db_output(GetXFRomYID("select vCoverPic from category where iCatID=".$cat_id));
			(!empty($o->vCoverPic))? $cover_img = CATEGORY_IMG_PATH.$cover : $cover_img= SITE_ADDRESS.'images/slider-3.jpg';

		?>
		<!--slider-->
        <aside id="pial-hero" class="pial-banner">
            <div class="flexslider flex-re">
                <ul class="slides">
                    <li style="background-image: url(<?php echo $cover_img; ?>);">
                        <div class="overlay"></div>
                        <div class="container">
                            <div class="row">
                                
                                    <div class="slider-text-inner">
                                        <h2 class="page-title" id="h"><?php echo $prod_name; ?></h2>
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
						<li><a href="<?php echo $sol_url; ?>"><?php echo $sol_name; ?></a></li>
						<?php if($cat_id != 0) { ?>
						<li><a href="<?php echo $disp_url; ?>"><?php echo $cat_name; ?></a></li>
						<?php } ?>						
						<?php echo ($sol_prod=='N')?'<li>'.$prod_name.'</li>':''; ?>
						<?php //echo '<li>'.$prod_name.'</li>'; ?>
					</ul>
                </div>
            </div>
        </div>
		
        <div id="pial-detail">
            <div class="container">
				<div class="row clear">
					<div class="product-container">
						<div class="product-imgs">
							<div class="pic">
								<div id="carousel" class="carousel slide" data-interval="0" data-ride="carousel">
                    				<div class="carousel-inner">
								<?php
									echo ProductLargeImage($txtprodid);
								?>
                        	
                    				</div>
                				</div>

                <div class="clearfix">
                    <div id="thumbcarousel" class="carousel slide" data-interval="0" data-ride="carousel">
                        <div class="carousel-inner">
                            <div class="item active">
                               <?php echo ProductThumbImage($txtprodid); ?>
                            </div>
                        </div>
                        <!--<a class="left carousel-control" href="#thumbcarousel" role="button" data-slide="prev">
                            <span class="glyphicon glyphicon-chevron-left"></span>
                        </a>
                        <a class="right carousel-control" href="#thumbcarousel" role="button" data-slide="next">
                            <span class="glyphicon glyphicon-chevron-right"></span>
                        </a>-->
                    </div>
                </div>
							</div>
						</div>
						
					
						<div class="mob-tabs-box">
							<!--<h4><?php //echo $prod_name; ?></h4>-->
							<p><?php echo $prod_desc; ?></p>
							
							<?php  if(!empty($o->vDoc)){ ?>
							<a href="<?php echo $prod_doc; ?>" class="btn btn-download"><i class="fa fa-download" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;DOWNLOAD BROCHURE</a>
							<?php } ?>
							<a href="" data-toggle="modal" data-target="#productform" class="btn btn-primary">GET IN TOUCH</a>
						</div>
						<div class="product-descr">
							<div class="hide-box">
								<!--<h4><?php //echo $prod_name; ?></h4>-->
								<p><?php echo $prod_desc; ?></p>
								
								<?php  if(!empty($o->vDoc)){ ?>
								<a href="<?php echo $prod_doc; ?>" target="_blank" class="btn btn-download"><i class="fa fa-download" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;DOWNLOAD BROCHURE</a>
								<?php } ?>
								<a href="" data-toggle="modal" data-target="#productform" class="btn btn-primary">GET IN TOUCH</a>
							</div>
							<div class="tabs-box">
								<div class="tab-block" id = "tab-block">
  
								  <ul class="tab-mnu">
								  	<?php 
								  		echo ProductTabs($prod_attr, $prod_application,$prod_feat, $prod_spec, $prod_other, $prod_techspec, $prod_techimg);

								  	?>
									
									
								  </ul>
								  
								  <div class="tab-cont">
									<?php 
								  		echo ProductTabPane($prod_attr, $prod_application,$prod_feat, $prod_spec, $prod_other, $prod_techspec, $prod_techimg);
								  	?>

								  </div>

								</div>

							</div>
						</div>
						
						
					</div>
				</div>
			
			
			
                <div class="row clear">
					<div class="products-view">
						<?php 
							echo ProductFooterImages($txtprodid);
						?>
						
						
						<div class="clearfix"></div>
					</div>
                </div>
            </div>
        </div>
	</div>
	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	<!-- Modal -->
	<div class="modal fade" id="productform" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel">Please fill following details</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		  </div>
		  <div class="modal-body">
			<div class="form-block">
				<form method="post" id="contact_frm" class="contact-form" action="<?php echo SITE_ADDRESS."send_email3.php"; ?>" onsubmit="return Validate();">
					<label class="con-form-lab">Full Name</label>
					<input type="hidden" name="txtpid" id="txtpid" value="<?php echo $txtprodid; ?>" class="input-box">
					<input type="hidden" name="txtproductname" id="txtproductname" value="<?php echo $prod_name; ?>" class="input-box">
					<input type="hidden" name="txturlname" id="txturlname" value="<?php echo $prod_urlname; ?>" class="input-box">
					<input type="text" name="txtname" id="txtname" required="required" class="input-box">
				<!--	<label class="con-form-lab">Product</label>
					<select id="txtsubject" name="txtsubject" class="sel-sub input-box" required="">
					  <option value="">- Choose a product -</option>
					  <option value="sales">Sales</option>
					  <option value="partner">Become a Partner</option>
					  <option value="join-us">Join Us</option>
					  <option value="support">Support</option>
					  <option value="other">Other</option>
					</select>
					input type="text"  id="" required="" class="input-box"/-->
					<label class="con-form-lab">Email</label>
					<input type="email" class="input-box" name="txtemail" id="txtemail" required="required">
					<label class="con-form-lab">Phone Number</label>
					<input type="text" class="input-box" required="required" name="txtphone" id="txtphone" onkeypress="return numbersonly(event);">
					<label class="con-form-lab">City</label>
					<input type="text" class="input-box" required="required" name="txtcity" id="txtcity">
					<label class="con-form-lab">Message</label>
					<textarea rows="3" class="input-box" required="required" name="txtmessage" id="txtmessage"></textarea>
					
					<div class="col-12">
					  <div class="recaptcha-holder">
					    <div id="recaptcha" class="g-recaptcha" data-sitekey="6Lc6dFsaAAAAAH_3hybN2GDkn10_20XFe_pUrfpB" style="transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0;"> </div>
					  </div>
					  <span id="recaptcha_span" style="color: red;"></span>
					</div>
					
					<input type="submit" class="submit-btn " value="SUBMIT" name="submit" style="margin:15px 0 0 0;">
				</form>
			</div>
		  </div>
		</div>
	  </div>
	</div>
	
	<?php include("_footer.php");?> 
    <?php include("_footer-include.php");?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
		<script>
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
			$(document).ready(function(){
			  
			  var tabWrapper = $('#tab-block'),
				  tabMnu = tabWrapper.find('.tab-mnu  li'),
				  tabContent = tabWrapper.find('.tab-cont > .tab-pane');
			  
			  tabContent.not(':first-child').hide();
			  
			  tabMnu.each(function(i){
				$(this).attr('data-tab','tab'+i);
			  });
			  tabContent.each(function(i){
				$(this).attr('data-tab','tab'+i);
			  });
			  
			  tabMnu.click(function(){
				var tabData = $(this).data('tab');
				tabWrapper.find(tabContent).hide();
				tabWrapper.find(tabContent).filter('[data-tab='+tabData+']').show(); 
			  });
			  
			  $('.tab-mnu > li').click(function(){
				var before = $('.tab-mnu li.active');
				before.removeClass('active');
				$(this).addClass('active');
			   });
			   
			   
			   //slider mob touch 
				$(".carousel").on("touchstart", function(event){
						var xClick = event.originalEvent.touches[0].pageX;
					$(this).one("touchmove", function(event){
						var xMove = event.originalEvent.touches[0].pageX;
						if( Math.floor(xClick - xMove) > 5 ){
							$(this).carousel('next');
						}
						else if( Math.floor(xClick - xMove) < -5 ){
							$(this).carousel('prev');
						}
					});
					$(".carousel").on("touchend", function(){
							$(this).off("touchmove");
					});
				});
			  
			});
		</script>
		<script type="text/javascript">
			$(document).ready(function(){
				$(".tab-mnu li").first('li').addClass('active');
			});
		</script>
</body>
</html>

