<?php
/*
	MODIF20200428 - trademark superscript
*/

include "../includes/common.php";

include "../includes/thumbnail.php";



$PAGE_TITLE = "PIAL | Category Edit";



$txtid = (isset($_GET['id']))?$_GET['id']:'0';



if(isset($_GET["mode"])) $mode = $_GET["mode"];

else if(isset($_POST["form_mode"])) $mode = $_POST["form_mode"];

else $mode = "A";



$disp_url = 'category_disp.php';

$edit_url = 'category_edit.php';



if((!empty($_GET['p_id']) && !is_numeric($_GET['p_id'])))

{

	header('location:'.$disp_url);

	exit;

}



$SOLUTION_ARR = GetXArrFromYID("select iSID, vName from solutions where cStatus='A'", 3);



$valid_modes = array("A", "I", "E", "U", "D", "DELPIC");

$mode = EnsureValidMode($mode, $valid_modes, "A");

if($mode == 'A')

{

	$txtid = '0';

	$cmbsol = '0';

	$txtname = '';

	$file_pic ='';

	$txtrank = '';

	$txtseotitle = '';

	$txtseodesc ='';

	$txtseokeywords='';

	$rdproduct ='N';

	$rdstatus = 'A';

	$txturlname = "";

	$rdtrademark = 'N'; //MODIF20200428


	$form_mode = "I";

	$modalTITLE = 'Add Category';

}

else if($mode == 'I')

{

	$txtid = NextID('iCatID','category');

	$cmbsol = $_POST['cmbsol'];

	$txtname = $_POST['txtname'];
	$txturlname = GetUrlName($txtname);

	$txtseotitle = db_input($_POST['txtseotitle']);
	$txtseodesc = db_input($_POST['txtseodesc']);
	$txtseokeywords = db_input($_POST['txtseokeywords']);

	(!empty($_POST['txtrank']))? $txtrank = db_input($_POST['txtrank']): $txtrank = NextID('iRank','category','', "iSID=$cmbsol");

	$rdstatus = db_input($_POST['rdstatus']);
	$rdtrademark = db_input($_POST['rdtrademark']);//MODIF20200428
	$rdproduct =db_input($_POST['rdproduct']);

	$q = "insert into category values($txtid, $cmbsol, '$txtname', '$txturlname', '', '$txtseotitle', '$txtseodesc', '$txtseokeywords', '$txtrank', '$rdproduct', '$rdtrademark', '$rdstatus')"; //MODIF20200428

	$r = sql_query($q, 'CAT_E.46');



	$_SESSION[PROJ_SESSION_ID]->success_info = "Category Details Successfully Inserted";



	header("location: ".$edit_url."?mode=E&id=".$txtid);



}

else if($mode == 'E')

{

	$q = "select * from category where iCatID=$txtid";

	$r = sql_query($q, 'CAT_E.54');

	

	if(!sql_num_rows($r))

	{

		header("location: $edit_url");

		exit;

	}

	

	$o = sql_fetch_object($r); 

	$txtid = db_output($o->iCatID);

	$cmbsol = db_output($o->iSID);

	$txtname = $o->vName;
	$txturlname = $o->vUrlName;

	$file_pic = db_output($o->vCoverPic);

	$txtseotitle = db_output($o->vSeoTitle);
	$txtseodesc = db_output($o->vSeoDesc);
	$txtseokeywords = db_output($o->vSeoKeywords);

	$txtrank = db_output($o->iRank);

	$rdstatus = db_output($o->cStatus);
	$rdproduct = db_output($o->cIsProduct);
	$rdtrademark = db_output($o->cIsTrademark); //MODIF20200428



	$form_mode = "U";

	$modalTITLE = 'Edit Category';

}

else if($mode == 'U')

{

	$txtid = $_POST['txtid'];

	$cmbsol = $_POST['cmbsol'];

	$txtname = $_POST['txtname'];
	$txturlname = GetUrlName($txtname);
	
	$txtseotitle = db_input($_POST['txtseotitle']);
	$txtseodesc = db_input($_POST['txtseodesc']);
	$txtseokeywords = db_input($_POST['txtseokeywords']);

	$txtdesc = db_input($_POST['txtdesc']);

	//$txtrank = db_input($_POST['txtrank']);

	(!empty($_POST['txtrank']))? $txtrank = db_input($_POST['txtrank']): $txtrank = NextID('iRank','category','', "iSID=$cmbsol");

	$rdstatus = db_input($_POST['rdstatus']);
	$rdtrademark = db_input($_POST['rdtrademark']); //MODIF20200428
	$rdproduct = db_input($_POST['rdproduct']);



	$q = "update category set vName='$txtname', vUrlName='$txturlname', iSID='$cmbsol', iRank=$txtrank, cStatus='$rdstatus', cIsProduct='$rdproduct', cIsTrademark='$rdtrademark', vSeoTitle='$txtseotitle', vSeoDesc='$txtseodesc', vSeoKeywords='$txtseokeywords' where iCatID=$txtid"; //MODIF20200428

	$r = sql_query($q, 'CAT_E.103');

	$_SESSION[PROJ_SESSION_ID]->success_info = "Category Details Successfully Updated";



}

else if($mode == 'D')

{
	$loc_str = $disp_url;
	
	$chk_arr['Product'] = GetXFromYID("select count(*) from product where iCatID=".$txtid);

	$chk = array_sum($chk_arr);

	if(!$chk)
	{

	$file_pic = GetXFromYID("select vCoverPic from category where iCatID=$txtid");

	DeleteFile($file_pic, CATEGORY_IMG_UPLOAD);

		$q = "delete from category where iCatID=$txtid";

		$r = sql_query($q, 'CAT_E.97');

		$_SESSION[PROJ_SESSION_ID]->info = "Category Successfully Deleted";
		$loc_str = $edit_url."?mode=E&id=$txtid";	
	}
	else
		$_SESSION[PROJ_SESSION_ID]->alert_info = "Category Details Could Not Be Deleted Because of Existing ".(CHK_ARR2Str($chk_arr))." Dependencies";

	header("location: $loc_str");

	exit;

}

else if($mode == 'DELPIC')

{

	$txtid = $_GET['id'];



	$file_pic = GetXFromYID("select vCoverPic from category where iCatID=$txtid");

		DeleteFile($file_pic, CATEGORY_IMG_UPLOAD);



	$q = "update category set vCoverPic='' where iCatID=$txtid";

	$r = sql_query($q, 'CAT_E.113');

	

	$_SESSION[PROJ_SESSION_ID]->info = "Image Successfully Deleted";

		

	header("location: ".$edit_url."?mode=E&id=".$txtid);



}



if($mode == "I" || $mode == "U")

{

	$upload_path = CATEGORY_IMG_UPLOAD;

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

			

			$q = "update category set vCoverPic='$tmp_name' where iCatID=".$txtid;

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



}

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

	<script type="text/javascript">

	  function Validate(frm)

	  {

	    var err = 0;

	    var err_str = "";

	    var err_arr = new Array();

	    var ret_val = true;



	    if(str_trim(frm.txtname.value)==''){

	      err_str = 'Please enter the location name';

	      frm.txtname.className += " err";

	      err_arr[err] = frm.txtname;

	      err++;

	    }



	    if(err > 0){

	      if(err>1) err_str = 'Please Review The Highlighted Fields.';

	      document.getElementById("LBL_INFO").innerHTML = NotifyThis(err_str, 'error');

	     // InitNotifyClose();

	      err_arr[0].focus();

	      ret_val = false;

	    }



	    return ret_val;

	  }

	</script>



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

						<form action="<?php echo $edit_url; ?>" method="post" onsubmit="return Validate(this);" class="kt-form kt-form--label-right" enctype="multipart/form-data">

							<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">

							<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">



							<div class="kt-portlet__body">

								<div class="kt-section kt-section--first">

									<h3 class="kt-section__title">Category Info:</h3>
                                        <span>Copy This To Add Trademarks &#8482;</span>
                                        
									<div class="kt-section__body">

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Name:</label>

											<div class="col-lg-6">

												<input type="text" class="form-control" name="txtname" required id="txtname" value="<?php echo $txtname; ?>" placeholder="Category name">

												<!-- <span class="form-text text-muted">Enter the name of the solution</span> -->

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Solution:</label>

											<div class="col-lg-6">

												<?php echo FillCombo($cmbsol, 'cmbsol', 'COMBO', '', 'Y', $SOLUTION_ARR); ?>

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Cover Image:</label>

											<div class="col-md-9">

						                      <?php

												$image = '<img src="../images/no-image.png" alt="" />';

												if(IsExistFile($file_pic,CATEGORY_IMG_UPLOAD))

													$image = '<img src="'.CATEGORY_IMG_PATH.$file_pic.'" />';



												echo '<div class="fileinput fileinput-new" data-provides="fileinput">';

												echo '<div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">'.$image.'</div>';

												echo '<div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>';

												

												

												echo '<div> <span class="btn btn-secondary btn-file">';

												echo ' <span class="fileinput-new"> Select image </span>';

												echo '<span class="fileinput-exists"> Change </span>';

												echo '<input type="file" name="file_pic" id="file_pic" class="default" />';

												echo '</span>'; 

												if(IsExistFile($file_pic,CATEGORY_IMG_UPLOAD))

												{

													$del_pic = $edit_url.'?mode=DELPIC&id='.$txtid;

													echo '<a onClick="ConfirmDelete(\'Category Image\',\''.$del_pic.'\');" class="btn btn-danger " data-dismiss="fileinput">Remove</a>';

											 	}

												echo '</div>';

												echo '</div>';

												?>

						                    </div>

										</div>

											<div class="form-group row">

											<label class="col-lg-3 col-form-label">Seo Title:</label>

											<div class="col-lg-6">

												<input type="text" class="form-control" name="txtseotitle" id="txtseotitle" value="<?php echo $txtseotitle; ?>" placeholder="">

												<!-- <span class="form-text text-muted">Enter the name of the solution</span> -->

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Seo Description:</label>

											<div class="col-lg-6">

												<textarea name="txtseodesc" id="txtseodesc" class="form-control"><?php echo $txtseodesc; ?></textarea>

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Seo Keywords:</label>

											<div class="col-lg-6">

												<textarea name="txtseokeywords" id="txtseokeywords" class="form-control"><?php echo $txtseokeywords; ?></textarea>

											</div>

										</div>

										<div style="display: none;" class="form-group row">

											<label class="col-lg-3 col-form-label">Rank:</label>

											<div class="col-lg-6">

												<input type="text" class="form-control" name="txtrank" id="txtrank" value="<?php echo $txtrank; ?>">

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Trademark <sup>TM</sup> :</label>

											<div class="col-lg-2">

												<div class="kt-radio-inline">

													<?php echo FillRadios($rdtrademark, 'rdtrademark', $YES_ARR, '', 'B')?>

												</div>

											</div>

											<label class="col-lg-1 col-form-label">Is Product:</label>

											<div class="col-lg-2">

												<div class="kt-radio-inline">

													<?php echo FillRadios($rdproduct, 'rdproduct', $YES_ARR, '', 'B')?>

												</div>

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Status:</label>

											<div class="col-lg-2">

												<div class="kt-radio-inline">

													<?php echo FillRadios($rdstatus, 'rdstatus', $STATUS_ARR, '', 'B')?>

												</div>

											</div>

										</div>

										<?php if(is_numeric($txtid)) { ?>
											<div class="form-group row">
												<label class="col-lg-3 col-form-label">URL : &nbsp;</label>
												<div class="col-lg-9 mt-3">
													<?php echo GetSeoURL($txtid, $cmbsol, $txturlname, 'CAT'); ?>
												</div>
											</div>
										<?php } ?>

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

											<button name="btnDelete" type="button" class="btn btn-danger" onClick="ConfirmDelete('Category','<?php echo $edit_url; ?>?mode=D&id=<?php echo $txtid; ?>');">Delete</button>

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

		<!--end::Page Scripts -->

	</body>



	<!-- end::Body -->

</html>

