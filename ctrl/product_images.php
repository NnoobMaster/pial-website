<?php

include "../includes/common.php";

include "../includes/thumbnail.php";



$PAGE_TITLE = "Product Images";



if(isset($_GET['pid']) && $_GET['pid'] !== 0) 

{

	$txtid = $_GET['pid'];

}

else if(isset($_POST['txtid']) && $_POST['txtid'] !== 0)

{

	$txtid = $_POST['txtid'];



}

else

{

	header("location: index.php");

	exit;

}



if(isset($_GET["mode"])) $mode = $_GET["mode"];

else if(isset($_POST["mode"])) $mode = $_POST["mode"];

else $mode = "E";



$disp_url = 'product_images.php';

$edit_url = 'product_images.php';



$valid_modes = array("E","U","D");

if($mode == 'E')

{

	$cmbtype = '';

	$file_pic ='';

	$form_mode = 'U';

}

elseif($mode == 'U')

{

	$upload_path = PRODUCT_IMG_UPLOAD;





	for($i=0;$i<count($_FILES["file_pic"]["name"]);$i++)

	{

		$cmbtype = $_POST['cmbtype'];

		$uploaded_pic = $_FILES["file_pic"]["name"][$i];

		$name = basename($_FILES['file_pic']['name'][$i]);

		$file_type = $_FILES['file_pic']['type'][$i];

		$size = $_FILES['file_pic']['size'][$i];

		$extension = substr($name, strrpos($name, '.') + 1);



		if(IsValidFile($file_type, $extension, 'P') && $size<=3145728)

		{

			$txtimgid = NextID('iPImgID','product_images');

			$pic_name = $_FILES['file_pic']['name'][$i];

			$newname = NOW3.'-'.NormalizeFilename($pic_name);

		    //$rank = NextID('iPImgID', 'product_images', 0 , 'iProdID='.$txtid.' and cType="'.$cmbtype.'"')	;
        
			$tmp_name = "TMP_".NOW3.$txtimgid.$pic_name;

			//DeleteFile($tmp_name, $upload_path);

			$q = "insert into product_images values ($txtimgid, '$txtid', '$cmbtype', '', '$tmp_name','2', 'A')";

			$r = sql_query($q,'IMAGES.50');



			$dir = opendir($upload_path);

			copy($_FILES["file_pic"]["tmp_name"][$i], $upload_path . $tmp_name);

			ThumbnailImage($pic_name, $newname, $upload_path, 250, 200); // thumbnail
			
			closedir($dir);		// close the directory

			//$_SESSION[PROJ_SESSION_ID]->success_info = "Image successfully uploaded";

		}

		else

		{

			if($size>3145728)

				$_SESSION[PROJ_SESSION_ID]->error_info = "Image Could Not Be Uploaded as the File Size is greate then 3MB";

			elseif(!in_array($extension,$IMG_TYPE))

				$_SESSION[PROJ_SESSION_ID]->error_info = "Image only upload files that end in types: ".implode(',',$IMG_TYPE).". Please select a new file to upload and submit again.";

		}

			

	}

	

	if(isset($_POST["btn_submit"]))

	{

		$arr=$_POST['txttutid'];

	   foreach($arr as $key=>$obj)

	   {

			$txtpicid=$obj['txtpicid'];

			$txttitledis=$obj['txttitle'];
			
			$txtrankid=$obj['txtrank'];

	

			$q = "update product_images set vTitle='$txttitledis',  iRank='$txtrankid' where iPImgID='$txtpicid'";

			$r = sql_query($q, 'IMAGES.79');

		}

	}

	

	header("location:".$disp_url."?pid=".$txtid);

	exit;

}

elseif($mode == 'D')

{

	$file_pic = $_GET['file_pic'];
	$picid = $_GET['picid'];

	if(!empty($file_pic))

		DeleteFile($file_pic,PRODUCT_IMG_UPLOAD);



	$q = "delete from product_images where iPImgID=$picid";

	$r = sql_query($q,"IMAGES.93");

	

	header("location:".$disp_url."?pid=".$txtid);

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

							<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">

								<div style="display: none;" class="alert alert-light alert-elevate" role="alert">

									<div class="alert-icon"><i class="flaticon-warning kt-font-brand"></i></div>

									<div class="alert-text">

										DataTables is a plug-in for the jQuery Javascript library. It is a highly flexible tool, based upon the foundations of progressive enhancement, and will add advanced interaction controls to any HTML table.

										<br>For more info see <a class="kt-link kt-font-bold" href="https://datatables.net/" target="_blank">the official home</a> of the plugin.

									</div>

								</div>

						<!-- image upload form area--------------  -->

					

					<div class="kt-portlet">

						<!--begin::Form-->

						<form action="<?php echo $edit_url; ?>" method="post" class="kt-form kt-form--label-right" enctype="multipart/form-data">

							<input type="hidden" name="mode" value="<?php echo $form_mode; ?>">

							<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">


                            <div id="LBL_INFO"><?php echo $sess_info_str; ?></div>

							<div class="kt-portlet__body">

								<div class="kt-section kt-section--first">

									<h3 class="kt-section__title">Product Images:</h3>

									<div class="kt-section__body">



										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Select Image Type:</label>

											<div class="col-lg-6">

											<?php echo FillCombo($cmbtype, 'cmbtype', 'COMBO', '', 'Y', $IMAGE_TYPE_ARR); ?>

												<!-- <span class="form-text text-muted">Select the type of the image </span> -->

											</div>

										</div>

										<div class="form-group row">

											<label class="col-lg-3 col-form-label">Upload Images:</label>

												<div class="col-md-9">

													<?php

														$file_pic = '';

														if(IsExistFile($file_pic,PRODUCT_IMG_UPLOAD))

															$file_pic = PRODUCT_IMG_PATH.$file_pic;

									

														echo '<div class="fileinput fileinput-new" data-provides="fileinput">';

														echo '<div class="input-group input-large">';

														echo '<div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">';

														

														

														echo '<i class="fa fa-file fileinput-exists"></i>&nbsp;';

														echo '<span class="fileinput-filename"> </span>';

														echo '</div>'; 

														echo '<span class="input-group-addon btn default btn-file">';

														echo '<span class="fileinput-new"> Select file </span>'; 

														echo '<span class="fileinput-exists"> Change </span>';

                          

														echo '<input type="file" name="file_pic[]" multiple id="file_pic" onChange="ValidateFileUpload("file_pic","P")">';

														echo '</span>'; 



														echo '</div>';

														echo '</div>';

													?>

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

											<input type="submit" name="btn_save" value="Upload" class="btn btn-success">

											<!-- <input type="reset" name="btn_reset" value="Reset" class="btn btn-secondary"> -->

										</div>

									</div>

								</div>

							</div>

						</form>

					</div>





								<div class="kt-portlet kt-portlet--mobile">

									<div style="display: none;" class="kt-portlet__head kt-portlet__head--lg">

										<div class="kt-portlet__head-label">

											<span class="kt-portlet__head-icon">

												<i class="kt-font-brand flaticon2-line-chart"></i>

											</span>

											<h3 class="kt-portlet__head-title">

												

											</h3>

										</div>

										<div class="kt-portlet__head-toolbar">

											<div class="kt-portlet__head-wrapper">

												<div class="kt-portlet__head-actions">

													<div style="display: none;" class="dropdown dropdown-inline">

														<button type="button" class="btn btn-default btn-icon-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

															<i class="la la-download"></i> Export

														</button>

														<div class="dropdown-menu dropdown-menu-right">

															<ul class="kt-nav">

																<li class="kt-nav__section kt-nav__section--first">

																	<span class="kt-nav__section-text">Choose an option</span>

																</li>

																<li class="kt-nav__item">

																	<a href="#" class="kt-nav__link">

																		<i class="kt-nav__link-icon la la-print"></i>

																		<span class="kt-nav__link-text">Print</span>

																	</a>

																</li>

																<li class="kt-nav__item">

																	<a href="#" class="kt-nav__link">

																		<i class="kt-nav__link-icon la la-copy"></i>

																		<span class="kt-nav__link-text">Copy</span>

																	</a>

																</li>

																<li class="kt-nav__item">

																	<a href="#" class="kt-nav__link">

																		<i class="kt-nav__link-icon la la-file-excel-o"></i>

																		<span class="kt-nav__link-text">Excel</span>

																	</a>

																</li>

																<li class="kt-nav__item">

																	<a href="#" class="kt-nav__link">

																		<i class="kt-nav__link-icon la la-file-text-o"></i>

																		<span class="kt-nav__link-text">CSV</span>

																	</a>

																</li>

																<li class="kt-nav__item">

																	<a href="#" class="kt-nav__link">

																		<i class="kt-nav__link-icon la la-file-pdf-o"></i>

																		<span class="kt-nav__link-text">PDF</span>

																	</a>

																</li>

															</ul>

														</div>

													</div>

													&nbsp;

													<!-- <a href="<?php echo $edit_url; ?>" class="btn btn-brand btn-elevate btn-icon-sm">

														<i class="la la-plus"></i>

														New Record

													</a> -->

												</div>

											</div>

										</div>

									</div>

									<div class="kt-portlet__body">

										<form action="<?php echo $edit_url; ?>" method="post" class="kt-form kt-form--label-right" enctype="multipart/form-data">

											<input type="hidden" name="mode" value="<?php echo $form_mode; ?>">

											<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">



										<!--begin: Datatable -->

										<table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">

											<thead>

												<tr>

													<th>#</th>

													<th>Title</th>

													<th>Type</th>

													<th>Image</th>
													
													<th width="10%">Rank</th>

													<th>Delete</th>

												</tr>

											</thead>

											<tbody>

												<?php 

													$cond = 'and iProdID='.$txtid;

												  				

													$q="select * from product_images where 1 $cond order by cType DESC, iRank ASC";

													$r=sql_query($q,"IMAGES.342");

													$count_record=sql_num_rows($r);

													$data_arr = sql_get_data($r);



													$i = '1';

													 foreach($data_arr as $o)

													{

														$x_txtpicid = $o->iPImgID;

														$file_name= $o->vPic;

														$x_type= $o->cType;
														
														$x_rank = $o->iRank;

														$x_txttitle = db_output($o->vTitle);

														/*if(IsExistFile($file_name,EVENT_IMAGES_UPLOAD))

														{*/

															$x_type_str = $IMAGE_TYPE_ARR[$x_type];

															$x_i_str = $i.'.';

															

															echo '<tr>';

															echo '<td align="right">'.$x_i_str.'</td>';

															echo '<input type="hidden" name="txttutid['.$x_txtpicid.'][txtpicid]"  value="'.$x_txtpicid.'" class="micro_num"  />';

															echo ' <td><input type="text" name="txttutid['.$x_txtpicid.'][txttitle]"  value="'.$x_txttitle.'" class="form-control showhide" style="border:0;" readonly="" />

									          				<p></p></td>';

															

															// echo '<td>'.PRODUCT_IMG_PATH.$file_name.'</td>';

															echo '<td>'.$x_type_str.'</td>';

															echo '<td><img src="'.PRODUCT_IMG_PATH.$file_name.'" style="border: 1px solid #000000" width="50px" target="_blank" /></td>';
															
																echo ' <td><input type="text" name="txttutid['.$x_txtpicid.'][txtrank]"  value="'.$x_rank.'" class="form-control showhide" onKeyPress="return isNumber(event)" style="border:0;" readonly="" />
									          				<p></p></td>';

															echo '<td style="text-align:center"><a href="'.$edit_url.'?mode=D&file_pic='.$file_name.'&picid='.$x_txtpicid.'&pid='.$txtid.'">Delete'.DELETE_IMG.'</a></td>';

															echo '</tr>';

															

															$i++;	

														//}

													}

												  ?>												

											</tbody>

										</table>

										 <?php

										if($form_mode=='U' || !empty($txtid)) 

										{

										?>

										<div class="kt-portlet__foot">

											<div class="kt-form__actions">

												<div class="row">

													<div class="col-lg-3"></div>

													<div class="col-lg-6">

								          				<button class="btn btn-default" type="button" id="enablebutton" onClick="edittitlemode();">Edit</button>

								          				<input type="submit" name="btn_submit" value="Save" class="btn btn-primary">

													</div>

												</div>

											</div>

										</div>

										    

								 <?php

										}

										?>



										<!--end: Datatable -->

									</div>

								</div>

							</div>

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

		<script >

		document.getElementById('enablebutton').onclick = function() {

		   // document.getElementsByClassName('showhide').removeAttribute('readonly');

		   $('.showhide').removeAttr('readonly')

		   $('.showhide').css({"border-color": "#5867dd", 

		             "border-width":"2px", 

		             "border-style":"solid"});

		  

		};

		</script>

		<script type="text/javascript">

					

		function ValidateFileUpload(file_name,upload_type)

		{

			if(upload_type=='P')

			{

				var file_type = new Array('.jpg','.jpeg','.pjpeg','.png','.PNG','.JPG','.JPEG','.PJPEG');

				var mime_type2 = new Array('image/pjpeg', 'image/jpeg', 'image/png','image/jpg', 'application/download');

			}

			else

			{

				var file_type = new Array('.gif','.png','.pjpeg','.jpeg','.jpg','.bmp','.GIF','.PNG','.PJPEG','.JPEG','.JPG','.BMP');

				var mime_type2 = new Array('image/gif','image/png','image/pjpeg','image/jpeg','image/jpg','image/bmp');

			}

			

			var file = document.getElementById(file_name).value;

			var mime_type = document.getElementById(file_name).files[0].type;

		    allowSubmit = false;

		    allowSubmit2 = false;

		    if (!file) return;

		    while (file.indexOf("\\") != -1)

		    file = file.slice(file.indexOf("\\") + 1);

		    ext = file.slice(file.indexOf(".")).toLowerCase();



		for (var i = 0; i < file_type.length; i++) {

				if (file_type[i] == ext) { allowSubmit = true; break; }

			}



		    for (var i = 0; i < mime_type2.length; i++) {

				if (mime_type2[i] == mime_type) { allowSubmit2 = true; break; }

			}



		    if(allowSubmit && allowSubmit2) return true;

		    else

			{

				if(!allowSubmit)

				{

					document.getElementById(file_name).value='';

					alert("Please only upload files that end in types:  "

					+ (file_type.join("  ")) + "\nPlease select a new "

					+ "file to upload and submit again.");

				}



				if(!allowSubmit2)

				{

					document.getElementById(file_name).value='';

					alert("Please only upload files that end in types:  "

					+ (mime_type2.join("  ")) + "\nPlease select a new "

					+ "file to upload and submit again.");

				}

			}



		    return false;

		}

        
        function isNumber(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
          }

		</script>



		<!--end::Page Scripts -->

	</body>



	<!-- end::Body -->

</html>

