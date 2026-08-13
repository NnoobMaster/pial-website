<?php
include "../includes/common.php";
include "../includes/thumbnail.php";

$PAGE_TITLE = "PIAL | Application Edit";

$txtid = (isset($_GET['id']))?$_GET['id']:'0';

if(isset($_GET["mode"])) $mode = $_GET["mode"];
else if(isset($_POST["form_mode"])) $mode = $_POST["form_mode"];
else $mode = "A";

$disp_url = 'application_disp.php';
$edit_url = 'application_edit.php';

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
	//$txtdesc = GetInitialContent();
	$txtdesc = '';
	$txtshortdesc = '';
	$txtrank = '';
	$file_pic ='';
	$txtseotitle = '';
	$txtseodesc ='';
	$txtseokeywords='';
	$txturlname = "";
	$rdstatus = 'A';
	$rdlink = 'N';
	$txtlink = '';

	$form_mode = "I";
	$modalTITLE = 'Add Application';
}
else if($mode == 'I')
{
	$txtid = NextID('iAID','application');
	$txtname = db_input($_POST['txtname']);
	$txturlname = GetUrlName($txturlname);
	$txtdesc = db_input2($_POST['txtdesc']);
	$txtshortdesc = db_input2($_POST['txtshortdesc']);
	$txtseotitle = db_input($_POST['txtseotitle']);
	$txtseodesc = db_input($_POST['txtseodesc']);
	$txtseokeywords = db_input($_POST['txtseokeywords']);
	$txtrank = db_input($_POST['txtrank']);
	$rdstatus = db_input($_POST['rdstatus']);
	$rdlink = db_input($_POST['rdlink']);
	$txtlink = db_input($_POST['txtlink']);

	$q = "insert into application values($txtid, '$txtname', '$txturlname', '$txtdesc', '$txtshortdesc', '', '$txtseotitle', '$txtseodesc', '$txtseokeywords', '$txtrank', '$rdlink', '$txtlink', '$rdstatus')";
	$r = sql_query($q, 'APP_E.62');

	$_SESSION[PROJ_SESSION_ID]->success_info = "Application Details Successfully Inserted";

	header("location: ".$edit_url."?mode=E&id=".$txtid);

}
else if($mode == 'E')
{
	$q = "select * from application where iAID=$txtid";
	$r = sql_query($q, 'APP_E.70');
	
	if(!sql_num_rows($r))
	{
		header("location: $edit_url");
		exit;
	}
	
	$o = sql_fetch_object($r); 
	$txtid = db_output($o->iAID);
	$txtname = db_output($o->vName);
	$txtdesc = $o->vDesc;
	$txturlname = $o->vUrlName;
	$txtshortdesc = db_output($o->vShortDesc);
	$file_pic = db_output($o->vPic);
	$txtseotitle = db_output($o->vSeoTitle);
	$txtseodesc = db_output($o->vSeoDesc);
	$txtseokeywords = db_output($o->vSeoKeywords);
	$txtrank = db_output($o->iRank);
	$rdstatus = db_output($o->cStatus);
	$rdlink = db_output($o->cExternal);
	$txtlink = db_output($o->vLink);

	$form_mode = "U";
	$modalTITLE = 'Edit Application';
}
else if($mode == 'U')
{
	$txtid = $_POST['txtid'];
	$txtname = db_input($_POST['txtname']);
	$txturlname = GetUrlName($txturlname);
	$txtdesc = db_input($_POST['txtdesc']);
	$txtshortdesc = db_input($_POST['txtshortdesc']);
	$txtseotitle = db_input($_POST['txtseotitle']);
	$txtseodesc = db_input($_POST['txtseodesc']);
	$txtseokeywords = db_input($_POST['txtseokeywords']);
	$txtrank = db_input($_POST['txtrank']);
	$rdstatus = db_input($_POST['rdstatus']);
	$rdlink = db_input($_POST['rdlink']);
	$txtlink = db_input($_POST['txtlink']);

	$q = "update application set vName='$txtname', vUrlName='$txturlname', vDesc='$txtdesc', vShortDesc='$txtshortdesc', iRank=$txtrank, cStatus='$rdstatus', cExternal='$rdlink', vLink='$txtlink', vSeoTitle='$txtseotitle', vSeoDesc='$txtseodesc', vSeoKeywords='$txtseokeywords' where iAID=$txtid";
	$r = sql_query($q, 'APP_E.103');

	$_SESSION[PROJ_SESSION_ID]->success_info = "Application Details Successfully Updated";

	header("location: ".$edit_url."?mode=E&id=".$txtid);

}
else if($mode == 'D')
{
		$q = "delete from application where iAID=$txtid";
		$r = sql_query($q, 'CROP_D.92');
	
		$_SESSION[PROJ_SESSION_ID]->info = "Application Successfully Deleted";
		
	header("location: $disp_url");
	exit;

}

/*if($mode == "I" || $mode == "U")
{
	$upload_path = APPLICATION_IMG_UPLOAD;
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

			$q = "update solutions set vPic='$newname' where iSID=".$txtid;
			$r = sql_query($q,'SOL_PIC.107');
						
			$dir = opendir($upload_path);
			copy($_FILES["file_pic"]["tmp_name"], $upload_path.$tmp_name);
			ThumbnailImage($tmp_name, $newname, $upload_path, 250, 200); // thumbnail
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
									<h3 class="kt-section__title">Application and Solution Info:</h3>
									<div class="kt-section__body">
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Name:</label>
											<div class="col-lg-6">
												<input type="text" class="form-control" name="txtname" id="txtname" value="<?php echo $txtname; ?>" placeholder="">
												<!-- <span class="form-text text-muted">Enter the name of the solution</span> -->
											</div>
										</div>

										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Short Description:</label>
											<div class="col-lg-6">
												<textarea name="txtshortdesc" id="txtshortdesc" class="form-control"><?php echo $txtshortdesc; ?></textarea>
											</div>
										</div>

										<!-- <div class="form-group row">

											<label class="col-lg-3 col-form-label">Image:</label>

											<div class="col-md-9"> -->

						                      <?php

												/*$image = '<img src="../images/no-image.png" alt="" />';
												$required = 'required';
												if(IsExistFile($file_pic,APPLICATION_IMG_UPLOAD))
												{
													$image = '<img src="'.APPLICATION_IMG_PATH.$file_pic.'" />';
													$required = '';
												}



												echo '<div class="fileinput fileinput-new" data-provides="fileinput">';

												echo '<div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">'.$image.'</div>';

												echo '<div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>';

												

												

												echo '<div> <span class="btn btn-secondary btn-file">';

												echo ' <span class="fileinput-new"> Select image </span>';

												echo '<span class="fileinput-exists"> Change </span>';

												echo '<input type="file" '.$required.' name="file_pic" id="file_pic" class="default" />';

												echo '</span>'; 

												if(IsExistFile($file_pic,APPLICATION_IMG_UPLOAD))

												{

													$del_pic = $edit_url.'?mode=DELPIC&id='.$txtid;

													echo '<a onClick="ConfirmDelete(\'Solution Image\',\''.$del_pic.'\');" class="btn btn-danger " data-dismiss="fileinput">Remove</a>';

											 	}

												echo '</div>';

												echo '</div>';*/

												?>

						                    <!-- </div>

										</div> -->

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
										
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Rank:</label>
											<div class="col-lg-6">
												<input type="text" class="form-control" name="txtrank" id="txtrank" value="<?php echo $txtrank; ?>">
											</div>
										</div>
										
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">External Link:</label>
											<div class="col-lg-6">
												<div class="kt-radio-inline">
													<?php echo FillRadios($rdlink, 'rdlink', $YES_ARR, 'onChange=GetLinkField(this.value);', 'B')?>
												</div>
											</div>
										</div>

										<div class="form-group row" id="linkDiv">
											<label class="col-lg-3 col-form-label">Link:</label>
											<div class="col-lg-6">
												<input type="text" class="form-control" name="txtlink" id="txtlink" value="<?php echo $txtlink; ?>">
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

										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Long Description:</label>
											<div class="col-lg-6">
												<textarea name="txtdesc" id="txtdesc" class="summernote form-control"><?php echo $txtdesc; ?></textarea>
											</div>
										</div>

										<?php if(is_numeric($txtid)) { ?>
											<div class="form-group row">
												<label class="col-lg-3 col-form-label">URL : &nbsp;</label>
												<div class="col-lg-9 mt-3">
													<?php echo GetSeoURL($txtid, 0, $txturlname, 'APL'); ?>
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
											<button name="btnDelete" type="button" class="btn btn-danger" onClick="ConfirmDelete('Application','<?php echo $edit_url; ?>?mode=D&id=<?php echo $txtid; ?>');">Delete</button>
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
			$(document).ready(function() {
			  $('.summernote').summernote({
			  	height: 900,
			  	width: 800,
			  	callbacks : {
					onImageUpload: function(image) {
						uploadImage(image[0]);
						},
					onMediaDelete : function(target) {
			                //alert(target[0].src);
			                deleteFile(target[0].src);
			            }
					}
				});
			});

			function uploadImage(image) {
			    var data = new FormData();
			    data.append("image",image);
			    $.ajax ({
			        data: data,
			        type: "POST",
			        url: "images3.php",// this file uploads the picture and  
			                         // returns a chain containing the path
			        cache: false,
			        contentType: false,
			        processData: false,
			        success: function(url) {
			        var image = url;
			        	$('.summernote').summernote("insertImage", image);
			        },
			       	error: function(data) {
						console.log(data);
			       	}
			   });
			}

			function deleteFile(src) {
				$.ajax({
					data: {src, src},
					type: "POST",
					url: "images2.php", //deletes the current image from the folder
					cache: false,
					success: function(resp){
						console.log(resp);
					},
					error: function(resp){
						console.log(resp);
					}
				});
			}

			$url = "<?php echo $rdlink ; ?>";
			if($url == 'N')
				$('#linkDiv').hide();

		</script>
		<script type="text/javascript">
			//validation script
			function Validate(frm)
			  {
			    var err = 0;
			    var err_str = "";
			    var err_arr = new Array();
			    var ret_val = true;

			    if(str_trim(frm.txtname.value)==''){
			      err_str = 'Please enter the crop manual name';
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

			function GetLinkField(val)
			{
				if(val=='Y')
					$('#linkDiv').show();
				else if(val=='N')
					$('#linkDiv').hide();

			}
		</script>
		<!--end::Page Scripts -->
	</body>

	<!-- end::Body -->
</html>
