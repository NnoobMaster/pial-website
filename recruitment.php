<?php 
include "includes/common_front.php";

$done='';

if(isset($_GET['done']) && !empty($_GET['done']))
{
	$done = $_GET['done'];
}


$CAREERS_POSTIONS = array("Sales Manager"=>"Sales Manager");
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
                                        <h2 class="page-title">Title<!-- <sup>TM</sup>? --></h2>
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
						<li>Recruitment</li>
					</ul>
                </div>
            </div>
        </div>
		
        <!--international about-->
        <div id="pial-careers">
            <div class="container">
				
					<!-- <div class="clear"></div> -->
					
					<!--<h4>Career &amp; Job Opportunities at PIAL</h4>
					<p>If you think you are ready to be part of a dynamic, fast growing Irrigation company in India and
					where passion meets careers, PIAL is the place for you.</p>-->
					<div id="pial-outer-block" class="career-position new-postions">
						<!-- <h5 class="gray-text-head">PRESENT OPENING</h5><br> -->
		                <div id="pial-testimonial">
		                	<div class="col-md-12 pial-heading">
    	                        <h2>Title</h2>
    	                    </div>
    		                <h6>Lorem ipsum dolor sit amet, consectetur adipisicing elit</h6>
		                
			                <div class="row clear">

								<div class="col-md-12 col-sm-12 col-xs-12">

									<div class="inner-blocks col-md-12 col-sm-12 col-xs-12">

										<h4>Team Leader</h4>

										<p><strong>Location</strong>: Guwahati, Assam</p>

										<p>Will be responsible for achieving AOP target, keeping growth  and profitability in mind, will conduct various demand generation activities like farmer’s meet/ webinar/seminar/Govt.official meet.</p>


										<p><strong>Prerequisites</strong>: Agri Graduate with 5-7yrs. Of experience in Agri input business. Must know Asamese. Willing to travel.</p>
										<div  class="apply-now">
										  <a href="">Apply Now</a>
										</div>

									</div>
									<!------------------------------------>
									<div class="inner-blocks col-md-12 col-sm-12 col-xs-12">

										<h4>Project Engineer</h4>
										<p><strong>Location</strong>: HO,Kolkata,WB</p>

										<p>Will be responsible bring project business.</p>


										<p><strong>Prerequisites</strong>: Dip/BE with 5yrs. of experience in project sales.</p>
										<div  class="apply-now">
										  <a href="">Apply Now</a>
										</div>
									</div>
									<!------------------------------------>

									<div class="inner-blocks col-md-12 col-sm-12 col-xs-12">

										<h4>Business Development Manager(B2B Sales)</h4>
										<p><strong>Location</strong>: HO, Kolkata, WB</p>

										<p>To bring business through various Institutions closely working with farmers directly and leverage integrating MI technology benefitting to their customers/farmers.  </p>


										<p><strong>Prerequisites</strong>: Agri Graduate with 7-10 Years of Industry experience in sales or business development in Agri domain. </p>
										<div  class="apply-now">
										  <a href="">Apply Now</a>
										</div>
									</div>
									<!------------------------------------>


								

								</div>
			                </div>
	                    </div>
                    </div>



    				<p id="SHOW_MESSAGE"></p>
                    <div id="pial-testimonial" class="apply_now">
                    	<div class="col-md-12 pial-heading">
                            <h2>Apply Now</h2><br>
                        </div>
                    </div>
    									                

    				<form id="careers_form" class="careers-form" method="post" action='send_cv.php' enctype="multipart/form-data" onSubmit="return Validate();">
    					<div class="input-bx">
    						<label class="form-lab">Name</label>
    						<input type="text" class="in-bx" required name="txtname" id="txtname" value="" />
    					</div>
    					<div class="input-bx">
    						<label class="form-lab">Email</label>
    						<input type="email" class="in-bx" required name="txtemail" id="txtemail" value="" />
    					</div>
    					<div class="input-bx space-m">
    						<label class="form-lab">Phone Number</label>
    						<input type="text" class="in-bx" required name="txtphone" onkeypress="return numbersonly(event);" id="txtphone" value="" />
    					</div>
    					<!---<div class="input-bx">
    						<label class="select-icon">
    							<?php // echo FillCombo('', 'cmbposition', 'COMBO', "required", '-4', $CAREERS_POSTIONS, 'oninvalid="this.setCustomValidity(\'Please Select a Job position\')"', "in-bx" ); ?>
    						</label>
    					</div>-->
    					<div class="input-bx position-outer">
    						<i class="fa fa-chevron-down" aria-hidden="true"></i>
    						<?php echo FillCombo('', 'cmbposition', 'COMBO', "required", '-4', $CAREER_POSITIONS, 'oninvalid="this.setCustomValidity(\'Please Select a Job position\')"', "in-bx" ); ?>
    						<!--<select id="positionBtn" class="in-bx" name="position" id="position">
    							  <option>Position</option>
    							  <option>Team Leader - Guwahati</option>
    							  <option>Team Leader -  Shillong/Silchar</option>
    							  <option>Project Engg. - Kolkata</option>
    							  <option>Sr.Area Manager - Patna</option>
    							  <option>Regional Manager - Hyderabad</option>
    							  <option>Sr. Manager-F&A -  Kolkata</option>
    							  <option>AGM- Institutional Business - Kolkata</option>
    							  <option>Sr.Executive-Export -Kolkata</option>
    							  <option>Manager- Commercial -  Butibori</option>
    							  <option>Service Engg.(for East Plantation team) - Dibrugarh, Tezpur</option>
    							  <option>Team leader - Nagpur</option>
    							  <option>State Head- North - Delhi</option>
    							  <option>DGM-West(MH,JBL,BPL,&IND) - BH MH & Territory in charge JBL,IND & BPL</option>
    						</select>-->
    					</div>
    					<div class="input-bx">
    						<div id="yourBtn" onclick="getFile()">Upload a CV</div>
    						<div style='height: 0px;width: 0px; overflow:hidden;'>
    							<input required="" id="upfile" oninvalid="this.setCustomValidity('Please upload your CV')" type="file" name="txtfile_cv" onchange="sub(this, 'D')" />
    						</div>
    						<p>Accepted file type: PDF, DOC, DOCX</p>
    					</div>
    					<div class="input-bx">
    						<div id="yourBtn-2" onclick="getFiles()">Upload a Cover Letter</div>
    						<div style='height: 0px;width: 0px; overflow:hidden;'><input id="upfile-2" required="" oninvalid="this.setCustomValidity('Please upload a cover letter')" type="file" name="txtfile_letter" onchange="subs(this, 'D')" /></div>
    						<p>Accepted file type: PDF, DOC, DOCX</p>
    					</div>
    					<div class="clear"></div>
    					<div class="input-bx btn-center">
    						<label class="send-btns-label">
    							<input type="submit" name="submit" value="Send" class="send-btns" />
    						</label>
    					</div>
    					<div class="clear"></div>
    					<!--<label class="send-btns-label">
    					    <input type="submit" name="submit" value="Send" class="send-btns" />
    					</label>-->
    				</form>
            </div>
        </div>
	</div>
	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	
	<?php include("_footer.php");?> 
    <?php include("_footer-include.php");?> 
	<script>
		function Validate()
		{
			var err = 0;
			var ret_value = false;

			if(err==0)
				ret_value = true;
		}

	$(document).ready(function(){
		$("#SHOW_MESSAGE").hide();

		var done = "<?php echo $done; ?>";

		if(done=='1')
		{
			$("#SHOW_MESSAGE").html("<h4 align='center'>Thank You for applying!</h4>");
			$("#SHOW_MESSAGE").show();
			$("#careers_form").hide();
		}

		if(done=='2' || done=='3')
		{
			$("#SHOW_MESSAGE").html("<h4 align='center'>Something Went Wrong. Please Try again later!</h4>");
			$("#SHOW_MESSAGE").show();
		}

	});

		function getFile() {
		  document.getElementById("upfile").click();
		}

		function sub(fileInput, type) {
		  var filePath = fileInput.value; 
		  //var file = fileInput.value;
		  var fileName = filePath.split("\\");
		  document.getElementById("yourBtn").innerHTML = fileName[fileName.length - 1];

		  const fsize = fileInput.files.item(0).size; 
		  const file = Math.round((fsize / 1024));
		  console.log(fsize);
		  
		  // Allowing file type 
		  var allowedExtensions='';
		  if(type=='I')
		  	allowedExtensions = /(\.jpeg|\.png|\.jpg)$/i; 
		  else if(type=='D')
		  	allowedExtensions = /(\.doc|\.docx|\.pdf)$/i; 
		  else if(type=='A')
		  	allowedExtensions = /(\.jpeg|\.png|\.jpg|\.doc|\.docx|\.pdf)$/i;
		    
		  if (!allowedExtensions.exec(filePath)) { 
		      alert('Invalid file type'); 
		      fileInput.value = ''; 
		      document.getElementById("yourBtn").innerHTML = '';
		      return false; 
		  }
		  else if (file >= 4096) { 
		  	// The size of the file. 
		      alert("File too Big, please select a file less than 4mb"); 
		  }

		  //document.myForm.submit();
		  //event.preventDefault();
		}
		
		function getFiles() {
		  document.getElementById("upfile-2").click();
		}

		function subs(fileInput, type) {
		  var filePath = fileInput.value; 
		  //var file = fileInput.value;
		  var fileName = filePath.split("\\");
		  document.getElementById("yourBtn-2").innerHTML = fileName[fileName.length - 1];

		  const fsize = fileInput.files.item(0).size; 
		  const file = Math.round((fsize / 1024));
		  console.log(fsize);
		  
		  // Allowing file type 
		  var allowedExtensions='';
		  if(type=='I')
		  	allowedExtensions = /(\.jpeg|\.png|\.jpg)$/i; 
		  else if(type=='D')
		  	allowedExtensions = /(\.doc|\.docx|\.pdf)$/i; 
		  else if(type=='A')
		  	allowedExtensions = /(\.jpeg|\.png|\.jpg|\.doc|\.docx|\.pdf)$/i;
		    
		  if (!allowedExtensions.exec(filePath)) { 
		      alert('Invalid file type'); 
		      fileInput.value = ''; 
		      document.getElementById("yourBtn-2").innerHTML = '';
		      return false; 
		  }
		  else if (file >= 4096) { 
		  	// The size of the file. 
		      alert("File too Big, please select a file less than 4mb"); 
		  }

		  //document.myForm.submit();
		 // event.preventDefault();
		}
		
	</script>
</body>
</html>