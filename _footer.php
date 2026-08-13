<footer id="pial-footer" role="contentinfo">
	<div class="overlay"></div>
    <div class="container">
        <div class="row row-pb-md">
            <div class="col-md-4 pial-widget">
                <h3>Head Office</h3>
                <ul class="pial-footer-links">
                    <li style="font-size: 15px;">Premier Irrigation Adritec Pvt Ltd.<br />
                    17-1C, Alipore Road, Kolkata – 700027<br />West Bengal,India </li>
                </ul>
                 <p><i class="icon-phone"></i> <a style="color:#fff;font-size: 15px;" href="tel:+913340121111" target="_blank">(033) 40121111</a></p>
                    
                 <p><i class="icon-mail"></i> <a style="color:#fff;font-size: 15px;" href="mailto:sales@pial.in" target="_blank">sales@pial.in</a></p>  
                 
                 <p><i class="fa fa-whatsapp" aria-hidden="true"></i> <a style="color:#fff;font-size: 15px;" href="https://api.whatsapp.com/send?phone=+918420010111&text=Hi" target="_blank">+91 8420010111</a></p>
                 
                 <p style="color:#fff;font-size: 15px;">Contact us on our toll-free number : <a style="color:#fff;" href="tel:18005724373" target="_blank">18005724373</a></p>  
                 <!--<p style="color:#fff;font-size: 15px;">For enquiries, give us a missed call on <a style="color:#fff;" href="tel:+917290021720" target="_blank">7290021720</a></p>  -->
                 <p style="color:#fff;font-size: 15px;">For enquiries, give us a missed call on <a style="color:#fff;" href="tel:+919818728004" target="_blank">9818728004</a></p>  
                   
                 <br>
                <ul class="pial-footer-links">
                    <li style="    font-size: 30px;">
                    <a target="_blank" href="https://www.facebook.com/Premier-Irrigation-Adritec-101878648287550/">
                        <i class="icon-social-facebook"></i>
                    </a>
                    <a target="_blank" href="https://www.youtube.com/channel/UC6CBfYh94Zno_oaXyD9Rp0w">
                        <i class="icon-youtube"></i>
                    </a>
                    <a target="_blank" href="https://www.linkedin.com/company/premier-irrigation-adritec-limited/"><i class="icon-social-linkedin"></i>
                    </a>
                    <a target="_blank" href="https://www.instagram.com/premierirrigationadritec/"><i class="fa fa-instagram"></i>
                    </a>
                     <a target="_blank" href="https://twitter.com/PremierIrr38563"><i class="fa-brands fa-x-twitter"></i>
                    </a>
                    </li>
                     
                </ul>
                
               
                 <p>CIN number: U01401WB2007PTC117066</p>
            </div>
             <div class="col-md-3 pial-widget">
                <h3>Our Products</h3>
                
                    <div class="pial-footer-links a-box" style="font-size: 15px;">
                         <?php echo GetSolutionsideMenu('1')?>
                        <!-- <li><a href="solution-disp.php?id=1">Sprinkler Irrigation</a></li>
                        <li><a href="solution-disp.php?id=2">Drip Irrigation</a></li>
                        <li><a href="crop-manual-list.php">Crop Manual</a></li>
                        <li><a href="#">Pipings</a></li> -->
                        <!--<li><a href="contact-us.php">Contact us</a></li>-->
                    </div>
               
            </div>
            <div class="col-md-2 pial-widget " style="font-size: 15px;">
                <h3>Useful Links</h3>
              
                    <div class="pial-footer-links a-box">
                        <a onclick="GoToPage('<?php echo SITE_ADDRESS.'about-us.php'; ?>')" href="<?php echo SITE_ADDRESS.'about-us.php'; ?>">About</a>
                        <a href="javascript:;" onclick="GoToPageNew('http://www.premierworld.com/',1)" >Group Premier</a>
                        <a onclick="GoToPage('<?php echo SITE_ADDRESS.'careers.php'; ?>')" href="<?php echo SITE_ADDRESS.'careers.php'; ?>">Careers</a>
                        <a onclick="GoToPage('<?php echo SITE_ADDRESS.'privacy-policy.php/'; ?>')" href="<?php echo SITE_ADDRESS.'privacy-policy.php'; ?>">Privacy Policy</a>
                        <a onclick="GoToPage('<?php echo SITE_ADDRESS.'terms-and-conditions.php/'; ?>')" href="<?php echo SITE_ADDRESS.'terms-and-conditions.php'; ?>">Terms & Conditions</a>
                        <a onclick="GoToPage('<?php echo SITE_ADDRESS.'contact-us.php/'; ?>')" href="<?php echo SITE_ADDRESS.'contact-us.php'; ?>">Contact us</a>
                    </div>
                    
                    <!-- <ul class="pial-footer-links">
                         <li><a onclick="GoToPage('about-us.php')" href="about-us.php">About</a></li>
                        <li><a href="javascript:;" onclick="GoToPageNew('http://www.premierworld.com/',1)" >Group Premier</a></li>
                        <li><a onclick="GoToPage('careers.php')" href="careers.php">Careers</a></li>
                     <li><a href="#">Terms & Conditions</a></li>
                        <li><a onclick="GoToPage('privacy-policy.php/')" href="privacy-policy.php">Privacy Policy</a></li>
                        <li><a onclick="GoToPage('contact-us.php/')" href="contact-us.php">Contact us</a></li>
                    </ul>
                -->
            </div>
           <div class="col-md-3 pial-widget">
                <!--<h3>Subscribe Newsletter</h3>
                <form class="contact-form">
                    <div class="form-group">
                        <label for="name" class="sr-only">Name</label>
                        <input type="name" class="form-control" id="name" placeholder="Name">
                    </div>
                    <div class="form-group">
                        <label for="email" class="sr-only">Email</label>
                        <input type="email" class="form-control" id="email" placeholder="Email">
                    </div>
                     
                    <div class="form-group">
                        <input type="submit" id="btn-submit" class="btn btn-primary btn-send-message btn-md k-btn" value="SUBSCRIBE">
                    </div>
                </form>-->
                <img src="<?php echo SITE_ADDRESS.'images/iso-logo.jpg'; ?>" class="iso-img" />
            </div> 
        </div>
    </div>
    <div class="copyright">
        <div class="text-center">
            <p>Copyright &copy;<?php echo date('Y');?> All rights reserved | Premier Irrigation Adritec</p>
        </div>
    </div>
</footer>

<script>
    function GoToPageNew(page, tab=0)
    {
        if(page!='')
        {
            if(tab==0)
                window.location.href=page;
            else if(tab==1)
                window.open(page);
        }
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>



<?php if(!isset($_COOKIE[$cookie_name]) ){ ?>

<div class="bck-clr">
	<div class="container ">
		<div class="cookies">
			<p>PIAL uses cookies to give you the best experience on our website. We'll assume you're ok with this, but you can opt-out if you wish. &nbsp;&nbsp; <button class="btn-cookie">Accept</button>&nbsp; &nbsp; <a href="#"><u>Learn more</u></a> </p>
		</div>
	</div>
</div>

<?php } ?>

<div id="chatomate-whatsapp-65a8d999aa1e0b73f2c16460"></div>
<script src="https://static.omni.tatatelebusiness.com/whatsapp-widget/whatsapp-webChat.js" ></script>

