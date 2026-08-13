<?php
include "includes/common_front.php";

/*$str = "110SSÃ¢â€žÂ¢ (single nozzle)";
echo preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $str);
exit;*/
$exec = 0;
$table_arr = array();
$field_arr = array(
				'application'=>array('ID'=>'iAID', 'FIELD'=>'vName'),
				'category'=>array('ID'=>'iCatID', 'FIELD'=>'vName'),
				'crop_manual'=>array('ID'=>'iCropID', 'FIELD'=>'vName'),
				'news'=>array('ID'=>'iPostID', 'FIELD'=>'vTitle'),
				'product'=>array('ID'=>'iProdID', 'FIELD'=>'vName'),
				'product_images'=>array('ID'=>'iPImgID', 'FIELD'=>'vTitle'),
				'solutions'=>array('ID'=>'iSID', 'FIELD'=>'vName')
			);

if(!empty($field_arr))
{
	foreach ($field_arr as $f_table => $f_arr) 
	{
		$id = $f_arr['ID'];
		$name = $f_arr['FIELD'];

		$r1 = sql_query("select $id, $name from $f_table");

		while(list($_ID, $_NAME)=sql_fetch_row($r1))
		{
			$url_name = GetUrlName($_NAME);
			sql_query("update $f_table set vUrlName='$url_name' where $id='$_ID' ");
			$exec ++;
		}
	}
}

echo $exec;
?>