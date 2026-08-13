<?php	
	include "../includes/common.php";
	$PAGE_TITLE = "Product";
	
	$disp_url = 'product_disp.php';
	$edit_url = 'product_edit.php';	
	?>
<!DOCTYPE html>
<html lang="en">
	<?php include "load.head.php"; ?>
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
							<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
								<div id="LBL_INFO"><?php echo $sess_info_str; ?></div>
								<div class="kt-portlet kt-portlet--mobile">
									<div class="kt-portlet__head kt-portlet__head--lg">
										<div class="kt-portlet__head-label">
											<span class="kt-portlet__head-icon">
											<i class="kt-font-brand flaticon2-line-chart"></i>
											</span>
											<h3 class="kt-portlet__head-title">
												Products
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
													<a href="<?php echo $edit_url; ?>" class="btn btn-brand btn-elevate btn-icon-sm">
													<i class="la la-plus"></i>
													New Record
													</a>
												</div>
											</div>
										</div>
									</div>
									<div class="kt-portlet__body">
										<table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
											<thead>
												<tr>
													<th>#</th>
													<th>Name</th>
													<th>Category</th>
													<th>Solution</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody>
												<?php 
													$q = "select * from product order by iSID, iCatID";
													
													$r = sql_query($q,"CAT_D.189");
													
													
													
													$cat_arr = GetXArrFromYID("select iCatID, vName from category where cStatus='A'", 3);
													
													$sol_arr = GetXArrFromYID("select iSID, vName from solutions where cStatus='A'", 3);
													
													
													
													if(sql_num_rows($r))
													
													{
														$last = '';
														for ($i=1; $o = sql_fetch_object($r) ; $i++) { 
													
															$x_id = db_output($o->iProdID);
													
															$x_sid = db_output($o->iSID);
													
															$x_cid = db_output($o->iCatID);
													
															$x_name = $o->vName;
													
															$x_attr = db_output2($o->vAttributes);
													
															
													
															$x_stat = db_output($o->cStatus);
															$x_trademark = db_output($o->cIsTrademark);//MODIF20200428
													
															$x_stat_str = GetStatusImageString('PRODUCT', $x_stat, $x_id, true);
															$x_tm_str = ($x_trademark=='Y')?'&#8482;':''; //MODIF20200428
													
															(($x_cid != 0))? $cat_name_str = $cat_arr[$x_cid]: $cat_name_str ='- undefined -';
																
													
															(isset($x_sid))? $sol_name_str = $sol_arr[$x_sid]: $sol_name_str ='- undefined -';
													
													
													
															(isset($x_name))? $x_name_str = '<a href="'.$edit_url.'?mode=E&id='.$x_id.'">'.$x_name.$x_tm_str.'</a>' : $x_name_str = '- undexfined -'; //MODIF20200428
													
															if($x_sid != $last)
															{
																echo '<tr style="background-color: #ffe65d6b"><td></td><td colspan="6">'.$sol_name_str.'</td></tr>';
																$last = $x_sid;
															}
													
														?>
												<tr>
													<td><?php echo $i; ?></td>
													<td><?php echo $x_name_str; ?></td>
													<td><?php echo $cat_name_str; ?></td>
													<td><?php echo $sol_name_str; ?></td>
													<td><?php echo $x_stat_str; ?></td>
												</tr>
												<?php
													}
													
													}
													
													
													
													?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php include "load.footer.php"; ?>
				</div>
			</div>
		</div>
		<?php include "load.scripts.php"; ?>
	</body>
</html>