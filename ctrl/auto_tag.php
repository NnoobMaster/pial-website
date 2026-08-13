<?php 
include "../includes/common.php";

$txttag = $_POST['txttag']; 
//$tag = 1; 

$q = "select iTagID, vName from blog_tag where vName like '%".$txttag."%'";
$r = sql_query($q,"AUTO_TAG.07");
$record_count = sql_num_rows($r);
 
$data_arr = array();

if($record_count)
{
	while ($row = sql_fetch_assoc($r)) 
	{
		$data['id'] = $row['iTagID'];
		$data['name'] = $row['vName'];
		array_push($data_arr,$data);
	}
}

$data_send = json_encode($data_arr); 
//return $data_send;
?>