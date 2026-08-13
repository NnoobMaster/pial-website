<?php
$fileNAME = basename($_SERVER['SCRIPT_FILENAME']);	

$home = ($fileNAME == 'index.php')?' class="active"':'';
$about = ($fileNAME == 'international.php')?' active':'';
$dealer = ($fileNAME == 'dealer-network.php')?' class="active"':'';
$green = ($fileNAME == 'green-initiative.php')?' class="active"':'';
$warranty = ($fileNAME == 'warranty.php')?' class="active"':'';
$micro = ($fileNAME == 'sprinklers.php')?' active':'';

//sub menus
$international = ($fileNAME == 'international.php')?' class="active-tab"':'';


?>
<nav class="pial-nav" role="navigation">
    <div class="top-menu">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="top">
                        <div class="row">
                            <div id="pial-logo" class="logo"><a href="index.php"><img src="images/logo.png" alt="Premier Irrigation Adritec Private Limited - logo"></a></div>
                            <div class="loc top-info">
                                <a href="mailto:sales@pial.in">
                                    <span class="icon"><i class="icon-mail"></i></span>
                                    <p>sales@pial.in</p>
                                </a>
                            </div>
                            <div class="num top-info">
                                <a href="tel:+91">
                                    <span class="icon phone"><i class="icon-phone"></i></span>
                                    <p>(033) 40121111</p>
                                </a>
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
                                <li <?php echo $home ?> ><a href="index.php">Home</a></li>
                                <li class="has-dropdown <?php echo $about ?>">
                                    <a >About Us</a>
                                    <ul class="dropdown">
										<li><a href="#">History</a></li>
                                        <li><a <?php echo $international ?> href="international.php">International</a></li>
										<li><a href="#">Group</a></li>
                                    </ul>
                                </li>
								
                                <li class="has-megamenu <?php echo $micro ?>" >
                                	<a >Solutions</a>
                                	<ul class="megamenu clear">
                                    	<li>	
                                        	<ul class="submenu-one">
                                                <li><a class="sub-option" href="#">
													<div class="sub-img">
														<img src="images/article-31.jpg" alt="Landscape Irr." />
														<span>Landscape Irrigation</span>
													</div>
													
												</a></li>
                                                <li><a class="sub-option" href="#">
													<div class="sub-img">
														<img src="images/article-11.jpg" alt="Sportsfield Irr." />
														<span>Sportsfield Irrigation</span>
													</div>
													
												</a></li>
												<li><a class="sub-option" href="#">
													<div class="sub-img">
														<img src="images/article-21.jpg" alt="Industrial Irr." />
														<span>Industrial Irrigation</span>
													</div>
													
												</a></li>
                                                <li><a href="#">Cooling</a></li>
                                                <li><a href="#">Solar Panel Washing</a></li>
                                               
                                            </ul>
                                        </li>
                                        <li>	
                                        	<ul class="submenu">
                                            	<li ><a><img src="images/icon-sprinkles.png" class="menu-icon" alt="icon" />&nbsp; Sprinklers 
													
												</a></li>
                                                <li><a href="#">Pumps</a></li>
                                                <li><a href="#">Irripack</a></li>
                                                <li><a href="#">Superlock HDPE Pipes</a></li>
                                                <li><a href="#">Superlock EXTRA - SLX HDPE Pipes</a></li>
												<li><a href="#">Superlock EXTRA Plus</a></li>
												<li><a href="#">Metal Pipes & Fittings</a></li>
												<li><a href="#">RotoLoc HDPE Pipes</a></li>
												<li><a href="#">QwikLoc HDPE Pipes</a></li>
												<li><a href="#">EasiLoc HDPE Pipes</a></li>
                                            </ul>
                                        </li>
                                        <li>	
                                        	<ul class="submenu">
                                            	<li ><a><img src="images/icon-drop.png" class="menu-icon" alt="icon" /> Drip
													
												</a></li>
                                                <li><a href="#">LLDPE Tubing & Fittings</a></li>
                                                <li><a href="#">Emitters</a></li>
                                                <li><a href="#">InDrip</a></li>
                                                <li><a href="#">Drip In</a></li>
												<li><a href="#">Tapes</a></li>
												<li><a href="#">Foggers</a></li>
												<li><a href="#">Microsprinklers</a></li>
												<li><a href="#">Filters</a></li>
												<li><a href="#">Fertilizer Tanks</a></li>
												<li><a href="#">Venturi</a></li>
												<li><a href="#">Pressure Gauge</a></li>
												<li><a href="#">Valves</a></li>
												<li><a href="#">Insects & Rodents Damage</a></li>
                                            </ul>
                                        </li>
                                        <li>	
                                        	<ul class="submenu">
                                            	<li ><a><img src="images/icon-pipe.png" class="menu-icon" alt="icon" />&nbsp; Piping
													
												</a></li>
                                                <li><a href="#">HDPE Pipes - SEHDPE System</a></li>
                                                <li><a href="#">HDPE Pipes</a></li>
                                                <li><a href="#">PVC Pipes</a></li>                                               
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="has-dropdown"><a>Crop Manual</a>
                                   <ul class="dropdown">
                                        <li><a href="#">Cotton</a></li>
                                        <li><a href="#">Banana</a></li>
                                        <li><a href="#">Sugarcane</a></li>
										<li><a href="#">Tomato</a></li>
                                        <li><a href="#">Sunflower</a></li>
										<li><a href="#">Mango</a></li>
                                        <li><a href="#">Citrus</a></li>
										<li><a href="#">Potato</a></li>
                                        <li><a href="#">Groundnut</a></li>
										<li><a href="#">Coconut</a></li>
                                        <li><a href="#">Cabbage</a></li>
										<li><a href="#">Maize</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Blog</a></li>
								<li><a href="#">Careers</a></li>
                                <li><a href="#">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>