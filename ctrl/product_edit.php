<?php
/*
	MODIF20200428 - trademark superscript
*/
include "../includes/common.php";
include "../includes/thumbnail.php";

$PAGE_TITLE = "PIAL | Product Edit";

(isset($_GET['id']))?$txtid = $_GET['id']:$txtid ='0';

if(isset($_GET["mode"])) $mode = $_GET["mode"];
else if(isset($_POST["form_mode"])) $mode = $_POST["form_mode"];
else $mode = "A";

$disp_url = 'product_disp.php';
$edit_url = 'product_edit.php';

if((!empty($_GET['p_id']) && !is_numeric($_GET['p_id'])))
{
	header('location:'.$disp_url);
	exit;
}

$SOLUTION_ARR = GetXArrFromYID("select iSID, vName from solutions where cStatus='A'", 3);
$CATEGORY_ARR = GetXArrFromYID("select iCatID, vName from category where cStatus='A'", 3);
$show_form1 = 'aria-expanded="true"';
$show_form2 = 'aria-expanded="false"';
$show_form3 = 'aria-expanded="false"';

$valid_modes = array("A", "I", "E", "U", "D", "DELPIC","DELDOC");
$mode = EnsureValidMode($mode, $valid_modes, "A");

if($mode == 'A')
{
	$txtid = '0';
	$cmbsolid = '';
	$cmbcategoryid = '';
	$txtname = '';
	$txtdesc = '';
	$txturlname = "";
	$txtapplication = '';
	$txtkeyfeature = '';
	$txtattributes= '';
	$txtspec='';
	$txtother_spec ='';
	$txttech_spec='';
	$file_pic ='';
	$file_doc ='';
	$txtrank = '';
	$txtseotitle = '';
	$txtseodesc ='';
	$txtseokeywords='';
	$rdstatus = 'A';
	$rdtrademark = 'N'; //MODIF20200428
	$form_mode = "I";
	$modalTITLE = 'Add Product';
}
else if($mode == 'I')
{
	//print_r($_POST);exit;
		$txtid = NextID('iProdID','product');
		$cmbsolid = $_POST['cmbsolid'];
		$cmbcategoryid = $_POST['cmbcategoryid'];
		$txtname = $_POST['txtname'];
		$txturlname = GetUrlName($txtname);
		$txtdesc = db_input($_POST['txtdesc']);
		$txtapplication = db_input($_POST['txtapplication']);
		$txtkeyfeature = db_input($_POST['txtkeyfeature']);
//------- predefined tables --------------
		$txtattributes= db_input(GetTableforView());//getting the table structure;
		$txtspec= db_input(GetTableforView());
		$txtother_spec= db_input(GetTableforView());
		$txttech_spec= db_input(GetTableforView());
//---------------------
		//$txtrank = db_input($_POST['txtrank']);
		$txtseotitle = db_input($_POST['txtseotitle']);
		$txtseodesc = db_input($_POST['txtseodesc']);
		$txtseokeywords = db_input($_POST['txtseokeywords']);
		(!empty($_POST['txtrank']))? $txtrank = db_input($_POST['txtrank']): $txtrank = NextID('iRank','product','', "iSID=$cmbsolid");
		$rdstatus = db_input($_POST['rdstatus']);
		$rdtrademark = db_input($_POST['rdtrademark']);//MODIF20200428
		$q = "insert into product values($txtid, $cmbsolid, $cmbcategoryid, '$txtname', '$txturlname', '$txtdesc', '$txtapplication', '$txtkeyfeature', '$txtattributes','$txtspec','$txtother_spec','$txttech_spec','','', '', '', '', $txtrank, '$rdtrademark', '$rdstatus')"; //MODIF20200428
		
		$r = sql_query($q, 'PROD_E.62');
		//header("location: ".$edit_url."?mode=E&id=".$txtid);
		$_SESSION[PROJ_SESSION_ID]->success_info = "Product Details Successfully Inserted";
}
else if($mode == 'E')
{
	$q = "select * from product where iProdID=$txtid";
	$r = sql_query($q, 'PROD.E.70');
	
	if(!sql_num_rows($r))
	{
		header("location: $edit_url");
		exit;
	}

	$show_form1 = 'aria-expanded="false"';
	$show_form2 = 'aria-expanded="true"';
	$show_form3 = 'aria-expanded="false"';
	
	$o = sql_fetch_object($r); 
	$txtid = db_output($o->iProdID);
	$cmbsolid = db_output($o->iSID);
	$cmbcategoryid = db_output($o->iCatID);
	$txtname = $o->vName;
	$txturlname = $o->vUrlName;
	$txtdesc = db_output($o->vDesc);
	$txtapplication = db_output2($o->vApplication);
	$txtkeyfeature = db_output2($o->vKeyFeatures);
	$file_doc = db_output($o->vDoc);
	$txtrank = db_output($o->iRank);
	$rdstatus = db_output($o->cStatus);
	$rdtrademark = db_output($o->cIsTrademark); //MODIF20200428
	//---------------- form 2 ----------------------
	$txtattributes = db_output2($o->vAttributes);
	$txtspec = db_output2($o->vSpec);
	//-------------- end ----------------------
	//--------------- form 3 -------------------
	$txtother_spec = db_output2($o->vOtherSpec);
	$txttech_spec = db_output2($o->vTechSpec);
	$file_pic = db_output($o->vTechPic);
	//-------------- end  ----------------------
	//--------------- form 4 -------------------
	$txtseotitle = db_output($o->vSeoTitle);
	$txtseodesc = db_output($o->vSeoDesc);
	$txtseokeywords = db_output($o->vSeoKeywords);
	//-------------- end  ----------------------
	$form_mode = "U";
	$modalTITLE = 'Edit Product';
}
else if($mode == 'U')
{
	if(isset($_POST['action']) && $_POST['action']==1)
	{
		$txtid = $_POST['txtid'];
		$cmbsolid = $_POST['cmbsolid'];
		$cmbcategoryid = $_POST['cmbcategoryid'];
		$txtname = $_POST['txtname'];
		$txturlname = GetUrlName($txtname);
		$txtdesc = db_input($_POST['txtdesc']);
		$txtapplication = db_input($_POST['txtapplication']);
		$txtkeyfeature = db_input($_POST['txtkeyfeature']);
		(!empty($_POST['txtrank']))? $txtrank = db_input($_POST['txtrank']): $txtrank = NextID('iRank','product','', "iSID=$cmbsolid");
		//$txtrank = db_input($_POST['txtrank']);
		$rdstatus = db_input($_POST['rdstatus']);
		$rdtrademark = db_input($_POST['rdtrademark']); //MODIF20200428
	
		$q = "update product set iCatID='$cmbcategoryid', vName='$txtname', vUrlName='$txturlname', vDesc='$txtdesc', vApplication='$txtapplication', vKeyFeatures='$txtkeyfeature', iRank=$txtrank, cStatus='$rdstatus', cIsTrademark='$rdtrademark' where iProdID=$txtid"; //MODIF20200428
		$r = sql_query($q, 'PROD_E.103');
	}
	if(isset($_POST['action']) && $_POST['action']==2)
	{
		$txtid = $_POST['txtid'];
		$txtattributes = db_input($_POST['txtattributes']);
		$txtspec = db_input($_POST['txtspec']);
		
		$q1 = "update product set vAttributes='$txtattributes', vSpec='$txtspec' where iProdID=$txtid";
		$r1 = sql_query($q1, 'PROD_E.148');
	}
	if(isset($_POST['action']) && $_POST['action']==3)
	{
		$txtid = $_POST['txtid'];
		$txtother_spec = db_input($_POST['txtother_spec']);
		$txttech_spec = db_input($_POST['txttech_spec']);
		
		$q2 = "update product set vOtherSpec='$txtother_spec', vTechSpec='$txttech_spec' where iProdID=$txtid";
		$r2 = sql_query($q2, 'PROD_E.148');
	}
	if(isset($_POST['action']) && $_POST['action']==4)
	{
		$txtid = $_POST['txtid'];
		$txtseotitle = db_input($_POST['txtseotitle']);
		$txtseodesc = db_input($_POST['txtseodesc']);
		$txtseokeywords = db_input($_POST['txtseokeywords']);
		
		$q2 = "update product set vSeoTitle='$txtseotitle', vSeoDesc='$txtseodesc', vSeoKeywords='$txtseokeywords' where iProdID=$txtid";
		$r2 = sql_query($q2, 'PROD_E.355');
	}
}
else if($mode == 'DELPIC')
{
	$txtid = $_GET['id'];
	$file_pic = GetXFromYID("select vTechPic from product where iProdID=$txtid");
		DeleteFile($file_pic, TECH_IMG_UPLOAD);
	$q = "update product set vTechPic='' where iProdID=$txtid";
	$r = sql_query($q, 'TECH_PIC.D.108');
	
	$_SESSION[PROJ_SESSION_ID]->info = "Image Successfully Deleted";
		
	header("location: ".$edit_url."?mode=E&id=".$txtid);
}
if($mode == "I" || $mode == "U")
{
	if(isset($_POST['action']) && $_POST['action']==1)
	{
		$upload_path = PRODUCT_DOC_UPLOAD;
		$uploaded_file = $_FILES["file_doc"]["name"];
		if(is_uploaded_file($_FILES["file_doc"]["tmp_name"]))
		{
			if($mode=="U")	// if in update mode, delete the previous uploaded file...
			{
				$file_name = GetXFromYID("select vDoc from product where iProdID=$txtid");
				DeleteFile($file_name, $upload_path);
			}
			$file_name = $txtid . "_doc_" . NormalizeFilename($uploaded_file); // normalize the file name
			copy($_FILES["file_doc"]["tmp_name"], $upload_path . $file_name);
			$q = "update product set vDoc='$file_name' where iProdID=$txtid";
			$r = sql_query($q, 'PROD_DOC.156');
			
		}
	}
	if(isset($_POST['action']) && $_POST['action']==3)
	{
		
		$upload_path = TECH_IMG_UPLOAD;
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
			$q = "update product set vTechPic='$tmp_name' where iProdID=".$txtid;
			$r = sql_query($q,'TECH_PIC.107');
						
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
	}
	$_SESSION[PROJ_SESSION_ID]->success_info = "Product Details Successfully Updated";
	header("location: ".$edit_url."?mode=E&id=".$txtid);
}
if($mode=='D')
{
	$q ="delete from product where iProdID=$txtid";
	$r = sql_query($q);
	$q1 ="delete from product_images where iProdID=$txtid";
	$r1 = sql_query($q1);
	$_SESSION[PROJ_SESSION_ID]->error_info = "Product Details Successfully Deleted";
	header("location: $disp_url");
	exit;
}
?>
<!DOCTYPE html>

<html lang="en">
	<?php include "load.head.php"; ?>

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
	<body class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--fixed kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading">

		<div class="kt-grid kt-grid--hor kt-grid--root">
			<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">

				<div class="kt-aside  kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop" id="kt_aside">
					<?php include "load.menu.php" ?>

				</div>

				<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">
					<div id="kt_header" class="kt-header kt-grid__item  kt-header--fixed ">
					
						<div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
							<div id="kt_header_menu" class="kt-header-menu kt-header-menu-mobile  kt-header-menu--layout-default ">
								
							</div>
						</div>

						<div class="kt-header__topbar">
							
							<?php include "load.user.php"; ?>
							
						</div>

					</div>

					<div class="kt-content  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" id="kt_content">
						<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
						
						
					<div id="LBL_INFO"><?php echo $sess_info_str; ?></div>
						<div class="kt-portlet ">
							<div class="kt-portlet__head">
								<div class="kt-portlet__head-label">
									<h3 class="kt-portlet__head-title">
										<?php echo $modalTITLE; 
											if($mode == 'E')
											{
												$images_url = 'product_images.php?pid='.$txtid;
												?>
												&nbsp;&nbsp; <button type="button" onclick="location.href='<?php echo $images_url; ?>'" class="btn btn-primary">Upload Images</button>
												<?php
											}
										?> 
									</h3>
								</div>
							</div>
							<div class="kt-portlet__body">
								
								<div class="accordion  accordion-toggle-arrow" id="accordionExample4">
									<div class="card">
										<div class="card-header" id="headingOne4">
											<div class="card-title" data-toggle="collapse" data-target="#collapseOne4" aria-expanded="false" aria-controls="collapseOne4">
												<i class="flaticon2-layers-1"></i> Product Information
											</div>
                                                <span>Copy This To Add Trademarks &#8482;</span>
										</div>
										<div id="collapseOne4" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample4">
											<div class="card-body">
												<form method="post" id="form_one" name="form_one" action="<?php echo $edit_url; ?>" enctype="multipart/form-data" class="kt-form kt-form--label-right">
													<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">
													<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">
													<input type="hidden" name="action" value="1">
													<div class="kt-portlet__body">
														<div class="kt-section kt-section--first">
															
															<div class="kt-section__body">
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Name <span style="color: red;">*</span> :</label>
																	<div class="col-lg-6">
																		<input type="text" name="txtname" required id="txtname" value="<?php echo $txtname; ?>" class="form-control" placeholder="Product name">
																		
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Solution:</label>
																	<div class="col-lg-6">
																		<?php echo FillCombo($cmbsolid, 'cmbsolid', 'COMBO', '', 'Y', $SOLUTION_ARR) ?>
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Category:</label>
																	<div class="col-lg-6">
																		<?php echo FillCombo($cmbcategoryid, 'cmbcategoryid', 'COMBO', '', '0', $CATEGORY_ARR) ?>

																	</div>
																</div>
																
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Product Description:</label>
																	<div class="col-lg-6">
																		<textarea class="form-control" required rows="8" name="txtdesc"><?php echo $txtdesc; ?></textarea>
																		<span class="form-text text-muted">Enter the description of the product</span>
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Product Application:</label>
																	<div class="col-lg-6">
																		<textarea class="form-control summernote-two" rows="8" name="txtapplication"><?php echo $txtapplication; ?></textarea>
																		<span class="form-text text-muted">Enter the applications of the product</span>
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Product Key Features:</label>
																	<div class="col-lg-6">
																		<textarea class="form-control summernote-two" rows="8" name="txtkeyfeature"><?php echo $txtkeyfeature; ?></textarea>
																		<span class="form-text text-muted">Enter the key features of the product</span>
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Upload Broucher:</label>
																		<div class="col-md-9">
																			<?php
																				$file_doc = '';
																				if(IsExistFile($file_doc,PRODUCT_DOC_UPLOAD))
																					$file_doc = PRODUCT_DOC_PATH.$file_doc;
															
																				echo '<div class="fileinput fileinput-new" data-provides="fileinput">';
																				echo '<div class="input-group input-large">';
																				echo '<div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">';
																				
																				
																				echo '<i class="fa fa-file fileinput-exists"></i>&nbsp;';
																				echo '<span class="fileinput-filename"> </span>';
																				echo '</div>'; 
																				echo '<span class="input-group-addon btn default btn-file">';
																				echo '<span class="fileinput-new"> Select file </span>'; 
																				echo '<input type="file" name="file_doc" id="file_doc" class="default" />';
																				echo '</span>'; 
																				
																				if(IsExistFile($file_doc,PRODUCT_DOC_UPLOAD))
																				{
																					$del_doc = $edit_url.'?mode=DELDOC&id='.$txtid;
																					
																					echo ' <a href="" onclick="ConfirmDelete(\'Product Broucher\',\''.$del_doc.'\');" class="btn btn-danger">Remove</a>&nbsp;&nbsp';
																					echo ' <a href="'.$file_doc.'" target="_blank"  data-dismiss="fileinput">VIEW</a>';
																				}
																				echo '</div>';
																				echo '</div>';
																			?>
																		</div>
																	</div>
																	<div class="form-group row" style="display: none;">
																	<label class="col-lg-3 col-form-label">Rank :</label>
																	<div class="col-lg-2">
																		<input type="text" name="txtrank" id="txtrank" value="<?php echo $txtrank; ?>" class="form-control" placeholder="Product name">
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Trademark <sup>TM</sup> :</label>
																	<div class="col-lg-2">
																		<div class="kt-radio-inline">
																			<?php echo FillRadios($rdtrademark, 'rdtrademark', $YES_ARR, '', 'B')?>
																		</div>
																	</div>
																	<label class="col-lg-1 col-form-label">Status:</label>
																	<div class="col-lg-6">
																		<div class="kt-radio-inline">
																			<?php echo FillRadios($rdstatus, 'rdstatus', $STATUS_ARR, '', 'B')?>
																		</div>
																	</div>
																</div>

																<?php if(is_numeric($txtid)) { ?>
																	<div class="form-group row">
																		<label class="col-lg-3 col-form-label">URL : &nbsp;</label>
																		<div class="col-lg-9 mt-3">
																			<?php echo GetSeoURL($txtid,$cmbcategoryid,$txturlname,'PROD'); ?>
																		</div>
																	</div>
																<?php } ?>
															</div>
														</div>
													</div>
													<div class="kt-portlet__foot">
														<div class="kt-form__actions">
															<div class="row">
																<div class="col-lg-3"></div>
																<div class="col-lg-6">
																	<button type="button" onclick="location.href='<?php echo $disp_url;?>'" class="btn btn-secondary">Back</button>
																	<?php if($mode == 'E'){ ?>
																	<input type="submit" name="btn_save" value="Update" class="btn btn-success">
																	<button name="btnDelete" type="button" class="btn btn-danger" onClick="ConfirmDelete('Product','<?php echo $edit_url; ?>?mode=D&id=<?php echo $txtid; ?>');">Delete</button>
																<?php } else { ?>
																	<input type="submit" name="save_info" value="save" class="btn btn-success">
																<?php } ?>
																</div>
															</div>
														</div>
													</div>
												</form>
										</div>
									</div>
						<?php if($mode == 'E'){ ?>
									<div class="card">
										<div class="card-header" id="headingTwo4">
											<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseTwo4" aria-expanded="true" aria-controls="collapseTwo4">
												<i class="flaticon2-layers-1"></i> Additional Details
											</div>
										</div>
										<div id="collapseTwo4" class="collapse" aria-labelledby="headingTwo1" data-parent="#accordionExample4">
											<div class="card-body">
												<form method="post" id="form_two" name="form_two" action="<?php echo $edit_url; ?>"  class="kt-form kt-form--label-right">
													<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">
													<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">
													<input type="hidden" name="action" value="2">
													
													<div class="kt-portlet__body">
														<div class="kt-section kt-section--first">
															<!-- <h3 class="kt-section__title">Product Info:</h3> -->
															<div class="kt-section__body">
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Attributes <span style="color: red;">*</span> :</label>
																	<div class="col-lg-6">
																		<textarea class="form-control summernote" rows="8" name="txtattributes"><?php echo $txtattributes; ?></textarea>
																		<span class="form-text text-muted">Please enter attributes of the product</span>
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Specifications <span style="color: red;">*</span> :</label>
																	<div class="col-lg-6">
																		<textarea class="form-control summernote" rows="8" name="txtspec"><?php echo $txtspec; ?></textarea>
																		<span class="form-text text-muted">Please enter specification of the product</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="kt-portlet__foot">
														<div class="kt-form__actions">
															<div class="row">
																<div class="col-lg-3"></div>
																<div class="col-lg-6">
																	<button type="button" onclick="location.href='<?php echo $disp_url;?>'" class="btn btn-secondary">Back</button>
																	<input type="submit" name="save_two" value="save" class="btn btn-success">
																</div>
															</div>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
									<div class="card">
										<div class="card-header" id="headingThree4">
											<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseThree4" aria-expanded="false" aria-controls="collapseThree4">
												<i class="flaticon2-layers-1"></i> Technical Details
											</div>
										</div>
										<div id="collapseThree4" class="collapse" aria-labelledby="headingThree1" data-parent="#accordionExample4">
											<div class="card-body">
												<form method="post" id="form_three" name="form_three" action="<?php echo $edit_url; ?>" enctype="multipart/form-data" class="kt-form kt-form--label-right">
													<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">
													<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">
													<input type="hidden" name="action" value="3">
													
													<div class="kt-portlet__body">
														<div class="kt-section kt-section--first">
															<!-- <h3 class="kt-section__title">Product Info:</h3> -->
															<div class="kt-section__body">
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Technical Specifications :</label>
																	<div class="col-lg-6">
																		<textarea class="form-control summernote" rows="8" name="txttech_spec"><?php echo $txttech_spec; ?></textarea>
																		<span class="form-text text-muted">Please enter technical specification of the product</span>
																	</div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Technical Image:</label>
																	<div class="col-md-9">
												                      <?php
																		$image = '<img src="../images/no-image.png" alt="" />';
																		if(IsExistFile($file_pic,TECH_IMG_UPLOAD))
																			$image = '<img src="'.TECH_IMG_PATH.$file_pic.'" />';
																		echo '<div class="fileinput fileinput-new" data-provides="fileinput">';
																		echo '<div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">'.$image.'</div>';
																		echo '<div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>';
																		
																		
																		echo '<div> <span class="btn btn-secondary btn-file">';
																		echo ' <span class="fileinput-new"> Select image </span>';
																		echo '<span class="fileinput-exists"> Change </span>';
																		echo '<input type="file" name="file_pic" id="file_pic" class="default" />';
																		echo '</span>'; 
																		if(IsExistFile($file_pic,TECH_IMG_UPLOAD))
																		{
																			$del_pic = $edit_url.'?mode=DELPIC&id='.$txtid;
																			echo '<a onClick="ConfirmDelete(\'Technical Image\',\''.$del_pic.'\');" class="btn btn-danger" data-dismiss="fileinput">Remove</a>';
																	 	}
																		echo '</div>';
																		echo '</div>';
																		?>
												                    </div>
																</div>
																<div class="form-group row">
																	<label class="col-lg-3 col-form-label">Other Specifications :</label>
																	<div class="col-lg-6">
																		<textarea class="form-control summernote" rows="8" name="txtother_spec"><?php echo $txtother_spec; ?></textarea>
																		<span class="form-text text-muted">Please enter other specification of the product</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="kt-portlet__foot">
														<div class="kt-form__actions">
															<div class="row">
																<div class="col-lg-3"></div>
																<div class="col-lg-6">
																	<button type="button" onclick="location.href='<?php echo $disp_url;?>'" class="btn btn-secondary">Back</button>
																	<input type="submit" name="save_three" value="save" class="btn btn-success">
																</div>
															</div>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
									<div class="card">
										<div class="card-header" id="headingTwo4">
											<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseFour4" aria-expanded="true" aria-controls="collapseFour4">
												<i class="flaticon2-layers-1"></i> SEO Details
											</div>
										</div>
										<div id="collapseFour4" class="collapse" aria-labelledby="headingTwo1" data-parent="#accordionExample4">
											<div class="card-body">
												<form method="post" id="form_two" name="form_two" action="<?php echo $edit_url; ?>"  class="kt-form kt-form--label-right">
													<input type="hidden" name="form_mode" value="<?php echo $form_mode; ?>">
													<input type="hidden" name="txtid" value="<?php echo $txtid; ?>">
													<input type="hidden" name="action" value="4">
													
													<div class="kt-portlet__body">
														<div class="kt-section kt-section--first">
															<!-- <h3 class="kt-section__title">Product Info:</h3> -->
															<div class="kt-section__body">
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
															</div>
														</div>
													</div>
													<div class="kt-portlet__foot">
														<div class="kt-form__actions">
															<div class="row">
																<div class="col-lg-3"></div>
																<div class="col-lg-6">
																	<button type="button" onclick="location.href='<?php echo $disp_url;?>'" class="btn btn-secondary">Back</button>
																	<input type="submit" name="save_two" value="save" class="btn btn-success">
																</div>
															</div>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
						<?php } ?>
								</div>
								<!--end::Accordion-->
							</div>
						</div>
									<!--end::Portlet-->
						</div>

					</div>
					<?php include "load.footer.php"; ?>

				</div>
			</div>
		</div>
		<?php include "load.scripts.php"; ?>
		
		<script type="text/javascript">
			$(document).ready(function() {
			  $('.summernote').summernote();
			  $('.summernote-two').summernote({
			  	 toolbar: [
				    // [groupName, [list of button]]
				    /*['style', ['bold', 'italic', 'underline', 'clear']],
				    ['font', ['strikethrough', 'superscript', 'subscript']],
				    ['fontsize', ['fontsize']],
				    ['color', ['color']],*/
				    ['para', ['ul']],
				    ['view', ['codeview']],
				    // ['height', ['height']]
				  ]
				});
			});
		</script>
		<!--end::Page Scripts -->
	</body>

</html>
