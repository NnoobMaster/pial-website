<?php
include "../includes/common.php";
include "../includes/thumbnail.php";

$PAGE_TITLE = "PIAL | Blog Category Edit";

$txtid = (isset($_GET['id']))?$_GET['id']:'0';

if(isset($_GET["mode"])) $mode = $_GET["mode"];
else if(isset($_POST["form_mode"])) $mode = $_POST["form_mode"];
else $mode = "A";

$disp_url = 'blog_cat_disp.php';
$edit_url = 'blog_cat_edit.php';

/*if((!empty($_GET['id']) && !is_numeric($_GET['id'])))
{
	header('location:'.$disp_url);
	exit;
}
*/

$valid_modes = array("A", "I", "E", "U", "D", "DELPIC");
$mode = EnsureValidMode($mode, $valid_modes, "A");
if($mode == 'A')
{
	$txtid = '0';
	$txtname = '';
	$txtrank = '';
	$rdstatus = 'A';

	$form_mode = "I";
	$modalTITLE = 'Add Blog Category';
}
else if($mode == 'I')
{
	$txtid = NextID('iBCatID','blog_cat');
	$txtname = db_input($_POST['txtname']);
	$txtrank = db_input($_POST['txtrank']);
	$rdstatus = db_input($_POST['rdstatus']);

	$q = "insert into blog_cat values($txtid, '$txtname', '$txtrank', '$rdstatus')";
	$r = sql_query($q, 'BLOGCAT_E.62');

	$_SESSION[PROJ_SESSION_ID]->success_info = "Blog Category Successfully Inserted";

	header("location: ".$edit_url."?mode=E&id=".$txtid);

}
else if($mode == 'E')
{
	$q = "select * from blog_cat where iBCatID=$txtid";
	$r = sql_query($q, 'BLOGCAT_E.70');
	
	if(!sql_num_rows($r))
	{
		header("location: $edit_url");
		exit;
	}
	
	$o = sql_fetch_object($r); 
	$txtid = db_output($o->iBCatID);
	$txtname = db_output($o->vName);
	$txtrank = db_output($o->iRank);
	$rdstatus = db_output($o->cStatus);

	$form_mode = "U";
	$modalTITLE = 'Edit Blog Category';
}
else if($mode == 'U')
{
	$txtid = $_POST['txtid'];
	$txtname = db_input($_POST['txtname']);
	$txtrank = db_input($_POST['txtrank']);
	$rdstatus = db_input($_POST['rdstatus']);

	$q = "update crop_manual set vName='$txtname', iRank=$txtrank, cStatus='$rdstatus' where iBCatID=$txtid";
	$r = sql_query($q, 'BLOGCAT_E.103');

	$_SESSION[PROJ_SESSION_ID]->success_info = "Blog Category Successfully Updated";

	header("location: ".$edit_url."?mode=E&id=".$txtid);

}
else if($mode == 'D')
{
		$q = "delete from blog_cat where iBCatID=$txtid";
		$r = sql_query($q, 'BLOGCAT_E.92');
	
		$_SESSION[PROJ_SESSION_ID]->info = "Blog Category Successfully Deleted";
		
	header("location: $disp_url");
	exit;

}

/*if($mode == "I" || $mode == "U")
{
	$upload_path = SOLUTION_IMG_UPLOAD;
	//echo $upload_path;exit;
		//$txtid = $_POST['txtid'];
		$uploaded_pic = $_FILES["file_pic"]["name"];
		$name = basename($_FILES['file_pic']['name']);
		$file_type = $_FILES['file_pic']['type'];
		$size = $_FILES['file_pic']['size'];
		$extension = substr($name, strrpos($name, '.') + 1);

		if(IsValidFile($file_type, $extension, 'P') && $size<=3145728)
		{
			$pic_name = $_FILES['file_pic']['name'];
			$newname = NOW3.'-'.NormalizeFilename($pic_name);
			
			$tmp_name = "TMP_". $pic_name;

			$q = "update solutions set vPic='$tmp_name' where iSID=".$txtid;
			$r = sql_query($q,'SOL_PIC.107');
						
			$dir = opendir($upload_path);
			copy($_FILES["file_pic"]["tmp_name"], $upload_path.$tmp_name);
			ThumbnailImage($pic_name, $newname, $upload_path, 250, 200); // thumbnail
			closedir($dir);		// close the directory
		}
		else
		{
			if($size>3145728)
				$_SESSION[PROJ_SESSION_ID]->error_info = "Image Could Not Be Uploaded as the File Size is greate then 3MB";
			elseif(!in_array($extension,$IMG_TYPE) && !empty($name))
				$_SESSION[PROJ_SESSION_ID]->error_info = "Image only upload files that end in types: ".implode(',',$IMG_TYPE).". Please select a new file to upload and submit again.";
		}
				
	header("location: ".$edit_url."?mode=E&id=".$txtid);
	//header("location:".$disp_url);
	exit;

}*/
?>
<!DOCTYPE html>

<!--
Template Name: Metronic - Responsive Admin Dashboard Template build with Twitter Bootstrap 4 & Angular 8
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
Renew Support: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<html lang="en">

	<!-- begin::Head -->
	<?php include "load.head.php"; ?>

	<!-- end::Head -->

	<!-- begin::Body -->
	<body class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--fixed kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading">

		<!-- begin:: Page -->

		<!-- begin:: Header Mobile -->
		<!-- <div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
			<div class="kt-header-mobile__logo">
				<a href="index.html">
					<img alt="Logo" src="assets/media/logos/logo-light.png" />
				</a>
			</div>
			<div class="kt-header-mobile__toolbar">
				<button class="kt-header-mobile__toggler kt-header-mobile__toggler--left" id="kt_aside_mobile_toggler"><span></span></button>
				<button class="kt-header-mobile__toggler" id="kt_header_mobile_toggler"><span></span></button>
				<button class="kt-header-mobile__topbar-toggler" id="kt_header_mobile_topbar_toggler"><i class="flaticon-more"></i></button>
			</div>
		</div> -->

		<!-- end:: Header Mobile -->
		<div class="kt-grid kt-grid--hor kt-grid--root">
			<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">

				<!-- begin:: Aside -->

				<!-- Uncomment this to display the close button of the panel
					<button class="kt-aside-close " id="kt_aside_close_btn"><i class="la la-close"></i></button>
					-->
				<div class="kt-aside  kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop" id="kt_aside">


					<!-- begin:: Aside Menu -->
					<?php include "load.menu.php" ?>

					<!-- end:: Aside Menu -->
				</div>

				<!-- end:: Aside -->
				<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">

					<!-- begin:: Header -->
					<div id="kt_header" class="kt-header kt-grid__item  kt-header--fixed ">

						<!-- begin:: Header Menu -->

						<!-- Uncomment this to display the close button of the panel
					<button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i class="la la-close"></i></button>
					-->
						<div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
							<div id="kt_header_menu" class="kt-header-menu kt-header-menu-mobile  kt-header-menu--layout-default ">
								
							</div>
						</div>

						<!-- end:: Header Menu -->

						<!-- begin:: Header Topbar -->
						<div class="kt-header__topbar">

							<!--begin: User Bar -->
							<?php include "load.user.php"; ?>

							<!--end: User Bar -->
						</div>

						<!-- end:: Header Topbar -->
					</div>

					<!-- end:: Header -->
					<div class="kt-content  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" id="kt_content">

						<!-- begin:: Content -->
						<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">

					<!--begin::Portlet-->
					<div id="LBL_INFO"><?php echo $sess_info_str; ?></div>
					<div class="kt-portlet">
						<div class="kt-portlet__head">
							<div class="kt-portlet__head-label">
								<h3 class="kt-portlet__head-title">
									<?php echo $modalTITLE; ?>
								</h3>
							</div>
						</div>

						<!--begin::Form-->
						<form action="<?php echo $edit_url; ?>" onsubmit="return Validate(this);" method="post" class="kt-form kt-form--label-right" enctype="multipart/form-data">
							<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">
							<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">

							<div class="kt-portlet__body">
								<div class="kt-section kt-section--first">
									<h3 class="kt-section__title">Blog Category:</h3>
									<div class="kt-section__body">
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Name:</label>
											<div class="col-lg-6">
												<input type="text" class="form-control" name="txtname" id="txtname" value="<?php echo $txtname; ?>" placeholder="Blog Category Name">
												<!-- <span class="form-text text-muted">Enter the name of the solution</span> -->
											</div>
										</div>
										
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Rank:</label>
											<div class="col-lg-6">
												<input type="text" class="form-control" name="txtrank" id="txtrank" value="<?php echo $txtrank; ?>">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Status:</label>
											<div class="col-lg-6">
												<div class="kt-radio-inline">
													<?php echo FillRadios($rdstatus, 'rdstatus', $STATUS_ARR, '', 'B')?>
												</div>
											</div>
										</div>										
										
									</div>

									<!-- <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div> -->
									
								</div>
							</div>
							<div class="kt-portlet__foot">
								<div class="kt-form__actions">
									<div class="row">
										<div class="col-lg-3"></div>
										<div class="col-lg-6">
											<input type="button" name="back" value="Back" class="btn btn-default" onclick="location.href='<?php echo $disp_url; ?>'" >
											<?php if($mode == 'E'){ ?>
											<input type="submit" name="btn_save" value="Update" class="btn btn-success">
											<button name="btnDelete" type="button" class="btn btn-danger" onClick="ConfirmDelete('Blog Category','<?php echo $edit_url; ?>?mode=D&id=<?php echo $txtid; ?>');">Delete</button>
											<?php } else { ?>
											<input type="submit" name="btn_save" value="Submit" class="btn btn-success">
											<?php } ?>
											<!-- <input type="reset" name="btn_reset" value="Reset" class="btn btn-secondary"> -->
										</div>
									</div>
								</div>
							</div>
						</form>

						<!--end::Form-->
					</div>
					<!--end::Portlet-->
						</div>

						<!-- end:: Content -->
					</div>

					<!-- begin:: Footer -->
					<?php include "load.footer.php"; ?>

					<!-- end:: Footer -->
				</div>
			</div>
		</div>

		<!-- begin::Global Config(global config for global JS sciprts) -->
		<?php include "load.scripts.php"; ?>

		<script type="text/javascript">
			//validation script
			function Validate(frm)
			  {
			    var err = 0;
			    var err_str = "";
			    var err_arr = new Array();
			    var ret_val = true;

			    if(str_trim(frm.txtname.value)==''){
			      err_str = 'Please enter the category name';
			      frm.txtname.className += " err";
			      err_arr[err] = frm.txtname;
			      err++;
			    }

			    if(err > 0){
			      if(err>1) err_str = 'Please Review The Highlighted Fields.';
			      document.getElementById("LBL_INFO").innerHTML = NotifyThis(err_str, 'error');
			      InitNotifyClose();
			      err_arr[0].focus();
			      ret_val = false;
			    }

			    return ret_val;
			  }
		</script>
		<!--end::Page Scripts -->
	</body>

	<!-- end::Body -->
</html>
