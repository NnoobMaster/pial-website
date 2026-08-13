<?php 
include "includes/common_front.php";
require("includes/_send_mail.php");
//include("includes/class.phpmailer.php");
//include("includes/recaptchalib.php");

//------------------------ Get In Touch with us --------------------------
/*$secret = "6Leb78cUAAAAAAZfDwj9u3D8VTMIvLsJf5O_vm3s";
// empty response
$response = null;
// check secret key
$reCaptcha = new ReCaptcha($secret);

// if submitted check response
if($_POST["g-recaptcha-response"]) {
    $response = $reCaptcha->verifyResponse(
        $_SERVER["REMOTE_ADDR"],
        $_POST["g-recaptcha-response"]
    );
}*/
//$response != null && $response->success

if(isset($_POST['submit']))	
{
	$return_url_page = 'careers.php';	

/*if($response != null && $response->success)  
	{*/
	//return url page
	
	//from should be website domain with prefix as website@.... e.g 'website@teaminertia.com'
	
	$from = 'website@pial.in';
	
	$name = 'Premier Irrigation Adritec';

	$to = 'career@pial.in';
	
	//CC if any write email id with ',' separated
	$CC = 'hr1@pial.in';	
	
	//BCC if any write email id with ',' separated
	$BCC = 'david@teaminertia.com';	

	//form data
	//$replyto = 'no-reply@greenworksglobal.in'; 
	$replyto = $_POST["txtemail"]; 

	$fromName = "Premier Irrigation Adritec";
	$txtEmail = $_POST["txtemail"]; 
	$txtphone = $_POST["txtphone"];
	$txtName = $_POST["txtname"];
	$position = GetXFromYID("select vTitle from job where iJobID = '".$_POST['cmbposition']."'");

	//Subject for admin
	$subject = 'Job Application at Premier Irrigation Adritec'; // any subject
	
	//subject fro user
	$subject_user = 'Job Application Premier Irrigation Adritec'; 

	//Message for admin
	$str = '<html>
			<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
			</head>
			<body>

				<!-- code paste start -->
				<table width="700"  cellpadding="0" cellspacing="0" align="center" yahoo="fix" style="border:0px solid red; font-family:Verdana;">
					<tr>
						<td>
							<table width="100%"  cellpadding="0" cellspacing="0" style="border:1px solid #f2f2f2;">
								<tr>
									<td style="padding:15px 20px; text-align:left; color:#fff; background:#e6e6e6; ">
										<span style="font-family:Verdana; text-align:left; font-size:20px; font-weight:600; color:#3d3936;">Sir/Madam,</span>
									</td>
								</tr>
								<tr>
									<td style="padding:30px 20px; text-align:left; background:#fff; font-family:Verdana; font-size:14px; 
										font-weight:400; line-height:24px; color:#595959;">
										
										<span style="font-family:Verdana; font-size:14px; font-weight:600; color:#3d3936;">
										The following are the enquiry details at pial.in:</span>
										<br>
										<span style="font-family:Verdana; line-height:28px; font-size:14px; font-weight:600; color:#514c48;">Name:</span>
										<span style="font-family:Verdana; font-size:14px; font-weight:400; color:#3d3936;">'.$txtName.'</span>
										<br>
										<span style="font-family:Verdana; line-height:28px; font-size:14px; font-weight:600; color:#514c48;">Email:</span>
										<span style="font-family:Verdana; font-size:14px; font-weight:400; color:#3d3936;">'.$txtEmail.'</span>
										<br>
										<span style="font-family:Verdana; line-height:28px; font-size:14px; font-weight:600; color:#514c48;">Phone No:</span>
										<span style="font-family:Verdana; font-size:14px; font-weight:400; color:#3d3936;">'.$txtphone.'</span>
										<br>
										<span style="font-family:Verdana; line-height:28px; font-size:14px; font-weight:600; color:#514c48;">Position applied for:</span>
										<span style="font-family:Verdana; font-size:14px; font-weight:400; color:#3d3936;">'.$position.'</span>
									</td>
								</tr>
								<tr>
									<td style="padding:0px 0 0px 0; text-align:center; color:#fff; border:0; background:#012f57;">
										<table width="100%" border="0" style="padding:0;">
											<tr>
												<td width="100%" style="padding:0; border:0; text-align:center;">
													<img src="'.IMAGE_PATH.'logo.png" width="200px"/>
												</td>
											</tr>
										</table>
										
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<!-- end -->

			</body>
			</html>';			

	//message for user
	$replystr = "<html class='no-js'>
							<head>
								
								<meta name='viewport' content='width=device-width, initial-scale=1'>
							</head>
							<body>
						<table width='700'  cellpadding='0' cellspacing='0' align='center' yahoo='fix' style='border:0px solid red; font-family:Verdana;'>
								<tr>
									<td>
										<table width='100%'  cellpadding='0' cellspacing='0' style='border:1px solid #f2f2f2;'>
											<tr>
												<td style='padding:0px 0; text-align:center; color:#fff; background:#012f57;'>
													<table width='100%' border='0' style='padding:0;'>
														<tr>
															<td width='35%' style='padding:0 0 0 5px; border:0;'>
																<img src='".IMAGE_PATH."logo.png' width='80px'/>
															</td>
															<td style='padding:0; border:0;'>
																<span style='font-family:Verdana; font-size:34px; font-weight:600; color:#fff;'>
																Thank you!</span>
															</td>
														</tr>
													</table>
												</td>
											</tr>
											<tr>
												<td style='padding:40px 20px 40px 20px; text-align:center; background:#fff; font-family:Verdana; font-size:14px; 
													font-weight:400; line-height:24px; color:#595959;'>
													
													
													<span style='font-family:Verdana; text-align:left; font-size:18px; font-weight:600; color:#595959; line-height:24px;'>
													Dear ".$txtName.",</span><br><br>
													We have just received your job application at <a style='text-decoration:none;font-family:Verdana; font-size:14px; 
													font-weight:400; line-height:24px; color:#22a1b0;' href='https://www.pial.in/' target='_blank'>www.pial.in </a>
												</td>
											</tr>
											<tr>
												<td style='padding:20px 0 15px 0; text-align:center; color:#fff; background:#e6e6e6;'>
													<table width='100%' border='0' style='padding:0;'>
														<tr>
															<td width='30%' style='padding:0 0 0 5px; border:0;'>
																
															</td>
															<td style='padding:0; border:0;'>																
																
															</td>
														</tr>
													</table>
												</td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
							</body>
						</html>";

/*print_r($_FILES);
print_r($_POST);
echo $replystr."<br>"."admin<br>".$str;exit;*/

	$result = Send_mail($fromName,$name,$to,$replyto,$CC,$BCC,$subject,$str,$subject_user,$replystr,$return_url_page,$_FILES);

	header("location:$result");
	}
	else
	{
		header('location:'.$return_url_page.'?done=3');
		exit;
	}
//}
?>

