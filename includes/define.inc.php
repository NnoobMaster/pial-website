<?php
##	DEFINES 		###################################################################################
define('TODAY',date("Y-m-d"));
define('NOW',date("Y-m-d H:i:s"));
define('TOMMORROW', date("Y-m-d", strtotime("+1 day")));
define('YESTERDAY', date("Y-m-d", strtotime("-1 day")));

define('TODAY2',date("d-m-Y"));
define('NOW2',date("d-m-Y H:i:00"));
define('TOMMORROW2', date("d-m-Y", strtotime("+1 day")));
define('YESTERDAY2', date("d-m-Y", strtotime("-1 day")));

define('NOW3', date("Ymd.Hi"));
// define('PAYROLL_PROCESS_START', '2014-03');
define('THIS_WEEK', date("W"));
define('THIS_MONTH', date("m"));
define('THIS_YEAR', date("Y"));

define('LAST_WEEK', date("W", strtotime("-1 week")));
define('LAST_MONTH', date("m", strtotime("-1 month")));
define('LAST_YEAR', date("Y", strtotime("-1 year")));

define('CURRENT_MONTH', date("m"));
define('CURRENT_YEAR', date("Y"));

define('MONTH_START', date("Y-m-01"));
define('MONTH_START2', date("01-m-Y"));

define('MONTH_YEAR', date("mY"));
define('TODAY1',date("Ymd"));

define('URL_REWRITTING','ON');
define('PROJ_DELIMITER', '[BEN_BREAK]');
$STARTOFMONTH="01-".THIS_MONTH."-".THIS_YEAR;

// define('SEND_MAILER', 0);
define('PROJ_SESSION_ID', 'udat_GU');
define('PROJ_CLIENT_SESSION_ID', 'udat_CGU');
define('PROJ_FRONT_SESSION_ID', 'udat_FGU');
define('PROJ_FRONT_ACCESS_SESSION_ID', 'udat_AGU');
define('SHOP_SESSION_ID', 'shop_BEN');
define('THUMBNAIL_ALLOWED', 1);	// 1 - Yes, 0 - No.
define('RANDOMIZE_FILENAME', 1); // 0 - Randomize Uploaded Image Name, 1 - Customize Uploaded Image Name
define('SQL_ERROR', 1);
define('NEWLINE', "\r\n");
define('TAB_SPACE', "\t");
define('FORCE_PRINT_DOWNLOAD', 1); // default is 0
define('IS_WAMP_SETUP', 1);
define('WEEK_START_DAY', 1); // 0: Sunday, 1: Monday...
define('QTR_START_MONTH', 1); // Jan
define('QTR_MONTH_OFFSET', 0); // Jan
define('ADD_SLASHES', 0);
define('NA', '- n/a -');
define('IS_INTERNET', false);

##	PATH DEFINES	###################################################################################
define('AJAX_INC_URL',SITE_ADDRESS.'includes/ajax.inc.php');

define('IMAGE_PATH',SITE_ADDRESS.'images/');
define('IMAGE_UPLOAD',DOCROOT.'images/');

define('IMAGE_PATH2',SITE_ADDRESS.'img/');
define('IMAGE_UPLOAD2',DOCROOT.'img/');

define('USER_PATH',SITE_ADDRESS.'uploads/users/');
define('USER_UPLOAD',DOCROOT.'uploads/users/');
$USER_SIZE_ARR = array('80x60xsml_', '160x120x');

define('CATEGORY_PATH',SITE_ADDRESS.'uploads/category/');
define('CATEGORY_UPLOAD',DOCROOT.'uploads/category/');

define('PRODUCT_PATH',SITE_ADDRESS.'uploads/product/');
define('PRODUCT_UPLOAD',DOCROOT.'uploads/product/');

define('FACILITY_PATH',SITE_ADDRESS.'uploads/facility/');
define('FACILITY_UPLOAD',DOCROOT.'uploads/facility/');

define('SERVICE_PATH',SITE_ADDRESS.'uploads/services/');
define('SERVICE_UPLOAD',DOCROOT.'uploads/services/');

define('NEWS_PATH',SITE_ADDRESS.'uploads/news/');
define('NEWS_UPLOAD',DOCROOT.'uploads/news/');


define('NEWS_PICS_PATH',SITE_ADDRESS.'uploads/news_pics/');
define('NEWS_PICS_UPLOAD',DOCROOT.'uploads/news_pics/');

define('PRODUCT_DESIGNS_PATH',SITE_ADDRESS.'uploads/product_designs/');
define('PRODUCT_DESIGNS_UPLOAD',DOCROOT.'uploads/product_designs/');

define('PRODUCT_DOCS_PATH',SITE_ADDRESS.'uploads/product_docs/');
define('PRODUCT_DOCS_UPLOAD',DOCROOT.'uploads/product_docs/');

define('SOLUTION_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/solution_imgs/');
define('SOLUTION_IMG_UPLOAD',DOCROOT.'ctrl/uploads/solution_imgs/');

define('BLOG_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/blog_imgs/');
define('BLOG_IMG_UPLOAD',DOCROOT.'ctrl/uploads/blog_imgs/');

define('CATEGORY_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/category_imgs/');
define('CATEGORY_IMG_UPLOAD',DOCROOT.'ctrl/uploads/category_imgs/');

define('PRODUCT_DOC_PATH',SITE_ADDRESS.'ctrl/uploads/product_docs/');
define('PRODUCT_DOC_UPLOAD',DOCROOT.'ctrl/uploads/product_docs/');

define('TECH_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/product_tech/');
define('TECH_IMG_UPLOAD',DOCROOT.'ctrl/uploads/product_tech/');

define('PRODUCT_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/product_pics/');
define('PRODUCT_IMG_UPLOAD',DOCROOT.'ctrl/uploads/product_pics/');

define('MANUAL_IMAGES_PATH',SITE_ADDRESS.'ctrl/uploads/manual_pics/');
define('MANUAL_IMAGES_UPLOAD',DOCROOT.'ctrl/uploads/manual_pics/');

define('CROP_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/crop_pics/');
define('CROP_IMG_UPLOAD',DOCROOT.'ctrl/uploads/crop_pics/');

define('APPLICATION_IMG_PATH',SITE_ADDRESS.'ctrl/uploads/application_pics/');
define('APPLICATION_IMG_UPLOAD',DOCROOT.'ctrl/uploads/application_pics/');

##	IMAGE DEFINES	###################################################################################
define("PRINT_RECORD_IMG", "<img src='" . IMAGE_PATH . "print.png' alt='Print' border='0' align='absmiddle'>");
define("EXPORT_CSV_RECORD_IMG", "<img src='" . IMAGE_PATH . "csv-export.png' alt='CSV Export' border='0' align='absmiddle'>");
define("IMPORT_CSV_RECORD_IMG", "<img src='" . IMAGE_PATH . "csv-import.png' alt='CSV Import' border='0' align='absmiddle'>");
define("BARCODE_RECORD_IMG", "<img src='" . IMAGE_PATH . "barcode.png' alt='Print Labels' border='0' align='absmiddle'>");
define("FEATURED_IMG", "<img src='" . IMAGE_PATH . "featured.gif' border='0' alt='featured' align='absmiddle'>");
define("UNFEATURED_IMG", "<img src='" . IMAGE_PATH . "unfeatured.gif' border='0' align='absmiddle'>");
define("EDIT_IMG_SMALL", '<i class="fa fa-edit"></i>');
define("EDIT_IMG", '<span class="glyphicon glyphicon-edit"> </span>');
define("DELETE_IMG_SMALL", '<i class="fa fa-remove"></i>');
define("DELETE_IMG", '<span class="glyphicon glyphicon-remove"> </span>');
define("PDF_IMG", "<img src='" . IMAGE_PATH2 . "adobe.png' border='0' align='absmiddle'>");


//define("EDIT_IMG", "<img src='" . IMAGE_PATH . "edit.gif' alt='Edit Record' border='0' align='absmiddle'>");
//define("DELETE_IMG", "<img src='" . IMAGE_PATH . "delete.gif' alt='Delete Record' border='0' align='absmiddle'>");
define("ACTIVE_IMG", "<img src='" . IMAGE_PATH . "active.png'  alt='Active' border='0' align='absmiddle'>");
define("INACTIVE_IMG", "<img src='" . IMAGE_PATH . "inactive.png' alt='Blocked' border='0' align='absmiddle'>");
define("STARRED_IMG", "<img src='" . IMAGE_PATH . "star.png'  alt='Starred' border='0' align='absmiddle'>");
define("UNSTARRED_IMG", "<img src='" . IMAGE_PATH . "not-star.png' alt='UnStarred' border='0' align='absmiddle'>");
define("YES_IMG", "<img src='" . IMAGE_PATH . "yes-ico.gif'  alt='Yes' border='0' align='absmiddle'>");
define("NO_IMG", "<img src='" . IMAGE_PATH . "no-ico.gif' alt='No' border='0' align='absmiddle'>");
define("ADD_IMG", "<img src='" . IMAGE_PATH . "add.gif' alt='Add' border='0' align='absmiddle'>");
define("RMV_IMG", "<img src='" . IMAGE_PATH . "remove.gif' alt='Remove' border='0' align='absmiddle'>");

define("MOD_BLOCK_IMG", "<img src='" . IMAGE_PATH . "mod_block.gif'  alt='Active' border='0' align='absmiddle'>");
define("MOD_VIEW_IMG", "<img src='" . IMAGE_PATH . "mod_view.gif' alt='Blocked' border='0' align='absmiddle'>");
define("MOD_EDIT_IMG", "<img src='" . IMAGE_PATH . "mod_edit.gif' alt='Blocked' border='0' align='absmiddle'>");

define('TSK_ICON', '<img src="images/icons/default/tasks.png" alt="task" border="0" align="absmiddle" />');
define('MTG_ICON', '<img src="images/icons/default/meeting.png" alt="meeting" border="0" align="absmiddle" />');
define('RFI_ICON', '<img src="images/icons/default/rfi.png" alt="rfi" border="0" align="absmiddle" />');
define('INS_ICON', '<img src="images/icons/default/inspection.png" alt="inspection" border="0" align="absmiddle" />');
define('PROJECT_ICON', '<img src="images/icons/default/project.png" alt="project" border="0" align="absmiddle" />');
define('USERS_ICON', '<img src="images/icons/default/users.png" alt="users" border="0" align="absmiddle" />');
define('INSPECTION_PICS_ICON', '<img src="images/icons/default/media.png" alt="users" border="0" align="absmiddle" />');

define('GEN_SERVICES_ICON', '<img src="images/icons/default/gen_services.png" alt="services" border="0" align="absmiddle" />');
define('GEN_LOCATION_ICON', '<img src="images/icons/default/gen_location.png" alt="locations" border="0" align="absmiddle" />');
define('DOCUMENTS_ICON', '<img src="images/icons/default/documents.png" alt="documents" border="0" align="absmiddle" />');

define('ADD_ICON', '<img src="images/icons/default/add_new.png" alt="New Record" border="0" align="absmiddle" />');
define('PRINT_ICON', '<img src="images/icons/default/print.png" alt="Print" border="0" align="absmiddle" />');
define('EXCEL_ICON', '<img src="images/icons/default/excel_file.png" alt="Excel Export" border="0" align="absmiddle" />');
define('FUNCTION_ICON', '<img src="images/icons/default/settings.png" border="0" align="absmiddle" />');
define('BARCODE_ICON', '<img src="images/icons/default/barcode.png" border="0" align="absmiddle" />');
define('RESET_ICON', '<img src="images/icons/default/reset.png" border="0" align="absmiddle" />');
define('ARCHIVE_ICON', '<img src="images/icons/default/error.png" title="Archive This" border="0" align="absmiddle" />');
define('UNARCHIVE_ICON', '<img src="images/icons/default/alert.png" title="Restore This" border="0" align="absmiddle" />');
define('UPLOAD_ICON', '<img src="images/icons/default/upload.png" title="Upload This" border="0" align="absmiddle" />');
define("PRELOAD_BAR", "<img src='" . IMAGE_PATH . "preloader_bar.png' alt='Loading Now...' border='0' align='absmiddle'>");
define('DOWNLOAD_ICON', '<img src="images/icons/default/download.png" title="Download This" border="0" align="absmiddle" />');

##	NO IMAGE DEFINES	###################################################################################
define('NO_PHOTO_SML', '<img src="images/avatar.png" alt="" class="radius2" />');
// define('NO_ALBUM', '<img src="'.IMAGE_PATH.'artist-img.jpg" border="0">');

##	DEFINED ARRAYs	###################################################################################
/*$IMG_TYPE = array('gif','png','pjpeg','jpeg','jpg','JPG');
$DOC_TYPE = array('txt','doc','docx','pdf','xls','xlsx');
$IMG_FILE_TYPE = array('image/gif','image/png','image/pjpeg','image/jpeg','image/jpg');
$DOC_FILE_TYPE = array('text/plain','application/msword','application/vnd.ms-word','application/pdf','application/vnd.ms-excel');*/

$DEPAT_ARR = array('AD'=>'Admin','AC'=>'Academics');

$IMAGE_TYPE_ARR = array('PROD'=>'Product Images','FOOT'=>'Footer Images');

$DISPLAY_ARR = array("Y"=>"Yes","N"=>"No");
$FEAT_ARR = array('Y'=>'Yes','N'=>'No');
$LINK_ARR = array('Y'=>'Yes','N'=>'No');
$ABUSE_ARR = array('Y'=>'Yes','N'=>'No');

$SHOW_IN_MENU_ARR = array('A'=>'Active','I'=>'Inactive');
$FORMAT_ARR = array('F'=>'Formatted','U'=>'UnFormatted');
$PAY_STATUS_ARR_EN = array('AW'=>'Awaiting Payment', 'PR'=>'Payment Received', 'UP'=>'Unpaid');
$PAY_STATUS_ARR_DE = array('AW'=>'Warte auf Bezahlung', 'PR'=>'Bezahlung erhalten', 'UP'=>'Unbezahlte');

$PAYMENT_TYPE_ARR = array('IV'=>'Vorkasse','PP'=>'PayPal', 'HP'=>'Heidelpay');
$PAYMENT_SHORTTYPE_ARR = array('IV'=>'VK','PP'=>'PP', 'HP'=>'HP');


$MODE_ARR = array('A'=>'Add','E'=>'Edit');
$VOUCHER_TYPE_ARR = array('VP'=>'Payment Voucher', 'VR'=>'Receipt Voucher', 'VJ'=>'Journal Voucher');
$TYPEPAYROLL_ARR = array('A'=>'Addition', 'D'=>'Deduction', '0'=>'Both');
$CALL_ARR = array('M'=>'Master', 'E'=>'Manual', 'C'=>'System');
$PERIOD_ARR = array('1'=>'Full Day', '0.5'=>'Half Day');
$LEAVETYPE_ARR = array('Y'=>'Paid', 'N'=>'Un Paid', 'H'=>'Holiday');

$ORDER_ARR = array('1'=>'1', '2'=>'2');
$WEEKDAY_ARR = array('0'=>'Sunday', '1'=>'Monday', '2'=>'Tuesday', '3'=>'Wednesday', '4'=>'Thursday', '5'=>'Friday', '6'=>'Saturday');
$MONTH_ARR = array("1"=>"January", "2"=>"February", "3"=>"March", "4"=>"April", "5"=>"May", "6"=>"June", "7"=>"July", "8"=>"August", "9"=>"September", "10"=>"October", "11"=>"November", "12"=>"December");
$SHORT_MONTH_ARR = array("1"=>"Jan", "2"=>"Feb", "3"=>"Mar", "4"=>"Apr", "5"=>"May", "6"=>"Jun", "7"=>"Jul", "8"=>"Aug", "9"=>"Sep", "10"=>"Oct", "11"=>"Nov", "12"=>"Dec");
$HOLITYPE_ARR = array('P'=>'Public', 'R'=>'Restricted');
$ACCTYPE_ARR = array('4'=>'Others','1'=>'Personal', '2'=>'Nominal', '3'=>'Real');
$REFTYPE_ARR = array('G'=>'General', 'C'=>'Customer', 'V'=>'Vendor');
$BALTYPE_ARR = array('D'=>'Debit', 'C'=>'Credit');
$SHORT_MONTH_ARR = array("1"=>"Jan", "2"=>"Feb", "3"=>"Mar", "4"=>"Apr", "5"=>"May", "6"=>"Jun", "7"=>"Jul", "8"=>"Aug", "9"=>"Sep", "10"=>"Oct", "11"=>"Nov", "12"=>"Dec");
// $PROCESS_ARR = array('SUSPN'=>'Suspense Account', 'FR_R'=>'Franchisee Account (Referral)', 'FR_S'=>'Franchisee Account (Services)', 'SALE'=>'Sale', 'SRVC'=>'Service Tax', 'TDS'=>'TDS', 'DCXTR'=>'Short/ Excess Account', 'DCDSC'=>'Sale Discount', 'C_ADJ'=>'Coin Adjustment', 'CHK'=>'Dashboard Alert', 'BANK0'=>'Bank Accounts', 'OTH'=>'Other Sales', 'CERT'=>'Certification');
$TRANS_STATUS_ARR = array('I'=>'Draft', 'A'=>'Finalised');
$NEWS_TYPE = array('P'=>'Press Release', 'N'=>'News');
$TRANS_ACCT_STATUS_ARR = array('Y'=>'Posted', 'N'=>'Pending');
// $TRANS_MODE_ARR = array('CHQ'=>'Cheque', 'NEFT'=>'NEFT', 'CASH'=>'Cash');
// $TDS_TARGET_ARR = array('B'=>'Basic', 'T'=>'Total');

$STATUS_ARR = array('A'=>'Active', 'I'=>'Inactive');
$STATUS_ARR2 = array('A'=>'Complete', 'I'=>'Pending');
$TARIFF_ARR = array('S'=>'Services','P'=>'Package');
$EMAIL_TYPE_ARR = array('CC'=>'CC', 'BCC'=>'BCC');
$PAYMENT_STATUS_ARR = array('N'=>'Not Paid','P'=>'Paid');
$BOOKING_STATUS_ARR = array('D'=>'Draft','A'=>'Active', 'I'=>'Inactive', 'P'=>'Pending');
$STAFF_RESULT_TYPE = array('E'=>'Engineering (13 columns)', 'G'=>'Others (8 columns)');
$LINKS_TYPE_ARR = array('RL'=>'Reference Links','QL'=>'Quick Links');
$TYPE_LINK_ARR = array('I'=>'Internal','E'=>'External');
$DEPARTMENT_TYPE = array('AD'=>'Admin','AC'=>'Academics','FI'=>'Finance');
$CIRC_ORDER_TYPE = array('O'=>'Order','C'=>'Circular');

$ACCOUNT_STATUS_ARR = array('I'=>'Draft', 'P'=>'Pending', 'A'=>'Finalised');

$LOGIN_TYPE_ARR = array('F'=>'Facebook', 'T'=>'Twitter', 'G'=>'Google+', 'E'=>'Website');

$STATUS_DESC_ARR = array('A'=>'activated', 'I'=>'deactived');
$STATUS_DESC_ARR2 = array('A'=>'completed', 'I'=>'marked as pending');

$PROP_DEVPT_ARR = array('Y'=>'Complete', 'O'=>'Ongoing', 'N'=>'Incomplete');

$USER_LEVEL_ARR = array('0'=>'System Admin', '1'=>'Administrator', '2'=>'Manager', '3'=>'Staff');
$CLIENT_TYPE_ARR = array('B'=>'Buyer', 'S'=>'Seller', '0'=>'Both');
$LIST_TYPE_ARR = array('P'=>'Property', 'L'=>'Enquiry');
$LIST_FLAG_ARR = array('S'=>'Static', 'D'=>'Dynamic');
// $CONTACT_REF_TYPE = array('CLI'=>'Client', 'CON'=>'Service Provider');
$DOC_TYPE_ARR = array('SUPP'=>'Supporting Docs', 'APPL'=>'Forms/ Applications', 'CERT'=>'Certificate To Client (from us)');
$YES_ARR = array('Y'=>'Yes', 'N'=>'No');
$SCHED_TYPE_ARR = array('Y'=>'Private', 'N'=>'Public');
$LEAD_COMM_ARR = array('1'=>'Meeting', '2'=>'Mail', '3'=>'Phone', '4'=>'Messages', '0'=>'Other');
$PROPERTY_STATUS_ARR = array('A'=>'Active', 'I'=>'Archived');

$CALENDAR_OPTIONS = array('OFLW'=>'Order Tasks', 'OPS'=>'Payment Projections', 'OFU'=>'Order Reminders', 'FLEAD'=>'Franchisee Leads', 'SCH'=>'Personal Schedule', 'HOLS'=>'Holidays', 'LEAVE'=>'Leave');
$LSTAT_IMG_ARR = array('1'=>'<img src="'.IMAGE_PATH.'new.png" title="new lead">', '2'=>'<img src="'.IMAGE_PATH.'follow_up.png" title="follow up">', '3'=>'<img src="'.IMAGE_PATH.'quotation.png" title="quotation">', '4'=>'<img src="'.IMAGE_PATH.'negotiation.png" title="negotiation">', '5'=>'<img src="'.IMAGE_PATH.'order.png" title="order confirmed">');
$LSTAT_IMG_SML_ARR = array("images/sml_newld.gif", "images/sml_new.png", "images/sml_follow_up.png", "images/sml_quote.png", "images/sml_negotiation.png", "images/sml_order.png");

$REACTION_ARR = array('Y'=>'Positive', 'N'=>'Negative', '0'=>'Neutral');
$TRANSACTION_ARR = array('TRN'=>'Transaction');
$BLACKLIST_ARR = array('Y'=>'Yes','N'=>'No');
$YESNO_ARR = array('Y'=>'Yes','N'=>'No');
$COUPON_TYPE_ARR = array('F'=>'Forever','L'=>'Limited');
$COUPON_TYPE_ARR2 = array('P'=>'Percentage','R'=>'Amount');
$COUPON_USAGE_ARR = array('S'=>'Single Use','M'=>'Multiple Use');
$PAYMENT_STATUS_ARR = array('P'=>'Paid','N'=>'Not Paid');
$MEDIA_TYPE = array('S'=>'Streaming Video Provider', 'V'=>'Vimeo');
$RESOLUTION_ARR = array('720 x 480'=>'720 x 480','1280 x 720'=>'1280 x 720','1366 x 768'=>'1366 x 768','1280 x 1080'=>'1280 x 1080');
$FEATURE_ARR = array('Y'=>'Yes','N'=>'No');
$POSITION_ARR=array('R'=>'Right Side (360*545)','M'=>'Middle (975*180)','B'=>'Bottom  (210*70)');

$SUBJECT_ARR = array('1'=>'Partner With Us','2'=>'Advertising','3'=>'Legal','4'=>'Technical Assistance','5'=>'Payments');
$DISTRIBUTOR_ARR = array('Y'=>'Yes','N'=>'No');
$CURR_ARR2 = array('EUR'=>'Euro','CHF'=>'CHF');
$CLIENT_LOGIN_ARR = array('1'=>'Hotel','2'=>'Restaurant','3'=>'Activities','4'=>'Sightseeing','5'=>'Spa','6'=>'Event');
$ACTIVITY_TYPE_ARR2 = array('A'=>'Activity','S'=>'Sight Seeing');
$REFUND_ARR = array('Y'=>'Yes','N'=>'No');
$YEARLY_ARR = array('Y'=>'Yes','O'=>'No');
##	DEFINED ERROR MSGS	###################################################################################

define('NO_RECORDS_IN_TABLE', 'No Data Records Found In Table');
define('READONLY_ACCESS', '<div class="err_lbl1" align="center">You Can No Longer Add/ Modify Records For This Module Locally. Inorder To Do So, You Need To Login To The Online Module.</div>');
define('INVALID_ACCESS', 'Invalid Access Detected. Script Terminated.');
define('MODULE_ACCESS_DENIED', 'Invalid Access: You Do Not Have The Necessary Permissions To View This Module');
define('MODULE_EDIT_DENIED', 'Invalid Access: You Do Not Have The Necessary Permissions To Edit This Process');
define('INVALID_PARAMETER', 'Invalid Parameter Detected. Script Terminated.');
#######################################################################################################

$monthArray=
array( "1-January",
		"2-February",
		"3-March",
		"4-April",
		"5-May",
		"6-June",
		"7-July",
		"8-August",
		"9-September",
		"10-October",
		"11-November",
		"12-December"
	);
/* $AcademicHeads=
array( 
	 "PROF"=>"PROF-Professor",
	 "READ"=>"READ-Reader",
	 "SLEC"=>"SLEC-Lecturer(S.S)",
	 "GLEC"=>"GLEC-Lecturer(S.G)",	
	 "LECT"=>"LECT-Lecturer",
	 "EXTF"=>"EXTF-External Faculty"
	);
 */$CityArray=array("Panjim-Panjim","Margao-Margao","Ponda-Ponda","Mapusa-Mapusa","Nuvem-Nuvem","Farmagudi-Farmagudi","Zuarinagar-Zuarinagar","Verem-Verem","Sanquelim-Sanquelim","Khandola-Khandola","Navelim-Navelim","Pernem-Pernem","Bicholim-Bicholim","Canacona-Canacona","Cuncolim-Cuncolim","Bambolim-Bambolim","Shiroda-Shiroda","Verna-Verna","Vasco-Vasco","Mumbai-Mumbai");
	
$yearArray=array("2002-2002","2003-2003","2004-2004","2005-2005","2006-2006","2007-2007","2008-2008","2009-2009","2010-2010","2011-2011","2012-2012","2013-2013","2014-2014","2006-2015");

// added 2012-05-21 by Sohel

$YEAR_ARR=array("2000"=>"2000","1999"=>"1999","1998"=>"1998","1997"=>"1997","1996"=>"1996","1995"=>"1995","1994"=>"1994","1993"=>"1993","1992"=>"1992","1991"=>"1991","1990"=>"1990","1989"=>"1989","1988"=>"1988","1987"=>"1987","1986"=>"1986","1985"=>"1985","1984"=>"1984","1983"=>"1983","1982"=>"1982","1981"=>"1981","1980"=>"1980","1979"=>"1979","1978"=>"1978","1977"=>"1977","1976"=>"1976","1975"=>"1975","1974"=>"1974","1973"=>"1973","1972"=>"1972","1971"=>"1971","1970"=>"1970","1969"=>"1969","1968"=>"1968","1967"=>"1967","1966"=>"1966","1965"=>"1965","1964"=>"1964","1963"=>"1963","1962"=>"1962","1961"=>"1961","1960"=>"1960","1959"=>"1959","1958"=>"1958","1957"=>"1957","1956"=>"1956","1955"=>"1955","1954"=>"1954","1953"=>"1953","1952"=>"1952");

$YEAR_PASSING_ARR=array("2016"=>"2016","2015"=>"2015","2014"=>"2014","2013"=>"2013","2012"=>"2012","2011"=>"2011","2010"=>"2010","2009"=>"2009","2008"=>"2008","2007"=>"2007","2006"=>"2006","2005"=>"2005","2004"=>"2004","2003"=>"2003","2002"=>"2002","2001"=>"2001","2000"=>"2000","1999"=>"1999","1998"=>"1998","1997"=>"1997","1996"=>"1996","1995"=>"1995","1994"=>"1994","1993"=>"1993","1992"=>"1992","1991"=>"1991","1990"=>"1990","1989"=>"1989","1988"=>"1988","1987"=>"1987","1986"=>"1986","1985"=>"1985","1984"=>"1984","1983"=>"1983","1982"=>"1982","1981"=>"1981","1980"=>"1980","1979"=>"1979","1978"=>"1978","1977"=>"1977","1976"=>"1976","1975"=>"1975","1974"=>"1974","1973"=>"1973","1972"=>"1972","1971"=>"1971","1970"=>"1970","1969"=>"1969","1968"=>"1968","1967"=>"1967","1966"=>"1966","1965"=>"1965","1964"=>"1964","1963"=>"1963","1962"=>"1962","1961"=>"1961","1960"=>"1960");

$DAY_ARR=array("1"=>"1","2"=>"2","3"=>"3","4"=>"4","5"=>"5","6"=>"6","7"=>"7","8"=>"8","9"=>"9","10"=>"10","11"=>"11","12"=>"12","13"=>"13","14"=>"14","15"=>"15","16"=>"16","17"=>"17","18"=>"18","19"=>"19","20"=>"20","21"=>"21","22"=>"22","23"=>"23","24"=>"24","25"=>"25","26"=>"26","27"=>"27","28"=>"28","29"=>"29","30"=>"30","31"=>"31");

$DAY_ARR2=array("01"=>"1","02"=>"2","03"=>"3","04"=>"4","05"=>"5","06"=>"6","07"=>"7","08"=>"8","09"=>"9","10"=>"10","11"=>"11","12"=>"12","13"=>"13","14"=>"14","15"=>"15","16"=>"16","17"=>"17","18"=>"18","19"=>"19","20"=>"20","21"=>"21","22"=>"22","23"=>"23","24"=>"24","25"=>"25","26"=>"26","27"=>"27","28"=>"28","29"=>"29","30"=>"30","31"=>"31");

define('RESULT_DATE','04-02-2016');
define('INTERNSHIP_DATE','04-02-2016');

$MONTH_ARR=
array( 
		"01"=>"January",
		"02"=>"February",
		"03"=>"March",
		"04"=>"April",
		"05"=>"May",
		"06"=>"June",
		"07"=>"July",
		"08"=>"August",
		"09"=>"September",
		"10"=>"October",
		"11"=>"November",
		"12"=>"December"
	);

$CLASS_ARR = array("Distinction"=>"Distinction", "First"=>"First", "Second"=>"Second", "Pass"=>"Pass");


$BANK_ARR = array("SBI"=>"State Bank Of India","HDFC"=>"HDFC");
//$BANK_ARR = array("HDFC"=>"HDFC");
$PAYMENT_ARR = array("C"=>"Cash","CC"=>"Credit Card / Debit Card / Net Banking");
// added 2009-11-17 by Joey
$HOD_TYPE_ARR = array("H"=>"HOD", "C"=>"Teacher in Charge", "A"=>"Acting HOD", "O"=>"Officiating HOD", "I"=>"In-Charge");
$HOD_TYPE_ARR2 = array("H"=>"Head of the Department", "C"=>"Teacher in Charge", "A"=>"Acting Head of the Department", "O"=>"Officiating Head of the Department", "I"=>"In-Charge");


define('IMBA_Start_date','2017-04-07');
define('IMBA_End_date','2017-04-15');
$ADDMISSION_STATUS = array("0"=>"Inactive","1"=>"Test","2"=>"Active");

define('DATETIME',date('Y-m-d H:i:s'));
define('MAGIC_QUOTES',get_magic_quotes_gpc());
//================== NICIATION =====================   

define('MAX_IMG_UPLOAD_SIZE',5000000);    // 5000000 bytes

/*$IMG_TYPE = array('.php','.aspx','.asp','.exe');
$IMG_FILE_TYPE = array('application/octet-stream','application/octet-stream','text/asp','application/octet-stream');
$DOC_TYPE = array('.txt','.doc','.docx','.pdf','.xls');
$DOC_FILE_TYPE = array('text/plain','application/msword','application/pdf','application/vnd.ms-excel');*/
$CATEGORY_ARR = array('C'=>'SC','T'=>'ST','O'=>'OBC','G'=>'General');
$CATEGORY_ARRAY = array('C'=>'SC','T'=>'ST','G'=>'General','D'=>'Diff. abled');
//===================================================

$CITEM_ID_ORDINANCE = 5;
$CITEM_ID_STATUTES = 58;
//$ANNUAL_REPORT_2010_11 = 'http://www.unigoa.ac.in/uploads/content/Annual Report 2010-11.pdf';
$ANNUAL_REPORT_2010_11 = 'http://www.unigoa.ac.in/uploads/content/GUOrdinance.pdf';
$STATUTES_2010_11 = 'http://www.unigoa.ac.in/uploads/content/Statutes.pdf';

$GRADUATE_ARR = array('BA'=>'BA','BCOM'=>'BCOM','BSC'=>'BSC','Engineering'=>'Engineering','Medicine'=>'Medicine','Others'=>'Others');
$HSSC_STREAM_ARR = array('Arts'=>'Arts','Commerce'=>'Commerce','Science'=>'Science','Vocational'=>'Vocational','Others'=>'Others');
$GENDER_ARR = array('M'=>'Male','F'=>'Female');
$MCA_CATEGORY_ARR = array('G'=>'General','C'=>'SC','T'=>'ST','O'=>'OBC','PH'=>'Physically Handicap','FF'=>'Freedom Fighter');
$MTECH_GENDER_ARR = array('M'=>'Male','F'=>'Female','O'=>'Others');
$QUALIFYING_ARR = array('NET'=>'NET','SET'=>'SET','JRF'=>'JRF','Inspire'=>'Inspire','DBT'=>'DBT','Gate'=>'Gate','ICR'=>'ICR');
$DEPARTMENT_MENU_ARR = array('1'=>'Departments  A - F', '2'=>'Departments  G - N', '3'=>'Departments  O - Z');
$DEPARTMENT_MENU_ARR2 = array('1'=>'A-F', '2'=>'G-N', '3'=>'O-Z');
$DEPARTMENT_MENU_ARR1 = array('A-F'=>'Departments  A - F', 'G-N'=>'Departments  G - N', 'O-Z'=>'Departments  O - Z');

//CAREER MODULE
$MARITAL_STATUS_ARR = array('S'=>'Single','M'=>'Married','D'=>'Divorcee/Separated','W'=>'Widow/Widower');
$CAREER_APPLYING_FROM_ARR = array('G'=>'Goa','I'=>'Rest of India','A'=>'Abroad');
$CAREER_CASTE_CATEGORY_ARR = array('G'=>'General','SC'=>'Schedule Caste','ST'=>'Schedule Tribe','OBC'=>'Other Backward Class','PwD'=>'Physically Disabled','CFF'=>'Child of Freedom Fighter');
$CAREER_CASTE_CATEGORY_ARR2 = array('UR'=>'Unreserved','SC'=>'Schedule Caste','ST'=>'Schedule Tribe','OBC'=>'Other Backward Class','PwD'=>'Physically Disabled','CFF'=>'Child of Freedom Fighter');
$IMG_TYPE = array('gif','png','pjpeg','jpeg','jpg','bmp','GIF','PNG','PJPEG','JPEG','JPG','BMP');
$DOC_TYPE = array('csv','txt','doc','docx','pdf','xls','xlsx','ppt','pptx','jpg','jpeg','pjpeg','CSV','TXT','DOC','DOCX','PDF','XLS','XLSX','PPT','PPTX','JPG','JPEG','PJPEG');
$IMG_FILE_TYPE = array('image/gif','image/png','image/pjpeg','image/jpeg','image/jpg','image/bmp');
$DOC_FILE_TYPE = array('text/csv','text/plain','text/*','application/msword', 'application/vnd.ms-word', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/pdf', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint','application/vnd.openxmlformats-officedocument.presentationml.presentation', 'image/pjpeg', 'image/jpeg', 'image/jpg', 'application/download','application/octet-stream');
$VAC_PHD_STATUS_ARR = array('A'=>'Awarded','S'=>'Submitted','O'=>'On-going');
$VAC_EDU_QUA_ARR = array('SSC/SSLC'=>'SSC/SSLC','Higher Secondary'=>'Higher Secondary',"Bachelor's Degree"=>"Bachelor's Degree", "Master's Degree"=>"Master's Degree");
$VAC_EDU_QUA_ARR2 = array('M.Phill Degree'=>'M.Phil Degree', 'Ph.D.'=>'Ph.D.');
$VAC_POST_ARR = array('1'=>'Professor','2'=>'Associate Professor','3'=>'Assistant Professor');
$API_DEFAULT_ARR = array('Teaching, Learning & Evaluation related activities','Professional Development,  Co-curricular and  Extension, related activities','Research and Academic Contributions');
$API_DEFAULT_ARR2 = array('1'=>'I','2'=>'II','3'=>'III');
$VAC_GENDER_ARR = array('M'=>'Male','F'=>'Female','T'=>'Third Gender');
$VAC_QUAL_STATUS_ARR = array('A'=>'Awarded','S'=>'Submitted','O'=>'On-going');
$VAC_EXP_NATURE_ARR = array('P'=>'Permanent','T'=>'Tenure','C'=>'Contractual');
$VAC_EDU_QUA_ARR3 = array('SSC/SSLC','Higher Secondary',"Bachelor's Degree","Master's Degree",'M.Phil Degree','Ph.D.');

define('PROJ_CAREER_SESSION_ID','udat_GUC');

define('VAC_BIRTH_PATH',SITE_ADDRESS.'uploads/vac_career/birth/');
define('VAC_BIRTH_UPLOAD',DOCROOT.'uploads/vac_career/birth/');

define('VAC_PIC_PATH',SITE_ADDRESS.'uploads/vac_career/pic/');
define('VAC_PIC_UPLOAD',DOCROOT.'uploads/vac_career/pic/');

define('VAC_CASTE_PATH',SITE_ADDRESS.'uploads/vac_career/caste/');
define('VAC_CASTE_UPLOAD',DOCROOT.'uploads/vac_career/caste/');

define('VAC_EXP_PATH',SITE_ADDRESS.'uploads/vac_career/exp/');
define('VAC_EXP_UPLOAD',DOCROOT.'uploads/vac_career/exp/');

define('VAC_CERT_PATH',SITE_ADDRESS.'uploads/vac_career/cert/');
define('VAC_CERT_UPLOAD',DOCROOT.'uploads/vac_career/cert/');

define('VAC_QUAL_PATH',SITE_ADDRESS.'uploads/vac_career/qual/');
define('VAC_QUAL_UPLOAD',DOCROOT.'uploads/vac_career/qual/');

define('VAC_DECLARATION_PATH',SITE_ADDRESS.'uploads/vac_career/declaration/');
define('VAC_DECLARATION_UPLOAD',DOCROOT.'uploads/vac_career/declaration/');

define('VAC_API_PATH',SITE_ADDRESS.'uploads/vac_career/api/');
define('VAC_API_UPLOAD',DOCROOT.'uploads/vac_career/api/');

define('VAC_CHALLAN_PATH',SITE_ADDRESS.'uploads/vac_career/challan/');
define('VAC_CHALLAN_UPLOAD',DOCROOT.'uploads/vac_career/challan/');

define('VAC_PAY_PATH',SITE_ADDRESS.'uploads/vac_career/pay/');
define('VAC_PAY_UPLOAD',DOCROOT.'uploads/vac_career/pay/');

define('VAC_PUB_PATH',SITE_ADDRESS.'uploads/vac_career/pub/');
define('VAC_PUB_UPLOAD',DOCROOT.'uploads/vac_career/pub/');

define('VAC_TESTIMONIAL_PATH',SITE_ADDRESS.'uploads/vac_career/testimonial/');
define('VAC_TESTIMONIAL_UPLOAD',DOCROOT.'uploads/vac_career/testimonial/');

$PAPER_TYPE_ARR = array('C'=>'Compulsary','O'=>'Optional');

$MENU_MODULE = array('CMS'=>'CMS','ACAD'=>'Academics','AFF'=>'Affiliates','FAC'=>'Facilities','LEAD'=>'Leadership','NEWS'=>'News','DEP'=>'Academic Departments','FACU'=>'Faculty','NIL'=>'None');
$MENU_LEVEL = array('1'=>'Level 1', '2'=>'Level 2', '3'=>'Level 3', '4'=>'Level 4');
$MENU_COLUMN = array('1'=>'1', '2'=>'2', '3'=>'3', '4'=>'4', '5'=>'5', '6'=>'6', '7'=>'7', '8'=>'8', '9'=>'9', '10'=>'10');
$MENU_CMS_ARR = array('CAT'=>'Category', 'ART'=>'Article');
$MENU_STATIC_URL = array('CAT'=>'goa-university-contentarticle.php?id=','ART'=>'goa-university-contentarticle-disp.php?id=','ACAD'=>'goa-university-programs.php?ctid=','AFF'=>'goa-university-affiliates.php?aftid=','FAC'=>'goa-university-facilities.php?id=','LEAD'=>'goa-university-leadership-details.php?id=','NEWS'=>'goa-university-news-listing.php?c_id=','DEP'=>'goa-university-dept-display.php?adepid=','FACU'=>'goa-university-faculty.php?staff_id=','NEWS2'=>'goa-university-news-details.php?n_id=','VAC'=>'goa-university-vacancies-details.php?v_id=');
$ACTUAL_LINK = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

$CAREER_POSITIONS = array("Team Leader - Guwahati, Assam", "Project Engineer - HO,Kolkata, WB", "Business Development Manager (B2B Sales) - HO, Kolkata, WB", "Sr.Area Manager - Sales - Hyderabad,Telengana", "State Head - Marketing & Sales - Bangalore, Karnataka", " State Head - Marketing & Sales -  Nagpur,Maharashtra", "State Head - North - Delhi", "Sr. Manager - F&A - HO, Kolkata", "Manager - Commercial -  Butibori, Factory", "Sr. Manager - Sales for Uttar Pradesh - Lucknow, UP 
", "Sales Engineer - South Plantation - Thiruvanthapuram, Kerala", "Manager- Technical Services - Coimbatore, Tamil Nadu");


$JOB_POSITIONS = array();
$JOB_POSITIONS[] = array('NAME'=>'TEAM LEADER',
'LOCATION'=>'Guwahati, Assam',
'DESC'=>'Responsible for achieving AOP target, keeping growth and profitability in mind, and conducting various demand generation activities like farmers’ meet/webinar/seminar/government official meet.',
'PREREQUISITES'=>'Agri Graduate with 5-7 years of experience in Agri input business. Must know Assamese. Must be willing to travel.');

$JOB_POSITIONS[] = array('NAME'=>'PROJECT ENGINEER',
'LOCATION'=>'HO, Kolkata, WB',
'DESC'=>'Responsible for bringing project business.',
'PREREQUISITES'=>'Dip/BE with 5 years of experience in project sales.');

$JOB_POSITIONS[] = array('NAME'=>'BUSINESS DEVELOPMENT MANAGER (B2B SALES)',
'LOCATION'=>'HO, Kolkata, WB',
'DESC'=>'Responsible for bringing in business through various institutions, working closely and directly with farmers, and leveraging integrating MI technology that benefits customers/farmers.',
'PREREQUISITES'=>'Agri Graduate with 7-10 years of industry experience in sales or business development in the Agri domain.');

$JOB_POSITIONS[] = array('NAME'=>'SR.AREA MANAGER - SALES',
'LOCATION'=>'Hyderabad, Telangana',
'DESC'=>'Responsible for achieving AOP target, keeping growth and profitability in mind, and conducting various demand generation activities like farmers’ meet/webinar/seminar/government official meet.',
'PREREQUISITES'=>'Agri Graduate from reputed college with 10-12 years of experience in Agri input business. Must know the local language.');

$JOB_POSITIONS[] = array('NAME'=>'STATE HEAD - MARKETING & SALES',
'LOCATION'=>'Bangalore, Karnataka',
'DESC'=>'Responsible for achieving AOP target for South India, keeping growth and profitability in mind, and conducting various demand generation activities like farmers’ meet/webinar/seminar/government official meet.',
'PREREQUISITES'=>'Agri Graduate from reputed college with 12-15 years of experience in Agri input business. Must know the local language.');

$JOB_POSITIONS[] = array('NAME'=>'STATE HEAD - MARKETING & SALES',
'LOCATION'=>'Nagpur, Maharashtra',
'DESC'=>'Responsible for achieving AOP target for Gujarat, Maharashtra and MP, keeping growth and profitability in mind, and conducting various demand generation activities like farmers’ meet/webinar/seminar/government official meet.',
'PREREQUISITES'=>'Agri Graduate from reputed college with 12-15 years Of experience in Agri input business. Must know the local language(s).');

$JOB_POSITIONS[] = array('NAME'=>'STATE HEAD - NORTH',
'LOCATION'=>'Delhi',
'DESC'=>'Responsible for achieving AOP target, keeping growth and profitability in mind, and conducting various demand generation activities like farmers’ meet/webinar/seminar/government official meet.',
'PREREQUISITES'=>'Agri Graduate from reputed college with 12-15 years of experience in Agri input business. Must know the local language.');

$JOB_POSITIONS[] = array('NAME'=>'SR. MANAGER - F&A',
'LOCATION'=>'HO, Kolkata',
'DESC'=>'Responsible for creditor & advance analysis, tax component on material movement (GST) and for payment/receipt, preparation of Branch Annual Budget Expenses, and variance analysis.',
'PREREQUISITES'=>'CA with 10 years of experience. Must know Tally ERP/SAP.');

$JOB_POSITIONS[] = array('NAME'=>'MANAGER - COMMERCIAL',
'LOCATION'=>'Butibori, Factory',
'DESC'=>'Responsible for managing factory accounts, developing and implementing commercial strategies, controlling stock/inventory, etc.',
'PREREQUISITES'=>'B.Com, MBA preferred with 10-12 years of experience in plant accounting.');

$JOB_POSITIONS[] = array('NAME'=>'SR. MANAGER - SALES FOR UTTAR PRADESH',
'LOCATION'=>'Lucknow, UP',
'DESC'=>'Responsible for achieving AOP target, keeping growth and profitability in mind, and conducting various demand generation activities like farmers’ meet/webinar/seminar/government official meet.',
'PREREQUISITES'=>'Agri Graduate from reputed college with 10-12 years of experience in Agri input business. Must have exposure in the local market.');

$JOB_POSITIONS[] = array('NAME'=>'SALES ENGINEER - SOUTH PLANTATION',
'LOCATION'=>'Thiruvananthapuram, Kerala',
'DESC'=>'Visit tea, coffee gardens and explore business opportunities. Promote our products and services.',
'PREREQUISITES'=>'Agri Graduate from reputed college with 5-7 years of experience in Agri input business. Must have exposure in the local market. Must know the local language.');

$JOB_POSITIONS[] = array('NAME'=>'MANAGER - TECHNICAL SERVICES',
'LOCATION'=>'Coimbatore, Tamil Nadu',
'DESC'=>'Impart technical training to farmers and sales employees. Create content for training and create technical competencies by providing crop and water management modules.',
'PREREQUISITES'=>'B.Sc/B.Tech in Agri with an inclination towards training. Excellent communication skill with a multilinguistic approach is preferred. Must possess good presentation skills.');
?>