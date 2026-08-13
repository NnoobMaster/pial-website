<?php
##	GETCONNECTED	###################################################################################
$CON = GetConnected();
##	DYNAMIC DEFINES	###################################################################################

$USER_LEVEL_SUPER = '0';
$USER_LEVEL_ADMIN = '1';
$USER_LEVEL_MANAGER = '2';
$USER_LEVEL_STAFF = '3';

##	USER SESSION VARIABLES	###################################################################################
$logged = 0;
$sess_user_type = 'ADM';
$is_sys_admin = $is_super_admin = $is_admin = $is_manager = $is_staff = $is_menu_closed = false;
$sess_info_str = '';

if(isset($_SESSION[PROJ_SESSION_ID]->log_stat)) // if the session variable has been set...
{	
	if($_SESSION[PROJ_SESSION_ID]->log_stat == "A")
	{
		$logged = 1;
		$sess_user_id = $_SESSION[PROJ_SESSION_ID]->user_id;
		$sess_user_name = $_SESSION[PROJ_SESSION_ID]->user_name;
		$sess_user_level = $_SESSION[PROJ_SESSION_ID]->user_level;
		$sess_user_sess = $_SESSION[PROJ_SESSION_ID]->sess;
		$sess_login_time = FormatDate($_SESSION[PROJ_SESSION_ID]->log_time, "B", 1);
		$sess_user_token = $_SESSION[PROJ_SESSION_ID]->sess_token;
		$sess_lhs_menu = $_SESSION[PROJ_SESSION_ID]->lhs_menu;
		$sess_user_active = $_SESSION[PROJ_SESSION_ID]->sess_active;

		switch($sess_user_level)
		{		
			case $USER_LEVEL_SUPER: { $is_super_admin = true; break; }
			case $USER_LEVEL_ADMIN: { $is_admin = true; break; }
			case $USER_LEVEL_MANAGER: { $is_manager = true; break; }
			case $USER_LEVEL_STAFF: { $is_staff = true; break; }
		}
		
		if($is_super_admin && !$sess_user_id) $is_sys_admin = true;
	}

	$sess_user_access = true;
	$msg_unread_count = 0;
}

if(!$logged && empty($NO_REDIRECT))
{
	ForceOut(6);
}

/*if($logged)
{
	$sess_user_active = GetXFromYID('select cActive from users where iUserID='.$sess_user_id.' and vToken="'.$sess_user_token.'"');
	$_SESSION[PROJ_SESSION_ID]->sess_active = $sess_user_active;
}*/

if($logged)
{
	##	DEFINED MENU ARRAYs	###################################################################################
	$MENU_ARR[0] = array('TEXT'=>'Dashboard', 'HREF'=>'home.php', 'IS_SUB'=>false);
	
	if($is_super_admin || $is_admin)
	{
		$MENU_ARR[0] = array('TEXT'=>'Dashboard', 'HREF'=>'home.php', 'IS_SUB'=>false);
		$MENU_ARR[1] = array('TEXT'=>'Solutions', 'HREF'=>'javascript:;', 'ICON'=>'fa fa-pen', 'HREF'=>'product_disp.php', 'IS_SUB'=>false, 'URLS'=>array('product_disp.php','product_edit.php','product_image_dropbox.php'));

		$MENU_ARR[3] = array('TEXT'=>'Facilities', 'HREF'=>'javascript:;', 'ICON'=>'fa fa-building', 'HREF'=>'facility_disp.php', 'IS_SUB'=>false, 'URLS'=>array('facility_disp.php','facility_edit.php'));

		$MENU_ARR[4] = array('TEXT'=>'Services', 'HREF'=>'javascript:;', 'ICON'=>'fa fa-building', 'HREF'=>'service_disp.php', 'IS_SUB'=>false, 'URLS'=>array('service_disp.php','service_edit.php'));

		$MENU_ARR[5] = array('TEXT'=>'News', 'HREF'=>'javascript:;', 'ICON'=>'fa fa-building', 'HREF'=>'news_disp.php', 'IS_SUB'=>false, 'URLS'=>array('news_disp.php','news_edit.php','news_image_dropbox.php'));

		$MENU_ARR[13] = array('TEXT'=>'Configuration', 'HREF'=>'javascript:;', 'ICON'=>'fa fa-gear', 'IS_SUB'=>true);

		$MENU_ARR[13]['SUB'][1] = array('TEXT'=>'Users', 'ICON'=>'fa fa-users', 'HREF'=>'user_disp.php');//
		$MENU_ARR[13]['SUB'][1]['SUB'][0] = array('HREF'=>'user_edit.php');
		$MENU_ARR[13]['SUB'][6] = array('TEXT'=>'Change Password', 'ICON'=>'fa fa-exchange', 'HREF'=>'change_password.php');//

	}
}

##	USER ACCESS		###################################################################################
$_file_name = basename($_SERVER["SCRIPT_NAME"]);
$_file_module = GetFileModule($_file_name);

##	SESSION->INFO	###################################################################################
$lbl_display = 'none'; // used for LBL_ERR
if($logged)
{
	$sess_info = (isset($_SESSION[PROJ_SESSION_ID]->info))? NotifyThis($_SESSION[PROJ_SESSION_ID]->info, 'info'): '';
	$sess_success_info = (isset($_SESSION[PROJ_SESSION_ID]->success_info))? NotifyThis($_SESSION[PROJ_SESSION_ID]->success_info, 'success'): '';
	$sess_error_info = (isset($_SESSION[PROJ_SESSION_ID]->error_info))? NotifyThis($_SESSION[PROJ_SESSION_ID]->error_info, 'error'): '';
	$sess_alert_info = (isset($_SESSION[PROJ_SESSION_ID]->alert_info))? NotifyThis($_SESSION[PROJ_SESSION_ID]->alert_info, 'alert'): '';

	$sess_info_str = $sess_info . $sess_success_info . $sess_error_info . $sess_alert_info;

	$lbl_display = ($sess_info!="")? '': 'none';
	$_SESSION[PROJ_SESSION_ID]->info="";
	$_SESSION[PROJ_SESSION_ID]->success_info="";
	$_SESSION[PROJ_SESSION_ID]->error_info="";
	$_SESSION[PROJ_SESSION_ID]->alert_info="";	// */
}

$PAGE_OPTION_STR = '';
if(empty($NO_PRELOAD))
	if(!isset($USER_ARR) && $logged) $USER_ARR = GetUserDetails();

if(isset($sess_user_id))
	$sess_user_pic = (!empty($USER_ARR[$sess_user_id]['pic']) && IsExistFile($USER_ARR[$sess_user_id]['pic'], USER_UPLOAD))? USER_PATH.$USER_ARR[$sess_user_id]['pic']: false;

#######################################################################################################
function GetFileModule($_file_name)
{
	global $MENU_ARR;
	$str = '-1';
	$is_this_url = false;
	
	if(isset($MENU_ARR))
	{
		foreach($MENU_ARR as $M_CODE=>$M)
		{
			if(IsInThisMenuLevel($M, $_file_name))
			{
				$str = $M_CODE;
				break;
			}
		}
	}

	return strval($str);
}

function IsInThisMenuLevel($M, $_file_name)
{
	global $MENU_ARR;
	$x = false;
	
	if(isset($M['HREF']) && ($M['HREF']==$_file_name || strpos($M['HREF'],$_file_name)!==false))
	{
		$x = true;
	}
	else if(isset($M['SUB']) && is_array($M['SUB']))
	{
		foreach($M['SUB'] as $N_CODE=>$N)
		{
			$x = IsInThisMenuLevel($N, $_file_name);
						
			if($x)
				break;
		}
	}
	
	return $x; 
}

function NotifyThis($text, $mode='alert')
{
	if($mode == 'success') $mode_str = 'alert-success';
	else if($mode == 'error') $mode_str = 'alert-danger';
	else if($mode == 'info') $mode_str = 'alert-warning';
	else $mode_str = 'alert-warning';
	
	$text = trim($text);
	// return ($text!='')? '<div class="notification '.$mode_str.'"><a class="close"></a><p>'.$text.'</p></div>': '';
	//return ($text!='')? '<div id="bootstrap_alerts_demo"><div id="prefix_325378209810" class="custom-alerts alert '.$mode_str.' fade in"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>'.$text.'</div></div>': '';
	return ($text!='')? '<div class="alert '.$mode_str.' fade show" role="alert"><div class="alert-icon"></div>
								<div class="alert-text">'.$text.'</div><div class="alert-close"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true"><i class="la la-close"></i></span></button></div></div>': '';
}
function GetAllUrls($menu_arr, $module)
{
	$arr = array();
	global $BREADCRUMB_ARR;
	$i=0;
	
	foreach($menu_arr as $a_key=>$a)
	{
		if($a[0]!='#')
			$BREADCRUMB_ARR[$a[0]] = array($module, '<a href="'.$a[0].'">'.$a_key.'</a>');

		foreach($a as $b_key=>$b)
		{
			if(!is_array($b))
			{
				$arr[$i++] = $b;
				continue;
			}

			foreach($b as $c_key=>$c)
			{					
				$arr[$i++] = $c;

				if(is_numeric($c_key))
					$BREADCRUMB_ARR[$c] = array($module, '<a href="'.$a[0].'">'.$a_key.'</a>');
				else
					$BREADCRUMB_ARR[$c] = array($module, '<a href="'.$a[0].'">'.$a_key.'</a>', '<a href="'.$b[0].'">'.$b_key.'</a>');
			}
		}		
	}
	
	$arr = array_unique($arr);
	return $arr;
}
?>