<?php
	include "class.phpmailer.php";
	//include "recaptchalib.php";
	
	
	function Send_mail($from,$fromName,$to,$replyto,$CC_str="",$BCC_str="",$subject="",$str="",$subject_user="",$replystr="",$page,$FILES)
	{
		$Mail = new PHPMailer();
		$Mail->From = 'sales@pial.in';
		$Mail->FromName = 'Premier Irrigation Adritec'; 
		$Mail->AddAddress($to);
		$Mail->isMail();
		$Mail->SMTPDebug = false;
		$Mail->Host = 'sales@pial.in';
		$Mail->Port = 465;
		$Mail->SMTPSecure = 'ssl'; 				
		$Mail->SMTPAuth = true;
		$Mail->Username = 'sales@pial.in';
		$Mail->Password = 'sales@pial.in';
		
		if($CC_str != "")
		{
			$CC = explode(',',$CC_str);
			if(!empty($CC))
			{
				foreach($CC as $values)
				{
					$Mail->AddCC($values);
				}
			}
		}
		
		if($BCC_str != "")
		{	
			$BCC = explode(',',$BCC_str);
			if(!empty($BCC))
			{
				foreach($BCC as $value)
				{
					$Mail->AddBCC($value);
				}
			}
		}
/*		print_r($FILES);
		exit;*/
		if(isset($FILES) && !empty($FILES))
		{
			$Mail->AddAttachment($FILES['txtfile_cv']['tmp_name'],"CV_".$FILES['txtfile_cv']['name']);	
			$Mail->AddAttachment($FILES['txtfile_letter']['tmp_name'],"CL_".$FILES['txtfile_letter']['name']);	
		}

		/*if(isset($FILES['myfiles'])) 
		{
    		$Mail->AddAttachment($FILES['myfiles']['tmp_name'],$FILES['myfiles']['name']);
		}		*/
		
		$Mail->AddReplyTo($replyto); 
		$Mail->WordWrap = 50; 
		$Mail->IsHTML(true);
		$Mail->Subject = $subject;
		$Mail->MsgHTML($str);
		
		if(!empty($replystr))
		{
			$AutoMail = new PHPMailer();
			$AutoMail->From = 'sales@pial.in';
			$AutoMail->FromName = 'Premier Irrigation Adritec';
			$AutoMail->AddAddress($replyto);
			$AutoMail->isMail();
			$AutoMail->SMTPDebug = false;
			$AutoMail->Host = 'sales@pial.in';
			$AutoMail->Port = 465;
			$AutoMail->SMTPSecure = 'ssl'; 				
			$AutoMail->SMTPAuth = true;
			$AutoMail->Username = 'sales@pial.in';
			$AutoMail->Password = 'sales@pial.in';		
			$AutoMail->AddReplyTo($to);
			$AutoMail->WordWrap = 50; 
			$AutoMail->IsHTML(true);
			$AutoMail->Subject = $subject_user;
			$AutoMail->MsgHTML($replystr);
			$AutoMail->Send();
		}
/*		$Mail->Send();
		exit;*/
		if($Mail->Send())
		{
			return $page.'?done=1';
		}
		else
		{
			return $page.'?done=2';
		}
	}
	
?>