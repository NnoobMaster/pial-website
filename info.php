<?php

$marqday=date("Y-m-d H:i:s");

echo  "<b>SERVER TIME: </b> $marqday <br>";

date_default_timezone_set('Asia/Calcutta'); // America/Detroit
echo "<b>India Time</b>: " . date("Y-m-d H:i:s"); // time in India

//$marqday=date("Y-m-d H:i:s", mktime(date('H')+10,date('i')+30,date('s'),date('m'),date('d'),date('Y')));
//echo  "<b>IST :</b> $marqday <br>";
echo "<br><br>";
echo "<b>DOCUMENT_ROOT :</b> ". $_SERVER["DOCUMENT_ROOT"] ." <br>";
$poidsMax = ini_get('upload_max_filesize'); 
echo "<b>Upload Max Filesize :</b> " . $poidsMax ." <br>";
echo "<b>Magic Quotes Enabled :</b>".get_magic_quotes_gpc()."<br>" ;
echo "<b>GD Library: </b>".(function_exists("gd_info")? 'YES': 'NO')."<br>";
echo "<b>PHP Version: </b>".PHP_VERSION."<br>";
echo "<b>MySQL Version: </b>".(function_exists("mysql_get_client_info")? mysql_get_client_info(): 'NA')."<br>";
echo "<b>MySQLi Version: </b>".(function_exists("mysqli_get_client_info")? mysqli_get_client_info(): 'NA')."<br><br>";

phpinfo();
?>
