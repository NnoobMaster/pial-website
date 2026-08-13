<!-- begin:: Header Mobile -->
		<div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
			<div class="kt-header-mobile__logo">
				<a href="index.html">
					<img alt="Logo" src="assets/media/logos/logo-light.png" />
				</a>
			</div>
			<div class="kt-header-mobile__toolbar">
				<button class="kt-header-mobile__toggler kt-header-mobile__toggler--left" id="kt_aside_mobile_toggler"><span></span></button>
				<!-- <button class="kt-header-mobile__toggler" id="kt_header_mobile_toggler"><span></span></button> -->
				<button class="kt-header-mobile__topbar-toggler" id="kt_header_mobile_topbar_toggler"><i class="flaticon-more"></i></button>
			</div>
		</div>

		<!-- end:: Header Mobile -->
		
 <div class="kt-header__topbar-item kt-header__topbar-item--user">
	<div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,0px">
		<div class="kt-header__topbar-user">
			<span class="kt-header__topbar-welcome kt-hidden-mobile">Welcome,</span>
			<span class="kt-header__topbar-username kt-hidden-mobile"><?php echo $sess_user_name; ?></span>
			<img class="kt-hidden" alt="Pic" src="assets/media/users/300_25.jpg" />

			<!--use below badge element instead the user avatar to display username's first letter(remove kt-hidden class to display it) -->
			<span class="kt-badge kt-badge--username kt-badge--unified-success kt-badge--lg kt-badge--rounded kt-badge--bold">A</span>
		</div>
	
		<div class="kt-portlet__head-toolbar">
			<div class="dropdown-menu dropdown-menu-fit dropdown-menu-right">
				<ul class="kt-nav">
					<li class="kt-nav__item">
						<a href="logout.php" class="kt-nav__link">
							<i class="kt-nav__link-icon flaticon2-line-chart"></i>
							<span class="kt-nav__link-text">Logout</span>
						</a>
					</li>
					<!-- <li class="kt-nav__item">
						<a href="#" class="kt-nav__link">
							<i class="kt-nav__link-icon flaticon2-send"></i>
							<span class="kt-nav__link-text">Messages</span>
						</a>
					</li>
					<li class="kt-nav__item">
						<a href="#" class="kt-nav__link">
							<i class="kt-nav__link-icon flaticon2-pie-chart-1"></i>
							<span class="kt-nav__link-text">Charts</span>
						</a>
					</li>
					<li class="kt-nav__item">
						<a href="#" class="kt-nav__link">
							<i class="kt-nav__link-icon flaticon2-avatar"></i>
							<span class="kt-nav__link-text">Members</span>
						</a>
					</li>
					<li class="kt-nav__item">
						<a href="#" class="kt-nav__link">
							<i class="kt-nav__link-icon flaticon2-settings"></i>
							<span class="kt-nav__link-text">Settings</span>
						</a>
					</li> -->
				</ul>
			</div>
		</div>
	</div>
	
</div>