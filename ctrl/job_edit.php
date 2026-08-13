<?php

include "../includes/common.php";

include "../includes/thumbnail.php";



$PAGE_TITLE = "PIAL | Job Edit";



$txtid = (isset($_GET['id']))?$_GET['id']:'0';

if(isset($_GET["mode"])) $mode = $_GET["mode"];

else if(isset($_POST["form_mode"])) $mode = $_POST["form_mode"];

else $mode = "A";



$disp_url = 'job_disp.php';

$edit_url = 'job_edit.php';


$valid_modes = array("A", "I", "E", "U", "D", "DELPIC");

$mode = EnsureValidMode($mode, $valid_modes, "A");

if($mode == 'A')

{

	$txtid = '0';

	$txttitle = '';

	$txtdesc = '';

	$txtlocation = '';

	$txtprerequisites = '';

	$file_pic = '';

	$txtrank = '';

	$rdstatus = 'A';

	$form_mode = "I";
	
	$txtdfrom = '';
	
	$txtdto = '';

	$modalTITLE = 'Add Job';

}

else if($mode == 'I')

{

	$txtid = NextID('iJobID','job');

	$txttitle = db_input2($_POST['txttitle']);

	$txtdesc = db_input2($_POST['txtdesc']);

	$txtlocation = db_input2($_POST['txtlocation']);

	$txtprerequisites = db_input2($_POST['txtprerequisites']);

	$rdstatus = db_input($_POST['rdstatus']);
	
	$txtdfrom = $_POST['txtdfrom'];
	
	$txtdto = $_POST['txtdto'];	

	$q = "insert into job(iJobID, vTitle, vDesc, vLocation, vPrerequisites, dFrom, dTo, dtCreated, iUserID_Created, iRank, cStatus)values('$txtid', '$txttitle', '$txtdesc', '$txtlocation', '$txtprerequisites', '$txtdfrom', '$txtdto', NOW(), '$sess_user_id', '$txtid', '$rdstatus')";

	$r = sql_query($q, 'JOB_E.62');

	$_SESSION[PROJ_SESSION_ID]->success_info = "Job Successfully Inserted";

	//header("location: ".$edit_url."?mode=E&id=".$txtid);

}

else if($mode == 'E')

{

	$q = "select * from job where iJobID=$txtid";

	$r = sql_query($q, 'JOB_E.70');

	

	if(!sql_num_rows($r))

	{

		header("location: $edit_url");

		exit;

	}

	

	$o = sql_fetch_object($r); 

	$txtid = $o->iJobID;

	$txttitle = db_output($o->vTitle);

	$txtdesc = db_output($o->vDesc);

	$txtlocation = db_output($o->vLocation);

	$txtprerequisites = db_output($o->vPrerequisites);

	$rdstatus = db_output($o->cStatus);
	
	$txtdfrom = $o->dFrom;
	
	$txtdto = $o->dTo;



	$form_mode = "U";

	$modalTITLE = 'Edit Job';

}

else if($mode == 'U')

{

	$txtid = $_POST['txtid'];

	$txttitle = db_input2($_POST['txttitle']);

	$txtdesc = db_input2($_POST['txtdesc']);

	$txtlocation = db_input2($_POST['txtlocation']);

	$txtprerequisites = db_input2($_POST['txtprerequisites']);

	$rdstatus = db_input($_POST['rdstatus']);
	
	$txtdfrom = $_POST['txtdfrom'];
	
	$txtdto = $_POST['txtdto'];

	$q = "update job set vTitle='$txttitle', vDesc='$txtdesc', vLocation='$txtlocation', dFrom='$txtdfrom', dTo='$txtdto', dtUpdated=NOW(), iUserID_Updated='$sess_user_id', vPrerequisites='$txtprerequisites', cStatus='$rdstatus' where iJobID=$txtid";

	$r = sql_query($q, 'JOB_E.103');


	$_SESSION[PROJ_SESSION_ID]->success_info = "Job Successfully Updated";


	//header("location: ".$edit_url."?mode=E&id=".$txtid);

}

else if($mode == 'D')

{


		$q = "delete from job where iJobID=$txtid";

		$r = sql_query($q, 'BLOG_PIC_D.92');

	

		$_SESSION[PROJ_SESSION_ID]->info = "Job Successfully Deleted";

		

	header("location: $disp_url");

	exit;



}

else if($mode == 'DELPIC')

{

	$txtid = $_GET['id'];



	$file_pic = GetXFromYID("select vPic from news where iPostID=$txtid");

		DeleteFile($file_pic, BLOG_IMG_UPLOAD);



	$q = "update news set vPic='' where iPostID=$txtid";

	$r = sql_query($q, 'BLOG_PIC_D.108');

	

	$_SESSION[PROJ_SESSION_ID]->info = "Image Successfully Deleted";

		

	header("location: ".$edit_url."?mode=E&id=".$txtid);



}



if($mode == "I" || $mode == "U")

{

	$upload_path = BLOG_IMG_UPLOAD;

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



			$q = "update news set vPic='$tmp_name' where iPostID=".$txtid;

			$r = sql_query($q,'BLOG_PIC.107');

						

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
	<script type="text/javascript">
	   	function Validate(frm)
		  {
		    var err = 0;
		    var err_str = "";
		    var err_arr = new Array();
		    var ret_val = true;

		    if(str_trim(frm.txtname.value)==''){
		      err_str = 'Please enter the name of the post';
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

						<form action="<?php echo $edit_url; ?>" name="sol_frm" id='sol_frm' onSubmit="return Validate(this);" method="post" class="kt-form kt-form--label-right" enctype="multipart/form-data">

							<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">

							<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">



							<div class="kt-portlet__body">

								<div class="kt-section kt-section--first">

									<div class="kt-section__body">

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Title*:</label>

											<div class="col-lg-6">

												<input type="text" class="form-control" required name="txttitle" required id="txttitle" value="<?php echo $txttitle; ?>" placeholder="Job Title">

												<!-- <span class="form-text text-muted">Enter the name of the solution</span> -->

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Job Description*:</label>

											<div class="col-lg-6">

												<textarea name="txtdesc" id="txtdesc" required placeholder="Job Description" class="form-control"><?php echo $txtdesc; ?></textarea>

											</div>


										</div>
										
										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Job Prerequisites*:</label>

											<div class="col-lg-6">

												<textarea name="txtprerequisites" required id="txtprerequisites" required placeholder="Job Prerequisites" class="form-control"><?php echo $txtprerequisites; ?></textarea>

											</div>


										</div>

										<!--<div class="form-group row">

											<label class="col-lg-3 col-form-label">Job Location(s)*:</label>

											<div class="col-lg-6">

												<textarea name="txtlocation" id="txtlocation" required placeholder="Job Description" class="form-control summernote"><?php echo $txtlocation; ?></textarea>

											</div>


										</div>-->										

										<!--<div class="form-group row">

											<label class="col-lg-3 col-form-label">Cover Image:</label>

											<div class="col-md-9">

						                      <?php

												$image = '<img src="../images/no-image.png" alt="" />';
												if(IsExistFile($file_pic,BLOG_IMG_UPLOAD))
												{
													$image = '<img src="'.BLOG_IMG_PATH.$file_pic.'" />';
												}



												echo '<div class="fileinput fileinput-new" data-provides="fileinput">';

												echo '<div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">'.$image.'</div>';

												echo '<div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>';

												

												

												echo '<div> <span class="btn btn-secondary btn-file">';

												echo ' <span class="fileinput-new"> Select image </span>';

												echo '<span class="fileinput-exists"> Change </span>';

												echo '<input type="file"  name="file_pic" id="file_pic" class="default" />';

												echo '</span>'; 

												if(IsExistFile($file_pic,BLOG_IMG_UPLOAD))

												{

													$del_pic = $edit_url.'?mode=DELPIC&id='.$txtid;

													echo '<a onClick="ConfirmDelete(\'Image\',\''.$del_pic.'\');" class="btn btn-danger " data-dismiss="fileinput">Remove</a>';

											 	}

												echo '</div>';

												echo '</div>';

												?>

						                    </div>

										</div>-->

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Job Location*:</label>

											<div class="col-lg-6">

												<input type="text" class="form-control" required name="txtlocation" id="txtlocation" value="<?php echo $txtlocation; ?>" placeholder="">

												<!-- <span class="form-text text-muted">Enter the name of the solution</span> -->

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Valid From*:</label>

											<div class="col-lg-6">
												<input type="date" name="txtdfrom" required class="form-control" value="<?php echo $txtdfrom; ?>">
											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Valid To*:</label>

											<div class="col-lg-6">
												<input type="date" name="txtdto" required class="form-control" value="<?php echo $txtdto; ?>">
											</div>

										</div>

										<!--<div class="form-group row">

											<label class="col-lg-3 col-form-label">Rank:</label>

											<div class="col-lg-2">

												<input type="text" class="form-control" name="txtrank" id="txtrank" value="<?php echo $txtrank; ?>">

											</div>

										
											<label class="col-form-label col-lg-1 ">Date</label>
											<div class="col-lg-2">
												<input type="date" name="txtdoe" class="form-control" value="<?php echo $txtdoe; ?>">
												</div>
										</div>-->

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Status*:</label>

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

											<button name="btnDelete" type="button" class="btn btn-danger" onClick="ConfirmDelete('Post','<?php echo $edit_url; ?>?mode=D&id=<?php echo $txtid; ?>');">Delete</button>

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
		<script src="assets/js/pages/crud/forms/widgets/tagify.js" type="text/javascript"></script>

		<script type="text/javascript">
			$(document).ready(function() {
			  $('.summernote').summernote({
			  	height: 750,
			  });
			});
		</script>
		<script type="text/javascript">
			//tagify.settings.whitelist = serverWhitelist;
			/*var tag = $("#kt_tagify_1").val();
			jQuery.get("auto_tags.php", {tag:tag}, function(results) {
		      //alert(results);
		    	 console.log(results);
		    });*/

		    //autocomplete
		    $(document).ready(function(){
				/*$("#kt_tagify_1").keyup(function(){
					alert('keypress')
					$.ajax({
					type: "POST",
					url: "auto_tag.php",
					data:'txttag='+$(this).val(),
					success: function(data){
						alert(data);
					}
					});
				});*/
			});
			    
  
		</script>

		<!--end::Page Scripts -->

	</body>



	<!-- end::Body -->

</html>

