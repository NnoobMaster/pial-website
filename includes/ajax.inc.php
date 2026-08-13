<?php
$NO_PRELOAD = true;
require_once("common.php");

if(isset($_POST["response"])) $response = $_POST["response"];
else if(isset($_GET["response"])) $response = $_GET["response"];
else $response = "";

$result = 'false'; //0~0~0~0";

if($response == "UNIQUE_CODE") 
{
	if(isset($_GET["id"]) && isset($_GET['val']) && isset($_GET['mode']))
	{
		$id = $_GET["id"];
		$val = trim($_GET["val"]);
		$mode = $_GET['mode'];
		
		if($mode == 'USERS')
		{  
			$pk_fld = 'iUserID';
			$code_fld = 'vUName';
			$tbl = 'users';
		}
		elseif($mode == 'EMPLOYEE_CODE')
		{  
			$pk_fld = 'iUserID';
			$code_fld = 'vCode';
			$tbl = 'users';
		}

		$flag = IsUniqueEntry($pk_fld, $id, $code_fld, $val, $tbl);
		$result = ($flag=='0')? '0': '1';
	}
}
else if($response == 'UPDATE_STATUS')
{
	if(isset($_GET["mode"]) && isset($_GET["status"]) && isset($_GET["id"]))
	{
		$mode = $_GET["mode"];
		$status = $_GET["status"];
		$id = $_GET["id"];

		$valid_modes = array('USERS','CATEGORY','PRODUCT','SOLUTION','CROP','BLOGCAT','BLOGPOST', 'APPLICATION', 'JOB');
		if(in_array($mode, $valid_modes))
		{
			if($mode == 'USERS')
			{
				$pk_fld = 'iUserID';
				$tbl = 'users';
				$msg = 'User';
			}
			elseif($mode == 'CATEGORY')
			{
				$pk_fld = 'iCategoryID';
				$tbl = 'category';
				$msg = 'Category';
			}
			elseif($mode == 'SOLUTION')
			{
				$pk_fld = 'iSID';
				$tbl = 'solutions';
				$msg = 'Solution';
			}
			elseif($mode == 'PRODUCT')
			{
				$pk_fld = 'iProdID';
				$tbl = 'product';
				$msg = 'Product';
			}
			elseif($mode == 'CROP')
			{
				$pk_fld = 'iCropID';
				$tbl = 'crop_manual';
				$msg = 'Manual';
			}
			elseif($mode == 'BLOGCAT')
			{
				$pk_fld = 'iBCatID';
				$tbl = 'blog_cat';
				$msg = 'Blog Category';
			}
			elseif($mode == 'BLOGPOST')
			{
				$pk_fld = 'iPostID';
				$tbl = 'news';
				$msg = 'Post';
			}
			elseif($mode == 'APPLICATION')
			{
				$pk_fld = 'iAID';
				$tbl = 'application';
				$msg = 'Application';
			}
			elseif($mode == 'JOB')
			{
				$pk_fld = 'iJobID';
				$tbl = 'job';
				$msg = 'Job';
			}

			$q = "update ".$tbl." set cStatus='$status' where ".$pk_fld."=".$id;
			$r = sql_query($q, 'AJX.68');

			if(sql_affected_rows())
			{
				$str = GetStatusImageString($mode, $status, $id);
				$result = "$str~$msg Status Has Been Changed";
			}	// */
		}
	}
}
else if($response == 'UPDATE_FEATURE')
{
	if(isset($_GET["mode"]) && isset($_GET["status"]) && isset($_GET["id"]))
	{
		$mode = $_GET["mode"];
		$status = $_GET["status"];
		$id = $_GET["id"];

		$valid_modes = array('CATEGORY');
		if(in_array($mode, $valid_modes))
		{			
			if($mode == 'CATEGORY')
			{
				$pk_fld = 'iCategoryID';
				$tbl = 'category';
				$msg = 'Category';
			}

			$q = "update ".$tbl." set cFeatured='$status' where ".$pk_fld."=".$id;
			$r = sql_query($q, 'AJX.68');

			if(sql_affected_rows())
			{
				$str = GetFeaturedImageString($mode, $status, $id);
				$result = "$str~$msg Feature Status Has Been Changed";
			}
			
			// */
		}
	}
}
else if($response == 'SET_LHS_MENU')
{
	$_SESSION[PROJ_SESSION_ID]->lhs_menu = (!empty($sess_lhs_menu))? false: true;
	$sess_lhs_menu = $_SESSION[PROJ_SESSION_ID]->lhs_menu;
	sleep(1);
	// Delay();
	$result = ($sess_lhs_menu)? 'Y': 'N';	 // */
}
elseif($response=='DELETE_CATEGORY')
{
 	if(isset($_GET["c_id"]) && !empty($_GET['c_id']))
	{
		$c_id = $_GET["c_id"];
		
		$chk_arr['Parent'] = GetXFromYID('select count(*) from category where iParentID='.$c_id);
		$chk_arr['Product'] = GetXFromYID('select count(*) from products where iCategoryID='.$c_id);
	
		$chk = array_sum($chk_arr);
		if(!$chk)
		{
			$file_coverpic = GetXFromYID("select vCoverPic from category where iCategoryID=$c_id");
			if(!empty($file_coverpic))
				DeleteFile($file_coverpic,CATEGORY_UPLOAD);

			$file_menupic = GetXFromYID("select vMenuPic from category where iCategoryID=$c_id");
			if(!empty($file_menupic))
				DeleteFile($file_menupic,CATEGORY_UPLOAD);

			$file_iconpic = GetXFromYID("select vIconPic from category where iCategoryID=$c_id");
			if(!empty($file_iconpic))
				DeleteFile($file_iconpic,CATEGORY_UPLOAD);

			$q = 'delete from category where iCategoryID='.$c_id;
			$r = sql_query($q, 'AJX.CATEGORY.D.670');
			$result = '1~Category Details Successfully Deleted';
		}
		else
			$result = '0~Category Details Could Not Be Deleted Because of Existing '.(CHK_ARR2Str($chk_arr)).' Dependencies';
	}
	else
		$result = '2~Invalid Access Detected';
}
elseif($response=='DELETE_PRODUCT')
{
 	if(isset($_GET["p_id"]) && !empty($_GET['p_id']))
	{
		$p_id = $_GET["p_id"];
		
		$chk_arr['Product Images'] = GetXFromYID('select count(*) from product_gallery where iProdID='.$p_id);
	
		$chk = array_sum($chk_arr);
		if(!$chk)
		{
			$file_pic = GetXFromYID("select vPic from products where iProdID=$p_id");
			if(!empty($file_pic))
				DeleteFile($file_pic,PRODUCT_UPLOAD);

			$q = 'delete from products where iProdID='.$p_id;
			$r = sql_query($q, 'AJX.PRODUCT.D.670');
			$result = '1~Product Details Successfully Deleted';
		}
		else
			$result = '0~Product Details Could Not Be Deleted Because of Existing '.(CHK_ARR2Str($chk_arr)).' Dependencies';
	}
	else
		$result = '2~Invalid Access Detected';
}
elseif($response=='DELETE_FACILITY')
{
 	if(isset($_GET["p_id"]) && !empty($_GET['p_id']))
	{
		$p_id = $_GET["p_id"];
		
			$file_pic = GetXFromYID("select vListingPic from facilities where iFID=$p_id");
			if(!empty($file_pic))
				DeleteFile($file_pic,FACILITY_UPLOAD);

			$q = 'delete from facilities where iFID='.$p_id;
			$r = sql_query($q, 'AJX.FACILITY.D.186');
			$result = '1~Facility Details Successfully Deleted';

	}
	else
		$result = '2~Invalid Access Detected';
}
elseif($response=='DELETE_NEWS')
{
 	if(isset($_GET["p_id"]) && !empty($_GET['p_id']))
	{
		$p_id = $_GET["p_id"];
		
		$chk_arr['News Images'] = GetXFromYID('select count(*) from news_gallery where iNWID='.$p_id);
	
		$chk = array_sum($chk_arr);
		if(!$chk)
		{
			$file_pic = GetXFromYID("select vPic from news where iNWID=$p_id");
			if(!empty($file_pic))
				DeleteFile($file_pic,NEWS_UPLOAD);

			$q = 'delete from news where iNWID='.$p_id;
			$r = sql_query($q, 'AJX.NEWS.D.186');
			$result = '1~News Details Successfully Deleted';
		}
		else
			$result = '0~News Details Could Not Be Deleted Because of Existing '.(CHK_ARR2Str($chk_arr)).' Dependencies';

	}
	else
		$result = '2~Invalid Access Detected';
}
elseif($response=='DELETE_SERVICE')
{
 	if(isset($_GET["p_id"]) && !empty($_GET['p_id']))
	{
	
			$file_pic = GetXFromYID("select vListingPic from services where iSID=$p_id");
			if(!empty($file_pic))
				DeleteFile($file_pic,SERVICE_UPLOAD);

			$q = 'delete from services where iSID='.$p_id;
			$r = sql_query($q, 'AJX.SERVICE.D.670');
			$result = '1~Service Details Successfully Deleted';

	}
	else
		$result = '2~Invalid Access Detected';
}
else if($response=='DELETE_FILE')
{
	if(!empty($_GET['ref_type']) && !empty($_GET['ref_id']))
	{
		$ref_type = $_GET['ref_type'];
		$ref_id = $_GET['ref_id'];
		
		JustID($ref_id);
		
		$valid_modes = array('PRODUCTPIC');
		if(in_array($ref_type, $valid_modes))
		{
			if($ref_type == 'PRODUCTPIC')
			{
				$tbl = 'product_gallery';
				$pk_fld = 'iPGalleryID';
				$dir_folder = RESTAURANT_PICS_UPLOAD;
				$img_fld = 'vFile';
			}
			
			$q = "delete from ".$tbl." where ".$pk_fld."=$ref_id";
			$r = sql_query($q, 'AJX.203');

			print_r("Successfully deleted.");
		}

        $result = 1;
	}
}

echo $result;
exit;
?>