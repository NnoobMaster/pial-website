<?php

/*
	MODIF20200428 - showing trademark
*/

include "../includes/common.php";

$PAGE_TITLE = "Category";



$disp_url = 'category_disp.php';

$edit_url = 'category_edit.php';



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

							<div id="LBL_INFO"><?php echo $sess_info_str; ?></div>

								

								<div class="kt-portlet kt-portlet--mobile">

									<div class="kt-portlet__head kt-portlet__head--lg">

										<div class="kt-portlet__head-label">

											<span class="kt-portlet__head-icon">

												<i class="kt-font-brand flaticon2-line-chart"></i>

											</span>

											<h3 class="kt-portlet__head-title">

												Categories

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



										<!--begin: Datatable -->

										<table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">

											<thead>

												<tr>

													<th>#</th>

													<th>Name</th>

													<th>Solution</th>

													<th>Status</th>

												</tr>

											</thead>

											<tbody>

												<?php 

													$q = "select * from category order by iSID";

													$r = sql_query($q,"CAT_D.189");

													$sol_arr = GetXArrFromYID("select iSID, vName from solutions where cStatus='A'", 3);


													if(sql_num_rows($r))

													{
														$last = '';
														for ($i=1; $o = sql_fetch_object($r) ; $i++) { 

															$x_id = db_output($o->iCatID);

															$x_sid = db_output($o->iSID);

															$x_name = $o->vName;

															$x_img = db_output($o->vCoverPic);

															$x_stat = db_output($o->cStatus);

															$x_trademark = db_output($o->cIsTrademark);//MODIF20200428

															$x_stat_str = GetStatusImageString('CATEGORY', $x_stat, $x_id, true);

															$x_tm_str = ($x_trademark=='Y')?'&#8482;':''; //MODIF20200428


															//$image = '<img src="../images/no-image.png" alt="" />';

															$view = '- no-image -';

															if(IsExistFile($x_img,SOLUTION_IMG_UPLOAD))

																$view = '<a target="_blank" href="'.SOLUTION_IMG_PATH.$x_img.'">view</a>';



															//$image = '<img width="80" src="'.SOLUTION_IMG_PATH.$x_img.'" />';

															(isset($x_sid))? $sol_name_str = $sol_arr[$x_sid]: $sol_name_str ='- undefined -';

															(isset($x_name))? $x_name_str = '<a href="'.$edit_url.'?mode=E&id='.$x_id.'">'.$x_name.$x_tm_str.'</a>' : $x_name_str = '- undexfined -';

															if($x_sid != $last)
															{
																echo '<tr style="background-color: #ffe65d6b"><td></td><td colspan="6">'.$sol_name_str.'</td></tr>';
																$last = $x_sid;
															}
														?>

															<tr>

																<td><?php echo $i; ?></td>

																<td><?php echo $x_name_str; ?></td>

																<td><?php echo $sol_name_str; ?></td>

																<td><?php echo $x_stat_str; ?></td>

															</tr>		

														<?php

														}

													}



													?>

												

											</tbody>

										</table>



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

		<!--end::Page Scripts -->

	</body>



	<!-- end::Body -->

</html>

