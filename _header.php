<?php
	//$NO_REDIRECT=1;
	
	//include "includes/common.php";
	
	$fileNAME = basename($_SERVER['SCRIPT_FILENAME']);	

	// echo $fileNAME;
	
	
	
	$home = ($fileNAME == 'index.php')?' class="active"':'';
	
	$about = ($fileNAME == 'about-us.php')?' active':'';
	
	$product = ($fileNAME == 'product-detail.php' || $fileNAME == 'product-disp.php')?' active':'';
	
	$appl = ($fileNAME == 'application-list.php' || $fileNAME == 'application-disp.php')?' active':'';
	
	$crop = ($fileNAME == 'crop-manual-list.php' || $fileNAME == 'crop-manual.php')?' active':'';
	
	$news = ($fileNAME == 'careers.php')?' active':'';
	
	$contact = ($fileNAME == 'contact-us.php')?' active':'';
	
	$export  = ($fileNAME == 'export.php')?' active':'';

	$cbms  = ($fileNAME == 'cbms.php')?' active':'';
	
	
	
	$cookie_name = "cookie1";
	
	$cookie_value = "set";
	
	setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day
	
	
	
	?>
<div id="google_translate_element"></div>

<nav class="pial-nav" role="navigation">
	<div class="top-menu">
		<div class="container">
			<div class="row">
				<div class="col-xs-12">
					<div class="top">
						<div class="row">
							<div id="pial-logo" class="logo"><a href="<?php echo SITE_ADDRESS."index.php"; ?>"><img src="<?php echo SITE_ADDRESS."images/logo.png"; ?>" alt="Premier Irrigation Adritec Private Limited - logo"></a></div>
							<div class="right-header">
								<img src="<?php echo SITE_ADDRESS."images/kissan.jpg"; ?>" class="kissan" >
								<div class="loc top-info">
									<a href="mailto:sales@pial.in">
										<span class="icon"><i class="icon-mail"></i></span>
										<p>sales@pial.in</p>
									</a>
								</div>
								<div class="num top-info">
									<a href="tel:+913340121111">
										<span class="icon phone"><i class="icon-phone"></i></span>
										<p>(033) 40121111</p>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="menu-wrap">
			<div class="container">
				<div class="row">
					<div class="col-xs-12">
						<div class="menu-1">
							<ul class="menu-bar">
								<li <?php echo $home ?> ><a href="<?php echo SITE_ADDRESS."index.php"; ?>">Home</a></li>
								<li class="<?php echo $about ?>">
									<a href="<?php echo SITE_ADDRESS."about-us.php"; ?>">About Us</a>
								</li>
								<li class="<?php echo $cbms; ?>">
									<a href="<?php echo SITE_ADDRESS."cbms.php"; ?>" >CBMS</a>
								</li>
								<li class="has-dropdown <?php echo $export ?>">
									<a>Services</a>
									<ul class="dropdown">
										<li><a href="<?php echo SITE_ADDRESS."export.php"; ?>"> Export</a></li>
										<li><a href="<?php echo SITE_ADDRESS."subsidy.php"; ?>"> Subsidy</a></li>
										<li><a href="<?php echo SITE_ADDRESS."non-subsidy.php";?>"> Non-Subsidy</a></li>
										<li><a href="<?php echo SITE_ADDRESS."plantation.php"; ?>"> Plantation</a></li>
									</ul>
								</li>
								<li class="has-megamenu <?php echo $product ?>" >
									<a >Products</a>
									<ul class="megamenu clear">
										<!-- Desktop--> 
										<div class="tab-wrapper" id="myTab">
											<div class="tab-menu">
												<?php
													echo GetSolutionsideMenu();//solution menulist(left);
												?>
											</div>
											<div class="tab-content-wrapper">
												<?php 
													echo GetSolutionCategoryMenu2();
												?>											
											</div>
											<div class="clear"></div>
										</div>
										<div class="mob-megamenu">
											<?php  
												$str ='';
												
												   $sol_q = "select iSID, vName, vUrlName from solutions where cStatus='A'";
												
												   $sol_r = sql_query($sol_q, "CUSTOM.201");
												
												
												
												   echo '<ul class="level-1">';
												
												     
												
												     if(sql_num_rows($sol_r)){
												
												
												
												     while ($parent = sql_fetch_assoc($sol_r)) {
												
												       $txtsolid = $parent['iSID'];
												
												       $txtname = $parent['vName'];

												       $txturlname = $parent['vUrlName'];
												
												       $has_sub = 'has-sub';
												
												       
												
												      	$prod_q = "select iProdID, vName, iCatID, vUrlName from product where iSID=".$txtsolid;
												
												      	$prod_r = sql_query($prod_q, 'CUSTOM.138');
												
												
												
												       echo '<li class="'.$has_sub.' sub-main"><a href="#">'.$txtname.'</a>';
												
												     	
												
												     	if(sql_num_rows($prod_r))
												
												     	{
												
												     		echo '<ul class="sub">';
												
												     		while ($product = sql_fetch_assoc($prod_r)) {
												
												     			$prodid = $product['iProdID'];
												
												     			$prodname = $product['vName'];

												     			$prodcatid = $product['iCatID'];

												     			$produrlname = $product['vUrlName'];
													
																if(URL_REWRITTING=='ON')
				     												$prod_url = GetSeoURL($prodid, $prodcatid, $produrlname, "PROD");
				     											else
				     												$prod_url = SITE_ADDRESS.'product-detail.php?id='.$prodid;
				
				     											echo '<li><a href="'.$prod_url.'">'.$prodname.'</a></li>';
												
												
												
												     		}
												
												     		echo '</ul>';
												
												     	}

												     	echo '</li>';
												
												   	}
												
												   }
												
												   echo '</ul>';
												
												
												
												
												
												?>
										</div>
									</ul>
								</li>
								<li class="has-dropdown <?php echo $appl ?>">
									<a >Applications/ Solutions</a>
									<ul class="dropdown">
										<?php echo GetApplicationMenu()?>
									</ul>
								</li>
								<li class="has-dropdown <?php echo $crop ?>">
									<a >Crop Manual</a> <!-- href="crop-manual-list.php -->
									<ul class="dropdown">
										<?php 
											echo GetCropManualMenu();
										?>
									</ul>
								</li>
								<li class="has-dropdown <?php echo $crop ?>">
									<a >CSR</a> <!-- href="crop-manual-list.php -->
									<ul class="dropdown csr-drop">
										<li><a href="csr_policy.php">Policy</a></li>
										<li><a href="csr_comittee.php">Commitee</a></li>
									</ul>
								</li>
								<li class="<?php echo $news ?>"><a href="careers.php">Careers</a></li>
								<li class="<?php echo $contact ?>"><a href="<?php echo SITE_ADDRESS."contact-us.php"; ?>">Contact</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</nav>