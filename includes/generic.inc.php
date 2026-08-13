<?php
function GetConnected()
{
	$CON = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD)or die("<strong>ERROR CODE : </strong> COM - 66");
	mysqli_select_db($CON, DB_NAME) or die("<strong>ERROR CODE : </strong> NEW_COM - 67"); 
	
	return $CON;	
}

function NextID($f,$tbl, $base_num='0', $cond='')
{
	$cond_str = (trim($cond)!='')? ' where '.$cond: '';

	$query = "select max($f) from $tbl $cond_str";
	$result = sql_query($query, 'COM13'); 
	list($rid)=sql_fetch_row($result);

	if(!is_numeric ( $rid))
		$rid=0;

	$rid++;

	if(!empty($base_num))
	{
		$_id = GetXFromYID("select $base_num from sys_config");
		if($rid < $_id)
			$rid = $_id;
	}

	return $rid;			
}
function GetXFromYID($q)
{
	$str = false;
	$result = sql_query($q, 'COM25'); 
	
	if(sql_num_rows($result))
		list($str) = sql_fetch_row($result);

	return $str;
}

function GetXArrFromYID($q, $mode="1")
{
	$arr = array();
	$r = sql_query($q, 'COM39');
	
	if(sql_num_rows($r))
	{
		if($mode == "2")
			for($i=0; list($x) = sql_fetch_row($r); $i++)
				$arr[$i] = $x;
		else if($mode == "3")
			for($i=0; list($x, $y) = sql_fetch_row($r); $i++)
				$arr[$x] = $y;
		else if($mode == "4")
			while($a = sql_fetch_assoc($r))
				$arr[$a['I']] = $a;
		else
			while(list($x) = sql_fetch_row($r))
				$arr[$x] = $x;
	}

	return $arr;
}

function GetMaxRank($tbl, $cond="", $fld='iRank')
{
	$cond = (strtoupper(trim($cond)) != "")? " where " . $cond: "";	

	$q = "select max($fld) from $tbl $cond";	
	$r = sql_query($q, 'GEN.94');
	list($max)=sql_fetch_row($r);

	if($max < 1)
		$max = 0;

	return ++$max;
}

function GetFeaturedImageStringHome($mode, $status, $id, $ref_id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
	
		if($status=="Y") $str = '<a style="cursor:pointer;" onClick="ChangeFeaturedHome(this, \''.$mode.'\',\'N\',\''.$id.'\', \''.$ref_id.'\'); return false;">' . FEATURED_IMG . '</a>';
		else $str = '<a style="cursor:pointer;" onClick="ChangeFeaturedHome(this, \''.$mode.'\',\'Y\',\''.$id.'\', \''.$ref_id.'\'); return false;">' . UNFEATURED_IMG . '</a>';

	}
	else
	{
		if($status=="Y") $str = FEATURED_IMG;
		else $str = UNFEATURED_IMG;
	}

	return $str;
}
function FillTreeData($selected, $ctr, $tp, $comp, $flds, $tbl, $cond, $fn="", $class="form-control")
{	
	$display = ($tp=="COMBO" || $tp=="COMBO2")? "": "size=10";
	$cond = (strtoupper(trim($cond)) != 'N' && trim($cond)!='')? " where " . $cond: "";	
	$class_str = (trim($class)=="")? "": $class;

	$stat_fld = ($tp == "COMBO")? ", 'A' ": ", cStatus";
	
	$q = "select " . $flds . ", iLevel " . $stat_fld . " from " . $tbl . $cond . " order by iRank, vName";
	$result = sql_query($q, 'GEN.112');
	$str = '<select name="'.$ctr.'" id="'.$ctr.'" class="'.$class_str.'" '.$display.' '.$fn.'>'."\n"; //

	if($comp<>'y'&&$comp<>'Y') 
	{
		$str .= '<option value="0" selected> - select - </option>'."\n";
	}

	while(list($id, $nm, $level,$stat)=sql_fetch_row($result))
	{
		$stat_style = ($stat=="A" && $tp=="COMBO2")? "": ' style="background-color: #FFC5C5;"';
		$selected_str = (trim($selected) == trim($id))? "selected": "";
		$space = GenerateSpace($level);
		$str .=  '<option value="'.$id.'" '.$selected_str.'>'.$space.$nm.'</option>'."\n";
	}

	$str .= '</select>'."\n";
	return $str;
}

// function FillTreeCombo($selected, $ctr, $tp, $comp, $cond, $fn="", $class="form-control")
function FillTreeCombo($selected, $ctr, $type, $comp, $values, $fn="", $class="form-control", $combo_type="KEY_VALUE") //fill the values from an array
{
	$display = ($type<>"COMBO" && $type<>"COMBO2")? "size=10": "";

	$str = "<select name='$ctr' id='$ctr' class='$class' $display $fn>"; //  

	if(($comp<>"y" )&&( $comp<>"Y") )
	{
		if($comp=='0')
			$str .= "<option value='0' selected> - select - </option>\n";
		elseif($comp=='1')
			$str .= "<option value='0' selected> - main category - </option>\n";
		elseif($comp=='2')
			$str .= "<option value='0' selected>MM</option>\n";
		elseif($comp=='-1')
			$str .= "<option value='-1' selected> - select - </option>\n";
		else
			$str .= "<option value='0' selected> - select - </option>\n";
	}
	
	if($combo_type == "KEY_VALUE")
	{
		foreach($values as $key=>$V)
		{
			$stat_style = ($V['status']=='A')? "": ' style="background-color: #FFC5C5;"';
			$select_str = ($selected==$key)? "selected": "";
			$space = GenerateSpace($V['level']);
			$str .=  '<option value="'.$key.'" '.$select_str.$stat_style.'>'.$space.$V['text'].'</option>'."\n";
		}
	}

	$str .= "</select>";
	return $str;
}

function FillData($selected, $ctr, $tp, $comp, $flds, $tbl, $cond, $ord, $fn="", $class="form-control")
{	
	$display = ($tp=="COMBO" || $tp=="COMBO2")? "": "size=10";
	$cond = (strtoupper(trim($cond)) != 'N' && trim($cond)!='')? " where " . $cond: "";	
	$class_str = (trim($class)=="")? "": $class;

	$stat_fld = ($tp == "COMBO")? ", 'A' ": ", cStatus";
	
	$q = "select " . $flds . $stat_fld . " from " . $tbl . $cond . " order by " . $ord;
	$result = sql_query($q, 'GEN.141'); 
	$str = '<select name="'.$ctr.'" id="'.$ctr.'" class="'.$class_str.'" '.$display.' '.$fn.'>'."\n"; //

	if($comp<>'y'&&$comp<>'Y')
	{
		if($comp=='0')
			$str .= '<option value="0" selected> - select - </option>'."\n";
		else if($comp=='-1')
			$str .= '<option value="-1" selected> - select - </option>'."\n";
		else if($comp=='0%')
			$str .= '<option value="0" selected>0%</option>'."\n";
		else if($comp=='C')
			$str .= '<option value="" selected> - Select Country - </option>'."\n";
		else if($comp=='D')
			$str .= '<option value="" selected> - Select Author - </option>'."\n";
		else if($comp=='5')
			$str .= '<option value="0" selected> alle anzeigen </option>'."\n";
		else if($comp=='6')
			$str .= '<option value="0" selected> view all </option>'."\n";
		else
			$str .= '<option value="0" selected> - select - </option>'."\n";
	}

	while(list($id,$nm,$stat)=sql_fetch_row($result))
	{
		$stat_style = ($stat=="A" && $tp=="COMBO2")? "": ' style="background-color: #FFC5C5;"';
		$selected_str = (trim($selected) == trim($id))? "selected": "";
		$str .=  '<option value="'.$id.'" '.$selected_str.'>'.$nm.'</option>'."\n";
	}

	$str .= '</select>'."\n";
	return $str;
}

function FillCombo($selected, $ctr, $type, $extra="", $comp, $values, $fn="", $class="form-control", $combo_type="KEY_VALUE") //fill the values from an array
{
	$display = ($type<>"COMBO" && $type<>"COMBO2")? "size=10": "";

	$str = "<select name='$ctr' id='$ctr' class='$class' $extra $display $fn>"; //  

	if(($comp<>"y" )&&( $comp<>"Y") )
	{
		if($comp=='0')
			$str .= "<option value='0' selected> - select - </option>\n";
		elseif($comp=='1')
			$str .= "<option value='0' selected> - main category - </option>\n";
		elseif($comp=='2')
			$str .= "<option value='0' selected>MM</option>\n";
		elseif($comp=='-1')
			$str .= "<option value='-1' selected> - select - </option>\n";
		elseif($comp=='-2')
			$str .= "<option value='0' selected> - Choose Subject - </option>\n";
		elseif($comp=='3')
			$str .= "<option value='0' selected> Login Type </option>\n";
		elseif($comp=='-4')
			$str .= "<option value='0' selected> - Select Job Position -</option>\n";
		else
			$str .= "<option value='0' selected> - select - </option>\n";
	}
		
	if($combo_type == "KEY_VALUE")
	{
		if($type=='COMBO2')
		{
			foreach($values as $key=>$V)
			{
				$stat_style = ($V['status']=='A')? "": ' style="background-color: #FFC5C5;"';
				$select_str = ($selected==$key)? "selected": "";
				$str .=  '<option value="'.$key.'" '.$select_str.$stat_style.'>'.$V['text'].'</option>'."\n";
			}
		}
		else
		{
			foreach($values as $key_val=>$var)
			{
				$select_str = ($selected==$key_val)? "selected": "";
				$str .= '<option value="'.$key_val.'" '.$select_str.'>'.$var.'</option>';
			}
		}
	}
	elseif($combo_type == "KEY_IS_VALUE")
	{
		foreach($values as $var)
		{
			$select_str = ($selected==$var)? "selected": "";
			$str .= "<option value='$var' $select_str> $var</option>";
		}
	}
	elseif($combo_type == "SPLIT_FOR_KEY_VALUE")
	{
		foreach($values as $var)
		{
			$v = explode("~", $var);
			$key = $v[0];
			$txt = $v[1];
			
			$select_str = ($selected==$key)? "selected": "";
			$str .= "<option value='$key' $select_str> $txt</option>";
		}
	}
	elseif($combo_type == "OPT_VALUE")
	{
		foreach($values as $C) 
		{			
			$var = $C['NAME'];
			$key_val = $C['ID'];
			$select_str = ($selected==$key_val)? "selected='selected'": "";
			
			if($C['LEVEL']==0)
				$str .= "<option value='$key_val' $select_str> $var</option>";//"<option style='font-style:italic; font-size:14px; margin-left:-3px;font-weight:bold' value='$key_val' $select_str> $var</option>";
			elseif($C['LEVEL']==1)
				$str .= "<option value='$key_val' $select_str>$var</option>";	
			else
				$str .= "<option value='$key_val' $select_str>".$C['SPACE']."$var</option>";
		}
	}

	$str .= "</select>";
	return $str;
}

function FillMultipleData($selected_arr, $ctr, $tp, $comp, $flds, $tbl, $cond, $ord ,$fn="")
{	
	$display = (!empty($tp))? "size=" . $tp: "";
	$cond = (strtoupper(trim($cond)) != 'N')? " where " . $cond: "";	

	$q = "select " . $flds . " from " . $tbl . $cond . " order by " . $ord;
	$result = sql_query($q, 'COM190'); 

	$str ="<select name='$ctr' id='$ctr' class='box' $display $fn>\n"; //  

	if($comp<>'y'&&$comp<>'Y') 
	{
		if($comp=='0')
			$str .= "<option value='0' selected> -- select -- </option>\n";
		else
			$str .= "<option value='0' selected> - select one - </option>\n";
	}

	while(list($id,$nm)=sql_fetch_row($result))
	{
		$selected_str = (in_array($id, $selected_arr))? "selected": "";
		$str .=  "<option value='$id' $selected_str>$nm</option>\n";
	}

	$str .= "</select>\n";
	return $str;
}

function FormatDate($date_val, $flag="A")
{
	$dt="";
	$date_val = trim($date_val);

	if($date_val != "" && $date_val!='0000-00-00' && $date_val!="0000-00-00 00:00:00")
	{
		$time_val = strtotime($date_val);
		
		if($flag=="A")	$date_format = "d M";
		elseif($flag=="B")	$date_format = "d M Y";
		elseif($flag=="C")	$date_format = "d/m/y H:i";
		elseif($flag=="D")	$date_format = "h:i A";
		elseif($flag=="E")	$date_format = "H:i";
		elseif($flag=="F")	$date_format = "d/m/y h:i a";
		elseif($flag=="G")	$date_format = "d/m/Y";
		elseif($flag=="H")	$date_format = "Y-m-d";
		elseif($flag=="I")	$date_format = "D, F j";
		elseif($flag=="J")	$date_format = "D, M j";
		elseif($flag=="K")	$date_format = "d/m/y";
		elseif($flag=="L")	$date_format = "M y";
		elseif($flag=="M")	$date_format = "d M Y";
		elseif($flag=="N")	$date_format = "d/m";
		elseif($flag=="O")	$date_format = "d\<\b\\r\>M";
		elseif($flag=="P")	$date_format = "d/m H:i";
		elseif($flag=="Q")	$date_format = "d/M/y";
		elseif($flag=="R")	$date_format = "m/y";
		elseif($flag=="S")	$date_format = "Y-m";
		elseif($flag=="T")	$date_format = "d M\<\b\\r\>D";
		elseif($flag=="U")	$date_format = "dS F Y, H:i A";
		elseif($flag=="V")	$date_format = "d-M-Y";
		elseif($flag=="W")	$date_format = "d-M-Y H:i a";
		elseif($flag=="X")	$date_format = "D, d M Y";
		elseif($flag=="Y")	$date_format = "D, d M Y H:i a";
		elseif($flag=="Z")	$date_format = "my";
		elseif($flag=="1")	$date_format = "d-M-Y";
		elseif($flag=="2")	$date_format = "d\<\s\u\p\>S\<\/\s\u\p\> F, Y";
		elseif($flag=="3")	$date_format = "M d";
		elseif($flag=="4")	$date_format = "h:i a";
		elseif($flag=="5")	$date_format = "l, d F Y - H:i";
		elseif($flag=="6")	$date_format = "dS M Y";
		elseif($flag=="7")	$date_format = "g";
		elseif($flag=="8")	$date_format = "i";
		elseif($flag=="9")	$date_format = "Y";
		elseif($flag=="10")	$date_format = "F d, Y H:i:s";
		elseif($flag=="11")	$date_format = "d-m-Y";
		elseif($flag=="12")	$date_format = "s";
		elseif($flag=="13")	$date_format = "m";
		elseif($flag=="14")	$date_format = "d.m.Y";
		elseif($flag=="15")	$date_format = "d/m/y h:ia";
		elseif($flag=="16")	$date_format = "dS F Y, l";
		elseif($flag=="17") $date_format = "G:i";
		elseif($flag=="18") $date_format = "F";
		elseif($flag=="19") $date_format = "d";
		else $date_format = "d/m/y";

		$dt = date($date_format, $time_val);
	}

	return $dt;
}

function GetAddImageString($url, $title='add new')
{
	$str = '<a href="'.$url.'" title="'.$title.'">'.ADD_RECORD_IMG.'</a>';
	return $str;
}

function GetEditImageString($url)
{
	$str = '<a href="'.$url.'">'.EDIT_IMG.'</a>';
	return $str;
}

function GetRankImageString($mode, $fld="", $fld_val="")
{
	$str = '<a href="#" onclick="ChangeRank(\'$mode\', \'$fld\', \'$fld_val\');">'.RANK_IMG.'</a>';
	return $str;
}

function GetFilterImageString($frm='frm_filter')
{
	$str = "<a href='#' onclick=\"ToggleFilterVisibiltity('$frm'); return false;\">" . FILTER_IMG . "</a>";
	return $str;
}

function GetStatusImageString($mode, $status, $id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
	
		if($status=="A") $str = '<button class="btn btn-success btn-xs" onClick="ChangeStatus(this, \''.$mode.'\',\'I\',\''.$id.'\'); return false;"><i class="fa fa-check"></i></button>';
		else if($status=='P') $str = '<button class="btn btn-success btn-xs" onClick="ChangeStatus(this, \''.$mode.'\',\'A\',\''.$id.'\'); return false;"><i class="fa fa-check"></i></button>';
		else $str = '<button class="btn btn-danger btn-xs" onClick="ChangeStatus(this, \''.$mode.'\',\'A\',\''.$id.'\'); return false;"><i class="flaticon2-delete"></i></button>';

//		if($status=="A") $str = "<a href='#' onClick=\"ChangeStatus(this, '$mode','I','$id'); return false;\">" . ACTIVE_IMG . "</a>";
//		else if($status=='P') $str = "<a href='#' onClick=\"ChangeStatus(this, '$mode','A','$id'); return false;\">" . PENDING_IMG . "</a>";
//		else $str = "<a href='#' onClick=\"ChangeStatus(this, '$mode','A','$id'); return false;\">" . INACTIVE_IMG . "</a>";
	}
	else
	{
		if($status=="A") $str = '<i class="fa fa-check"></i>';
		else if($status=='P') $str = '<i class="fa fa-check"></i>';
		else $str = '<i class="fa fa-remove"></i>';
	}

	return $str;
}

function GetDisplayImageString2($mode, $status, $id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
	
		if($status=="Y") $str = '<a href="#" onClick="ChangeDisplay(this, \''.$mode.'\',\'N\',\''.$id.'\'); return false;">'.YES_IMG.'</a>';
		else $str = '<a href="#" onClick="ChangeDisplay(this, \''.$mode.'\',\'Y\',\''.$id.'\'); return false;">'.NO_IMG.'</a>';
	}
	else
	{
		if($status=="Y") $str = YES_IMG;
		else $str = NO_IMG;
	}

	return $str;
}

function GetDistributorImageString($mode, $status, $id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
		if($status=="Y") $str = '<a onClick="ChangeDistributorStatus(this, \''.$mode.'\',\'N\',\''.$id.'\'); return false;">' . YES_IMG . '</a>';
		else $str = '<a onClick="ChangeDistributorStatus(this, \''.$mode.'\',\'Y\',\''.$id.'\'); return false;">' . NO_IMG . '</a>';
	}
	else
	{
		if($status=="Y") $str = YES_IMG;
		else $str = NO_IMG;
	}

	return $str;
}

function GetYesNoImageString($mode, $status, $id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
		if($status=="Y") $str = '<a onClick="ChangeYesNoStatus(this, \''.$mode.'\',\'N\',\''.$id.'\'); return false;">' . YES_IMG . '</a>';
		else $str = '<a onClick="ChangeYesNoStatus(this, \''.$mode.'\',\'Y\',\''.$id.'\'); return false;">' . NO_IMG . '</a>';
	}
	else
	{
		if($status=="Y") $str = YES_IMG;
		else $str = NO_IMG;
	}

	return $str;
}

function GetDisplayImageString($url, $status, $id, $ajax_flag=true)
{
	$str = "";

	if($ajax_flag)
	{
		if($status=="Y") $str = "<a href='#' onClick=\"ChangeStatus('$url','N','$id'); return false;\">" . ACTIVE_IMG . "</a>";// verif
		else if($status=='P') $str = "<a href='#' onClick=\"ChangeStatus('$url','Y','$id'); return false;\">" . PENDING_IMG . "</a>";
		else $str = "<a href='#' onClick=\"ChangeStatus('$url','Y','$id'); return false;\">" . INACTIVE_IMG . "</a>";	// un-verified
	}
	else
	{
		if($status=="Y") $str = ACTIVE_IMG;// verif
		else if($status=='P') $str = PENDING_IMG;
		else $str = INACTIVE_IMG;	// un-verified
	}

	return $str;
}

function GetFeaturedImageString($mode, $status, $id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
	
		if($status=="Y") $str = '<a style="cursor:pointer;" onClick="ChangeFeatured(this, \''.$mode.'\',\'N\',\''.$id.'\'); return false;">' . FEATURED_IMG . '</a>';
		else $str = '<a style="cursor:pointer;" onClick="ChangeFeatured(this, \''.$mode.'\',\'Y\',\''.$id.'\'); return false;">' . UNFEATURED_IMG . '</a>';

	}
	else
	{
		if($status=="Y") $str = FEATURED_IMG;
		else $str = UNFEATURED_IMG;
	}

	return $str;
}

function GetStarImageString($mode, $status, $id, $ajax_flag=true)
{
	$str = "";
	if($ajax_flag)
	{
		if($status=="Y") $str = '<a onClick="ChangeStar(this, \''.$mode.'\',\'N\',\''.$id.'\'); return false;">'.STARRED_IMG.'</a>';
		else if($status=='N') $str = '<a onClick="ChangeStar(this, \''.$mode.'\',\'Y\',\''.$id.'\'); return false;">'.UNSTARRED_IMG.'</a>';
	}
	else
	{
		if($status=="Y") $str = STARRED_IMG;
		else if($status=='N') $str = UNSTARRED_IMG;
	}

	return $str;
}

function GetStarImageString2($url, $status, $id)
{
	$str = "";

	if($status=="Y")
		$str = "<a href='#' onClick=\"ChangeStar('$url','N','$id'); return false;\">" . STARRED_IMG . "</a>";
	else
		$str = "<a href='#' onClick=\"ChangeStar('$url','Y','$id'); return false;\">" . UNSTARRED_IMG . "</a>";

	return $str;
}

function GetDeleteImageString($type, $url)
{
	$str = "<a href='#' onClick=\"return ConfirmDelete('$type', '$url');\">" . DELETE_IMG . "</a>";	
	return $str;
}

function IsExistFile($file, $path)
{
	$file = trim($file);
	$path = trim($path);
	
	if( ($file != "") && (strtoupper($file) != "NA") )
	{
		$f = $path . $file;
		//echo($f);
		//exit;
		if(file_exists($f))
			return 1;
	}

	return 0;
}

function DeleteFile($file, $path)
{
	$file = trim($file);
	$path = trim($path);
	
	if( ($file != "") && (strtoupper($file) != "NA") )
	{
		$f = $path . $file;
		if(file_exists($f))
			unlink ($f);
	}
}

function DisplayFormattedArray($arr)
{
	echo "<pre>";
	print_r($arr);
	echo "</pre>";
}

function NormalizeFilename($filename, $newname="")
{
	$filename = trim($filename);
	$pos = strrpos($filename, ".");
	$str_nm = (trim($newname!=""))? $newname: substr($filename,0,$pos);
	$str_ext = substr($filename,$pos);
	
	$invalid_chars=array('`','=',' ','\\','[',']',';','\'',',','/','~','!','@','#','$','%','^','&','*','(',')','|','{','}',':','\"','<','>','?');

	foreach($invalid_chars as $I)
		$str_nm = str_replace($I, "-", $str_nm);

	$str_nm .= $str_ext;
	return $str_nm;
}

function ConvertFromYMDtoDMY($ymd_date, $tmode = false)
{
	$year = $mnth = $days = $hour = $mins = $secs = 0;
	
	if(trim($ymd_date)=="") return $ymd_date;
	elseif($ymd_date == "0000-00-00 00:00:00" || $ymd_date == "0000-00-00") return "";
	
	if($tmode) // time also included
	{
		$t_arr = explode(' ', $ymd_date);
		if(count($t_arr) < 2) return "";
		
		$ymd_date = $t_arr[0];
		$time_str = $t_arr[1];
		
		$tm_arr = explode(':', $time_str);
		if(count($tm_arr) < 3) return "";
		
		$hour = $tm_arr[0];
		$mins = $tm_arr[1];
		$secs = $tm_arr[2];
	}

	$dt_arr = explode('-', $ymd_date);
	if(count($dt_arr) < 3) return "";

	$year = $dt_arr[0];
	$mnth = $dt_arr[1];
	$days = $dt_arr[2];
	
	if($tmode)
		$dmy_date = $days."-".$mnth."-".$year." ".$hour.":".$mins.":".$secs;
	else
		$dmy_date = $days."-".$mnth."-".$year;

	return $dmy_date;
}

function ConvertFromDMYToYMD($dmy_date, $tmode=false)
{
	$year = $mnth = $days = $hour = $mins = $secs = 0;

	if(trim($dmy_date) == "") return $dmy_date;
	elseif($dmy_date == "0000-00-00 00:00:00" || $dmy_date == "0000-00-00") return "";

	if($tmode) // time also included
	{
		$t_arr = explode(' ', $dmy_date);
		if(count($t_arr) < 2) return "";

		$dmy_date = $t_arr[0];
		$time_str = $t_arr[1];
		
		$tm_arr = explode(':', $time_str);
		if(count($tm_arr) < 3) return "";

		$hour = $tm_arr[0];
		$mins = $tm_arr[1];
		$secs = $tm_arr[2];
	}

	$dt_arr = explode('-', $dmy_date);
	if(count($dt_arr) < 3) return "";

	$days = $dt_arr[0];
	$mnth = $dt_arr[1];
	$year = $dt_arr[2];
	
	if($tmode)
		$ymd_date = $year."-".$mnth."-".$days." ".$hour.":".$mins.":".$secs;
	else
		$ymd_date = $year."-".$mnth."-".$days;

	return $ymd_date;
}

function ParseStringForSQL($sqlstr)
{
	$tmp_str = trim($sqlstr);
	$tmp_str = stripslashes($tmp_str);
	$tmp_str = str_replace("'", "''", $tmp_str);
	$tmp_str = str_replace('\\', '\\\\', $tmp_str);
	return $tmp_str;
}

function CheckForXSS($string)
{
	$str = '';
	$x = array('onblur','onchange','onclick','ondblclick','onfocus','onkeydown','onkeypress','onkeyup','onmousedown','onmousemove','onmouseout','onmouseover','onmouseup','onreset','onselect','onsubmit');
	$str = str_replace($x,"",$string);

	return $str;
}

function db_input($string)
{
	$string = CheckForXSS($string);
	return (get_magic_quotes_gpc())? htmlspecialchars($string): htmlspecialchars(addslashes($string));
}

function db_input2($string)
{
	$string = CheckForXSS($string);
	return (get_magic_quotes_gpc())? htmlspecialchars($string): addslashes($string);
}

function db_output($string) 
{
	$string = trim($string);
	return htmlspecialchars($string, ENT_QUOTES);
}

function db_output2($string) 
{
	$string = trim($string);
	if(!get_magic_quotes_gpc()) $string = stripslashes($string);
	return htmlspecialchars_decode($string, ENT_QUOTES);
}

/*function db_input($string)
{
	// return (get_magic_quotes_gpc())? $string: addslashes($string);
	$string = trim($string);
	$string = mysql_real_escape_string($string);
	return (ADD_SLASHES)? addslashes($string): $string;
}

//display the data in text controls 
function db_output($string) 
{
	$string = trim($string);
	$string = stripslashes($string);
	return htmlspecialchars($string, ENT_QUOTES);
}*/

//////////////////// GETS THE SUBSTRING B4 THE 1st OCCURENCE OF A REGULAR EXPRESSION 
function GetBefore($str, $symb)// $str = STRING TO BE EVALUATED; $symb = REGULAR EXPRESSION
{
	$x = strpos($str, $symb);	
	$ans = ($x<>0)? substr($str, 0, $x): $str;

	return $ans;
}

//////////////////// GETS THE SUBSTRING AFTER THE Last OCCURENCE OF A REGULAR EXPRESSION 
function GetAfterLast($str, $symb)// $str = STRING TO BE EVALUATED; $symb = REGULAR EXPRESSION
{
	$x = strrchr($str, $symb);
	$ans = substr($x, 1);

	return $ans;
}

function GetAfterFirst($str, $symb)// $str = STRING TO BE EVALUATED; $symb = REGULAR EXPRESSION
{
	$x = strchr($str, $symb);
	$ans = substr($x, 1);

	return $ans;
}


function Greet($nm)
{
	$msg="";
	$T=date("H");
	
	if($T>24) $T=$T%24;
		
	if($T<12)	$msg = "Good Morning";
	else if($T<16)	$msg = "Good Afternoon";
	else	$msg = "Good Evening";

	return $msg . ' ' . ucwords($nm); //  . "!";
}

function Delay($number=100)
{
	for($i=0; $i < $number; $i++);
}

function FormatNumber($number, $pad_len=0, $mode='ind') // int: international; ind: indian
{
	$sign = ($number < 0)? '-': '';
	$number = abs($number);
	
	if($mode == 'ind')
		$number = exp_to_dec($number);

	$dot = 	strrpos($number, ".");
	$int_buffer = array();

	if($dot===false)
	{
		$int_part  = $number;
		$deci_part = "";
	}
	else
	{
		$int_part = substr($number, 0, $dot);
		$deci_part = substr($number, $dot+1);
	}
	
	// echo '['.$mode . ' ' .$int_part.' . '.$deci_part.']<br>';

	if($pad_len > 0)
	{
		if($deci_part!='')
		{
			$deci_part_str = round('0.'.$deci_part, $pad_len);

			if($deci_part_str >= 1) // decimals have rounded up to 1 => increment integer part...
				$int_part++;
				
			$deci_part = substr($deci_part_str, 2);// , $dot+1);
		}
	}

	if($mode=='ind')
	{
		$len = strlen($int_part);
		for($i=$len-1; $i >= 0; $i--)
			$int_buffer[$i] = substr($int_part, $i, 1);
		
		$i=0;
		$int_part = "";
		foreach($int_buffer as $digit)
		{		
			$int_part = ( ($i==3) || ($i==5) || ($i==7) || ($i==9) ) ? $digit . "," . $int_part: $int_part = $digit . $int_part;			
			$i++;
		}
	}
	else if($mode == 'int')
	{
		$int_part = number_format($int_part);
	}

	$number = $int_part;
	
	if($pad_len > 0)
		$number .=  "." . str_pad($deci_part, $pad_len, "0");

	return $sign . $number;		
}

function DateDiff($date1, $date2, $mode='1')
{
	list($yr1, $mnt1, $day1) = explode('-', $date1);
	$xx=gmmktime ( 0, 0, 0, $mnt1,$day1,$yr1);
		
	list($yr2, $mnt2, $day2) = explode('-', $date2);	
	$xy = gmmktime(0, 0, 0, $mnt2, $day2, $yr2);
	
	$diff=$xy-$xx;
	$min=$diff/60;
	$hr=$min/60;
	$day=$hr/24;
	
	if($mode == '2')
	{
		$month_arr = array(1=>31, 2=>28, 3=>31, 4=>30, 5=>31, 6=>30, 7=>31, 8=>31, 9=>30, 10=>31, 11=>30, 12=>31);
		$y = $yr2 - $yr1;
		$m = $mnt2 - $mnt1;
		
		if($m < 0)
		{
			$m = 12 + $m;
			$y -= 1;
		}
			
		$d = $day2 - $day1;
		
		if($d < 0)
		{
			$mnt1 = ltrim($mnt1, '0');

			$_adj = $month_arr[$mnt1];			
			if($mnt1==2 && IsLeapYear($y1)) // if start month is Feb and is a Leap Year
				$_adj += 1;
			
			$d = $_adj + $d;			
			$m -= 1;
		}
	
		$y_txt = ($y)? ($y>1)? $y . " yr ": "1 yr ": "";
		$m_txt = ($m)? ($m>1)? $m . " mnths ": "1 mnth ": "";
		$d_txt = ($d)? ($d>1)? $d . " days ": "1 day ": "";
		
		if($y_txt != '')
			$m_txt = "," . $m_txt;
			
		if($m_txt != '')
			$d_txt = "," . $d_txt;

		
		$ret_val = $y_txt . $m_txt . $d_txt;
	}
	else
		$ret_val = $day;
		
	return $ret_val;
}

function IsLeapYear($yr)
{
	return ($yr%4==0 && $yr%100!=0)? true: false;
}

function DateTimeAdd($date, $dd=0, $mm=0, $yy=0, $hh=0, $nn=0, $ss=0, $format="Y-m-d H:i:s")
{
	$d = date("Y-m-d H:i:s", strtotime($date));
	
	//echo $d . " ($dd, $mm, $yy) <br>";	
	$t_arr = explode(' ', $d);
	$date_str = $t_arr[0];
	$time_str = $t_arr[1];
		
	$tm_arr = explode(':', $time_str);
	$hour = $tm_arr[0];
	$mins = $tm_arr[1];
	$secs = $tm_arr[2];

	$dt_arr = explode('-', $date_str);
	$year = $dt_arr[0];
	$mnth = $dt_arr[1];
	$days = $dt_arr[2];

//	echo "mktime($hour, $mins, $secs, ($mnth + $mm), ($days + $dd), ($year + $yy)) <br>";
	$t = mktime(($hour + $hh), ($mins + $nn), ($secs + $ss), ($mnth + $mm), ($days + $dd), ($year + $yy));
	
	if(empty($format)) $format = "Y-m-d H:i:s";		
	$date = date($format, $t);

	return $date;
}

function NewlinesToBR($str, $replace_str='<br />')
{
	return preg_replace("/(\r\n)+|(\n|\r)+/", $replace_str, $str); 
}

function GetRelativeDateDesc($date)
{
	$str = 'Today';
	$d = DateDiff($date, TODAY);
	
	if($d == 1) $str = 'yesterday';
	else if($d > 1) $str = $d . ' days ago';
	else if($d == -1) $str = 'tomorrow';
	else if($d < -1) $str = abs($d) . ' days ahead';
	
	return $str;
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////
function check_inject($sql_in) 
{
	if (strstr($sql_in,'/*') || strstr($sql_in,'--') || stristr($sql_in,'<script>') || stristr($sql_in,'</script>')) 
		return false;
		
	return true;
}

function shuffle_assoc(&$array) 
{
	if (count($array)>1) //$keys needs to be an array, no need to shuffle 1 item anyway
	{ 
		$keys = array_rand($array, count($array));
		
		foreach($keys as $key)
			$new[$key] = $array[$key];
		
		$array = $new;
	}
	
	return true; //because it's a wannabe shuffle(), which returns true
}

function input_check_mailinj($value)
{
   # mail adress(ess) for reports...
   //$report_to = "noreply@goenchobalcao.com";

   # array holding strings to check...
   $suspicious_str = array("content-type:", "charset=", "mime-version:", "content-transfer-encoding:", "multipart/mixed", "bcc:");

   // remove added slashes from $value...
   $value = stripslashes($value);

   foreach($suspicious_str as $suspect)
   {
       # checks if $value contains $suspect...
       if(eregi($suspect, strtolower($value)))
       {
           $ip = (empty($_SERVER['REMOTE_ADDR'])) ? 'empty' : $_SERVER['REMOTE_ADDR']; // replace this with your own get_ip function...
           $rf = (empty($_SERVER['HTTP_REFERER'])) ? 'empty' : $_SERVER['HTTP_REFERER'];
           $ua = (empty($_SERVER['HTTP_USER_AGENT'])) ? 'empty' : $_SERVER['HTTP_USER_AGENT'];
           $ru = (empty($_SERVER['REQUEST_URI'])) ? 'empty' : $_SERVER['REQUEST_URI'];
           $rm = (empty($_SERVER['REQUEST_METHOD'])) ? 'empty' : $_SERVER['REQUEST_METHOD'];

           die('Script processing cancelled: Your request contains text portions that are ' .
               'potentially harmful to this server. <em>Your input has not been sent!</em> Please use your ' .
               'browser\'s `back`-button to return to the previous page and try refreshing your input.</p>');
       }
   }
}

function CheckSPAM($string)
{
	/* $len=strlen($string);
	$tmp = "";

	for($i=0;$i<=$len;$i++)
	{
		$c=substr($string,$i,1);
		if( (ord($c)>=0 && ord($c)<=127) || ord($c)==156) $tmp .= $c;
		elseif(ord($c)==146)	$tmp .= chr(39);
		else	return 0;
	}

	return $tmp; */
	
	$len=strlen($string);

	for($i=0;$i<=$len;$i++)
	{
		$c=substr($string,$i,1);
		if( (ord($c)>=0 && ord($c)<=127) || ord($c)==156 ) {}
		else
			return false;	
	}
	return true;
}

function GetFolderFileArr($DIR_UPLOAD, $DIR_PATH, $mode=0)
{
	$image_arr = array();
	
	$dir_resource = opendir($DIR_UPLOAD);
	
	for($i=0; $file_name = readdir($dir_resource);)
		if(($file_name!=".") && ($file_name!="..") && (strtolower($file_name)!="thumbs.db") && file_exists($DIR_UPLOAD . $file_name))
			$image_arr[$i++] = $file_name;

	closedir($dir_resource);
	
	return $image_arr;
}

function EnsureValidMode($mode, $valid_modes, $default_mode)
{
	if(empty($mode) || !in_array($mode, $valid_modes))
		$mode = $default_mode;
		
	return $mode;
}

function Str2Arr($str)
{
	$arr = array();

	for($i=0; $i < strlen($str); $i++)
		$arr[$i] = substr($str, $i, 1);
		
	return $arr;
}

function GetFileName($filedir)
{
	$dir = opendir($filedir);

	while ($file_name = readdir($dir)) 
		if($file_name!="." && $file_name!="..")
			return $file_name;
}

// formats a floating point number string in decimal notation, supports signed floats, also supports non-standard formatting e.g. 0.2e+2 for 20
// e.g. '1.6E+6' to '1600000', '-4.566e-12' to '-0.000000000004566', '+34e+10' to '340000000000'
// Author: Bob
function exp_to_dec($float_str)
{
    // make sure its a standard php float string (i.e. change 0.2e+2 to 20)
    // php will automatically format floats decimally if they are within a certain range
    $float_str = (string)((float)($float_str));

    // if there is an E in the float string
    if(($pos = strpos(strtolower($float_str), 'e')) !== false)
    {
        // get either side of the E, e.g. 1.6E+6 => exp E+6, num 1.6
        $exp = substr($float_str, $pos+1);
        $num = substr($float_str, 0, $pos);
       
        // strip off num sign, if there is one, and leave it off if its + (not required)
        if((($num_sign = $num[0]) === '+') || ($num_sign === '-')) $num = substr($num, 1);
        else $num_sign = '';
        if($num_sign === '+') $num_sign = '';
       
        // strip off exponential sign ('+' or '-' as in 'E+6') if there is one, otherwise throw error, e.g. E+6 => '+'
        if((($exp_sign = $exp[0]) === '+') || ($exp_sign === '-')) $exp = substr($exp, 1);
        else trigger_error("Could not convert exponential notation to decimal notation: invalid float string '$float_str'", E_USER_ERROR);
       
        // get the number of decimal places to the right of the decimal point (or 0 if there is no dec point), e.g., 1.6 => 1
        $right_dec_places = (($dec_pos = strpos($num, '.')) === false) ? 0 : strlen(substr($num, $dec_pos+1));
        // get the number of decimal places to the left of the decimal point (or the length of the entire num if there is no dec point), e.g. 1.6 => 1
        $left_dec_places = ($dec_pos === false) ? strlen($num) : strlen(substr($num, 0, $dec_pos));
       
        // work out number of zeros from exp, exp sign and dec places, e.g. exp 6, exp sign +, dec places 1 => num zeros 5
        if($exp_sign === '+') $num_zeros = $exp - $right_dec_places;
        else $num_zeros = $exp - $left_dec_places;
       
        // build a string with $num_zeros zeros, e.g. '0' 5 times => '00000'
        $zeros = str_pad('', $num_zeros, '0');
       
        // strip decimal from num, e.g. 1.6 => 16
        if($dec_pos !== false) $num = str_replace('.', '', $num);
       
        // if positive exponent, return like 1600000
        if($exp_sign === '+') return $num_sign.$num.$zeros;
        // if negative exponent, return like 0.0000016
        else return $num_sign.'0.'.$zeros.$num;
    }
    // otherwise, assume already in decimal notation and return
    else return $float_str;
}

function ValidateNumber($num, $default='0')
{
	if(!is_numeric($num))
		$num = $default;
	
	return $num;		
}

function th($number, $flag="")
{
	$suffix = "";
	
	$last_digit = substr($number, -1);
	
	if($last_digit == "1")
		$suffix = "st";
	elseif($last_digit == "2")
		$suffix = "nd";
	elseif($last_digit == "3")
		$suffix = "rd";
	else
		$suffix = "th";		
	
	if($flag == "A")
		$suffix = "<sup>" . $suffix . "</sup>";
		
	return $number . $suffix;
}

function DownloadFile($PATH, $UPLOAD, $file_name)
{
	header("Pragma: public");
	header("Expires: 0");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header("Content-Type: application/force-download");
	header("Content-Type: application/octet-stream");
	header("Content-Type: application/download");
	header("Content-Disposition: attachment; filename=".basename($PATH.$file_name).";");
	header("Content-Transfer-Encoding: binary");
	header("Content-Length: ".filesize($UPLOAD.$file_name));
	readfile($PATH.$file_name);
	exit();
}

function GoHome($err_msg='')
{
	if($err_msg!='')
	{
		$_SESSION[PROJ_SESSION_ID]->info = $err_msg;
		Delay();
	}
	
	header("location: home.php");
	exit;
}

function GetOut($err_msg='')
{
	if($err_msg!='')
	{
		$_SESSION[PROJ_SESSION_ID]->info = $err_msg;
		Delay();
	}
	
	header("location: logout.php");
	exit;
}

function SetSessionInfo($str)
{
	global $sess_info, $lbl_display;
	$sess_info = $str;
	$lbl_display = ($sess_info!="")? '': 'none';
}

function WriteFile($file_name, $file_str)
{
	$handle = fopen(PRINT_UPLOAD.$file_name, 'w+');
	fwrite($handle, $file_str);
	fclose($handle);
}

function PrintMultiLine($str, $contd=1, $limit=40)
{
	$print_str = '';
	$str = trim($str);
	
	if($str != '')
	{
		$len = strlen($str);
		$x_str = ($len > $limit)? substr($str, 0, $limit): $str;
		$print_str = $x_str.NEWLINE;

		
		if($contd)
		{
			$limit -= 3;
			$contd_str = ' ..';
		}
		else
			$contd_str = '';
			
		if($len > $limit)
			for($a = $limit+3; $a < $len; $a += $limit)
				$print_str .= $contd_str.substr($str, $a, $limit).NEWLINE;
	}
	
	return $print_str;
}

function SearchFromMemory($flag, $disp_url)
{
	global $_SESSION;
	$url_str = $disp_url;
	
	if(isset($_SESSION[PROJ_SESSION_ID]->srch_ctrl_arr[$flag]))
	{
		$srch_ctrl_arr = $_SESSION[PROJ_SESSION_ID]->srch_ctrl_arr[$flag];
		$url_str = $disp_url."?srch_mode=QUERY";
			
		foreach($srch_ctrl_arr as $ctrl_nm=>$ctrl_val)
		{
			if($ctrl_nm == "srch_mode" || $ctrl_nm == "FORM")
				continue;
		
			$url_str .= "&" . $ctrl_nm . "=" . $ctrl_val;
		}
	}

	header("location: " . $url_str);
	exit;
}

function GenerateSQLInsert($tbl, $q)
{
	$str = '';

	$r = sql_query($q, 'COM.2687');
	for($i=1; $assoc = sql_fetch_assoc($r); $i++)
	{
		$str .= 'insert into '.$tbl.' values (';
	
		$fld_i = 0;
		foreach($assoc as $val)
		{
			if($fld_i++) $str .= ',';
			$str .= '"'.db_input($val).'"';
		}
	
		$str .= ');'.NEWLINE;
	}
	
	return $str;
}

function DFA($arr)
{
	echo "<pre>";
	print_r($arr);
	echo "</pre>";
}

function EnsureValueUBound($val, $ubound=9999)
{
	$val = floatval($val);
	
	if($val > $ubound)
		$val = 0; // $ubound;
	
	return $val;
}

function TimeDiff($dt1, $dt2, $timestamp=false, $mode='m')
{
	if(!$timestamp)
	{
		$t1 = strtotime($dt1);
		$t2 = strtotime($dt2);
	}
	else
	{
		$t1 = $dt1;
		$t2 = $dt2;
	}
		
	$secs = $t1 - $t2;

	if($mode == 's')
		$x = $secs;
	else if($mode == 'm')
	{
		$mins = $secs/ 60;
		$x = $mins;
	}
	else if($mode == 'h')
	{
		$mins = $secs/ 60;
		$hrs = $mins/60;
		$x = $hrs;
	}
	else if($mode == 'd')
	{
		$mins = $secs/ 60;
		$hrs = $mins/60;
		$day = $hrs/24;
		$x = $day;
	}
	
	return $x;
}

function format_uptime($seconds) 
{
	$secs = intval($seconds % 60);
	$mins = intval($seconds / 60 % 60);
	$hours = intval($seconds / 3600 % 24);
	$days = intval($seconds / 86400);
	$uptimeString = '';
	
	if ($days > 0) 
	{
		$uptimeString .= $days;
		$uptimeString .= (($days == 1) ? " day" : " days");
	}

	if ($hours > 0) 
	{
		$uptimeString .= (($days > 0) ? ", " : "") . $hours;
		$uptimeString .= (($hours == 1) ? " hour" : " hours");
	}

	if ($mins > 0) 
	{
		$uptimeString .= (($days > 0 || $hours > 0) ? ", " : "") . $mins;
		$uptimeString .= (($mins == 1) ? " minute" : " minutes");
	}
	
	if ($secs > 0) 
	{
		$uptimeString .= (($days > 0 || $hours > 0 || $mins > 0) ? ", " : "") . $secs;
		$uptimeString .= (($secs == 1) ? " second" : " seconds");
	}

	return $uptimeString;
}

function ClearFolder($filedir) 
{ 
	$dir = opendir($filedir);

	while ($file_name = readdir($dir)) 
		if($file_name!="." && $file_name!="..")
			unlink ($filedir . $file_name);
}

function ForceOut($err=false)
{
	$str = ($err===false)? '': '?err='.$err;
	session_destroy(); // destroy all data in session
	header("location: ".SITE_ADDRESS."index.php".$str);
	exit;
}

function ForceOutClient($err=false)
{
	$str = ($err===false)? '': '?err='.$err;
	session_destroy(); // destroy all data in session
	header("location:index.php".$str);
	exit;
}

function ForceOut2($err=false)
{
	$str = ($err===false)? '': '?err='.$err;
	session_destroy(); // destroy all data in session
	header("location:lock_screen.php".$str);
	exit;
}

function ForceOutFront($err=false,$return_url = 'register.php')
{
	if(strpos($return_url,"?"))
		$str = ($err===false)? '': '&err='.$err;
	else
		$str = ($err===false)? '': '?err='.$err;
			
	session_destroy(); // destroy all data in session
	header("location:".$return_url.$str);
	exit;
}

function Passwordify($password)
{
	$passarr = array();	
	$passarr[0] = substr($password,0,8);
	$passarr[1] = substr($password,8,8);
	$passarr[2] = substr($password,16,8);
	$passarr[3] = substr($password,24,8);
	$passarr[4] = substr($password,32,8);
	$passarr[5] = substr($password,40,8);
	$passarr[6] = substr($password,48,8);
	$passarr[7] = substr($password,56,8);
	$passarr[8] = substr($password,64,4);

	$ptrarr = array();
	$ptrarr[0] = substr($passarr[8],0,1);
	$ptrarr[1] = substr($passarr[8],1,1);
	$ptrarr[2] = substr($passarr[8],2,1);
	$ptrarr[3] = substr($passarr[8],3,1);
	
	$k=1;
	$genpass = array();
	foreach($ptrarr as $key=>$value)
	{
		$genpass[$value] = $passarr[$key+$k];
		$k++;
	}
				
	$password = $genpass[1].$genpass[2].$genpass[3].$genpass[4];
	
	return $password;
}

function LogAttempt($user_name, $log_type, $fail_str)
{
	$now = NOW;
	$hostaddress = gethostbyaddr($_SERVER['REMOTE_ADDR']);
	$log_str = ($log_type=='S')? 'Login Successful': 'Login Failed';
	
	/*$q = "insert into log_signin values('$user_name', '$now', '$hostaddress', '".session_id()."', '$log_str', '$fail_str', '$log_type')";
	$r = sql_query($q, 'GNC.216');*/
}

function ChangeStatus($url, $id, $status, $desc_str, $tbl, $pk_fld)
{
	$result = false;

	$q = 'update '.$tbl.' set cStatus=\''.$status.'\' where '.$pk_fld.'='.$id;
	$r = sql_query($q, 'GEN.1085');

	if(true) // sql_affected_rows())
	{
		$rstr = ($status=='A')? $desc_str." record has been activated": $desc_str." record has been blocked";
		$str = GetStatusImageString($url, $status, $id);	
		$result = "1~$str~$rstr";
	}

	return $result;
}

function GetImageString($url, $title, $img, $extra='')
{
	$str = '<div style="float:right;padding:0px 2px;margin:0px 2px;"><a href="'.$url.'" title="'.$title.'" '.$extra.'><img src="'.IMAGE_PATH.$img.'" alt="'.$title.'" border="0" align="absmiddle"></a></div>';
	return $str;
}

function UpdateLog($file_name, $str)
{
	$handle = fopen(PRINT_UPLOAD.$file_name, 'a');
	fwrite($handle, $str);
	fclose($handle);	// *	
}

function GetPrintImageString($url, $title='print data')
{
	$str = '<div style="float:right;padding:0px 2px;margin:0px 2px;"><a href="'.$url.'" title="'.$title.'" target="_blank">'.PRINT_RECORD_IMG.'</a></div>';
	return $str;
}

function GetExportCSVImageString($url, $title='export csv')
{
	$str = '<div style="float:right;padding:0px 2px;margin:0px 2px;"><a href="'.$url.'" title="'.$title.'" target="_blank">'.EXPORT_CSV_RECORD_IMG.'</a></div>';
	return $str;
}

function GetImportCSVImageString($url, $title='export csv')
{
	$str = '<div style="float:right;padding:0px 2px;margin:0px 2px;"><a href="'.$url.'" title="'.$title.'">'.IMPORT_CSV_RECORD_IMG.'</a></div>';
	return $str;
}

function GetBarcodeImageString($url, $title='print labels')
{
	$str = '<div style="float:right;padding:0px 2px;margin:0px 2px;"><a href="'.$url.'" title="'.$title.'" target="_blank">'.BARCODE_RECORD_IMG.'</a></div>';
	return $str;
}

function GetIDString($q)
{
	$arr = array();
	$arr[0] = 0;

	$r = sql_query($q, 'GEN.1494');
	while(list($val)=sql_fetch_row($r))
		$arr[$val] = $val;

	return implode(',',$arr);
}
function GetIDString2($q)
{
	$arr = array();

	$r = sql_query($q, 'GEN.1494');
	while(list($val)=sql_fetch_row($r))
		$arr[$val] = $val;

	return implode(', ',$arr);
}

function FillRadios($selected, $ctrl, $value_arr, $fn_str='', $mode='B')
{
	$str = '';

	foreach($value_arr as $key=>$txt)
	{
		$ctrl_id = $ctrl.'_'.strtolower($key);
		$chk_str = ($key === $selected)? 'checked': '';

		if($mode=='B') // theme-specific 
			$str .= '<label class="kt-radio" for="'.$ctrl_id.'"><input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.' '.$fn_str.' /> <span></span>'.$txt.'</label> ';
		else if($mode=='C') // theme-specific [PMC] // $txt = array('<txt>', '<css>')
		{
			list($txt, $css) = $txt;
			if($key==$selected) $css = $css.'-alt';
			$str .= '<label class="btn '.$css.'" for="'.$ctrl_id.'"><input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.' '.$fn_str.' style="display:none;" /> '.$txt.'</label> ';
		}
		else
			$str .= '<input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.' '.$fn_str.' /><label class="label0" for="'.$ctrl_id.'">'.$txt.'</label> ';
		// $str .= '<input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.' '.$fn_str.'><label class="label0" for="'.$ctrl_id.'">'.$txt.'</label>';
	}

	return $str;
}

function SetupCalendar($date_val, $txt_ctrl, $date_type='D', $clr_flag=true, $txt_flag=false)
{
	$btn_ctrl = 'btn'.substr($txt_ctrl, 3);
	$clr_ctrl = 'clr'.substr($txt_ctrl, 3);
	
	if($txt_flag)
	{
		$btn_ctrl = $txt_ctrl;
	}
	
	if($date_type=='DT') // datetime...
	{
		$format = '%d-%m-%Y %H:%M:00';
		$showtime = 'true';
		$css = 'datetime';
	}
	else
	{
		$format = '%d-%m-%Y';
		$showtime = 'false';
		$css = 'date';
	}
	
	$str = '';	
	$str .= '<input type="text" name="'.$txt_ctrl.'" id="'.$txt_ctrl.'" value="'.$date_val.'" class="'.$css.' box" readonly />';
	
	if(!$txt_flag)
		$str .= '<input name="'.$btn_ctrl.'" type="button" id="'.$btn_ctrl.'" value="..." class="date box">';
	
	$str .= '<script type="text/javascript">';
	$str .= 'Calendar.setup({inputField:"'.$txt_ctrl.'",ifFormat:"'.$format.'",showsTime:'.$showtime.',button:"'.$btn_ctrl.'",singleClick:true,step:2});';
	$str .= '</script>';
	
	if($clr_flag && !$txt_flag)
		$str .= '<input type="button" name="'.$clr_ctrl.'" id="'.$clr_ctrl.'" value="!" class="date box" onClick="this.form.'.$txt_ctrl.'.value=\'\';">';

	return $str;
}

function ParseID($id)
{
	return (is_numeric($id) && !empty($id))? $id: '0';
}

function FillRadioData($selected, $ctrl, $q, $comp='Y', $fn_str="")
{
	$str = '';

	$xtra_arr = array();
	if($comp<>'y'&&$comp<>'Y') 
	{
//		if($comp=='0')
			$xtra_arr['0'] = 'NA';
	}

	foreach($xtra_arr as $key=>$txt)
	{
		$ctrl_id = $ctrl.'_'.strtolower($key);
		$chk_str = ($key == $selected)? 'checked': '';
		$str .= '<input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.' '.$fn_str.'><label class="label0" for="'.$ctrl_id.'">'.$txt.'</label>';
	}
	
	$r = sql_query($q, 'COM.1573');

	while(list($key,$txt)=sql_fetch_row($r))
	{
		$ctrl_id = $ctrl.'_'.strtolower($key);
		$chk_str = ($key == $selected)? 'checked': '';
		$str .= '<input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.' '.$fn_str.'><label class="label0" for="'.$ctrl_id.'">'.$txt.'</label>';
	}

	return $str;
}

function empty_date($dt)
{
	$dt = trim($dt);
	return (empty($dt) || $dt=='0000-00-00' || $dt=='0000-00-00 00:00:00')? true: false;
}

function SetCode($x_name, $mode='A', $len=3)
{
	$x_code = '';
	$x_name = trim($x_name);
	
	if($mode=='B') // acronym
	{
		$arr = $x_name.split(' ');
		for($i=0; ($i < count($arr) && $i < $len); $i++)
			$x_code .= substr($arr[$i], 0, 1);
	}
	else 
	{
		$x_name_len = strlen($x_name);
	
		if($x_name_len > 0)
			$x_code = ($x_name_len > $len)? $x_name.substr(0, $len): $x_name;
	}

	return strtoupper($x_code);
}

function CHK_ARR2Str($chk_arr)
{
	$str = '';
	
	if(count($chk_arr))
	{
		foreach($chk_arr as $x_str=>$x_count)
			$str .= ', '.$x_str;
		
		$str = substr($str, 2);
	}
	
	return $str;
}

function FillRadiosYN($is_selected, $ctrl, $yes_str='Yes', $no_str='No', $width=90, $fn_str='')
{
	$chk_str = ($is_selected)? 'checked': '';

	$str = '<div class="onoffswitch" style="width:'.$width.'px;">';
	$str .= '<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="myonoffswitch" '.$chk_str.'>';
	$str .= '<label class="onoffswitch-label" for="myonoffswitch">';
	$str .= '<div class="onoffswitch-inner"><div class="onoffswitch-active">'.$yes_str.'</div><div class="onoffswitch-inactive">'.$no_str.'</div></div>';
	$str .= '<div class="onoffswitch-switch" style="right:'.($width-32).'px;"></div>';
	$str .= '</label>';
	$str .= '</div>';

	return $str;
}

function GetPriorityImg($priority)
{
	global $PRIORITY_ARR;
	if(!isset($PRIORITY_ARR[$priority])) $priority = '4';
	return '<img src="./images/icons/priority'.$priority.'.png" align="absmiddle" title="'.$PRIORITY_ARR[$priority].'" />';
}

function FillTime($selected, $ctr, $comp='n', $fn="", $class="", $mode="12") //fill the values from an array
{
	$str = "<select name='$ctr' id='$ctr' class='$class' $fn>"; //  

	if(strtolower($comp)!='y')
		$str .= "<option value='00:00:00' selected>hh:mm</option>\n";
	
	if($mode=="24")
	{
		for($i=0; $i <24; $i++)
		{
			$hh = ($i < 10)? '0'.$i: $i;
			
			for($j=0; $j < 60; $j=$j+30)
			{
				$mm = ($j < 10)? '0'.$j: $j;
				
				$var = $hh . ':' . $mm;
				$select_str = ($selected==$var)? "selected": "";
				$str .= '<option value="'.$var.':00" '.$select_str.'>'.$var.'</option>';
			}
		}
	}
	else
	{
		for($a=5; $a <= 22; $a++)
		{
			$suffix = ($a >= 12)? 'pm': 'am';			
			$i = ($a > 12)? $a - 12: $a;			
			$hh = ($i < 10)? '0'.$i: $i;
			$hhx = ($a < 10)? '0'.$a: $a;
			
			for($j=0; $j < 60; $j=$j+30)
			{
				$mm = ($j < 10)? '0'.$j: $j;
				
				$var = $hh . ':' . $mm;
				$varx = $hhx . ':' . $mm.':00';
				$select_str = ($selected==$varx)? "selected": "";
				// $str .= "<option value='$var' $select_str>$var $suffix</option>";
				$str .= '<option value="'.$varx.'" '.$select_str.'>'.$var.' '.$suffix.'</option>';
			}
		}
	}

	$str .= "</select>";
	return $str;
}

function FillCheckboxList($selected_arr, $ctrl, $value_arr, $mode='1')
{
	$str = '';

	foreach($value_arr as $key=>$txt)
	{
		$key = strval($key);
		$ctrl_id = str_replace('[]', '', $ctrl).'_'.strtolower($key);
		
		if($mode == '2')
			$chk_str = (in_array($key, $selected_arr))? 'checked': ''; // $chk_str = ($key == $selected)? 'checked': '';
		else
			$chk_str = (isset($selected_arr[$key]))? 'checked': '';
			
		//$str .= '<input type="checkbox" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.'> <label for="'.$ctrl_id.'">'.$txt.'</label>&nbsp;&nbsp;';
		$str .='<label class="kt-checkbox kt-checkbox--brand">
					<input type="checkbox" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" '.$chk_str.'>'.$txt.'
					<span></span>
				</label>';
	}

	return $str;
}

function NotFoundRow($colspan=1, $msg='')
{
	$colspan_str = ($colspan>1)? ' colspan="'.$colspan.'"': '';
	return '<tr><td '.$colspan_str.'>No Records Found...</td></tr>';
}

function PrintRow($arr, $width, $opt_pad_str=' ', $newline_flag=true)
{
	$str = '';
	foreach($width as $i=>$w)
	{
		$space = $data = '';
		$pad_str = $opt_pad_str;
		$pad_type = STR_PAD_RIGHT;
		
		if(isset($arr[$i]))
		{
			if(is_array($arr[$i]))
			{
				$data = $arr[$i][0];
				
				if(isset($arr[$i][1]) && $arr[$i][1] == 'L') $pad_type = STR_PAD_LEFT;
				else if(isset($arr[$i][1]) && $arr[$i][1] == 'C') $pad_type = STR_PAD_BOTH;
				if(isset($arr[$i][2])) $pad_str = $arr[$i][2];
				if(isset($arr[$i][3])) $space = ' ';
			}
			else
				$data = $arr[$i];
		}
				
		$str .= $space . str_pad($data, $w, $pad_str, $pad_type);
	}
	
	if($newline_flag)
		$str .= NEWLINE;
	
	return $str;
}

function GetAnniversaryDt($x_dt)
{
	return (!empty($x_dt) && $x_dt!='0000-00-00')? date('M d', strtotime($x_dt)): '';	
}

function FillCheckboxGrid($div_id, $selected_arr, $ctrl_name, $data_arr)
{
	$str = '<div id="'.$div_id.'" style="background-color:#ffffff;border:1px solid #000000;position:absolute;height:200px;overflow:scroll;display:none;">';

	foreach($data_arr as $key=>$value)
	{
		$ctrl_id = $ctrl_name.'_'.$key;
		$_checked = (in_array($key, $selected_arr))? 'checked': '';
		$str .= '<span class="search_ctrl" style="width:200px;">';
		$str .= '<input type="checkbox" name="'.$ctrl_name.'[]" id="'.$ctrl_id.'" value="'.$key.'" '.$_checked.'/>';
		$str .= '<label for="'.$ctrl_id.'">'.$value.'</label></span> ';
	}
	$str .= '</div>';
	
	return $str;	
}

function SetBalanceSuffix($bal_amt, $acc_type)
{
	global $ACCTYPE_PERSONAL, $ACCTYPE_ASSETS, $ACCTYPE_PROFIT_LOSS;

	if($acc_type==$ACCTYPE_PERSONAL) // || $acc_type!=$ACCTYPE_PERSONAL)
		return (floatval($bal_amt)>=0)? 'Cr': 'Dr';
	else
		return (floatval($bal_amt)>=0)? 'Dr': 'Cr';
}

function SetStatementPrefix($trans_type)
{
	global $ACCT_TRANSTYPE_DEBIT, $ACCT_TRANSTYPE_CREDIT;
	return ($trans_type==$ACCT_TRANSTYPE_DEBIT)? 'To': 'By';
}

function GetFinancialYearStart($dmy_flag=false, $this_month=false, $this_year=false)
{
	if(!$this_month) $this_month = THIS_MONTH; 
	if(!$this_year) $this_year = THIS_YEAR;

	$yr = '2012'; // (floatval($this_month) > 4)? $this_year: ($this_year-1);
	return ($dmy_flag)? '01-04-'.$yr: $yr.'-04-01';
}

function ParseStringForXML($val)
{
	$invalid_char_arr = array('%E2%80%99', '%E2%80%93', '%E2%80%A6');
	
	$val = trim($val);
	$val = strip_tags($val);								// remove html tags
	$val = urlencode($val);									// encode (makes it easier to find & replace chars)
	$val = str_replace($invalid_char_arr, '%27', $val);		// replace invalid chars
	$val = htmlentities(urldecode($val));					// decode back to txt and then handle special chars
	
	return $val;
}

function EncodeParam($param)
{
	$rand = rand();
	$crypt_str = md5($rand);
	
	$len = strlen($param);
	$a = substr($crypt_str, 0, 1);
	$start = hexdec($a);
	
	$a = substr($crypt_str, 0, $start + 1);
	$b = substr($crypt_str, ($start + 1 + $len + 1));	
	$x =  $a . $len . $param . $b;
	
	return $x;	
}

function DecodeParam($crypt_param)
{
	$a = substr($crypt_param, 0, 1);
	$start = hexdec($a);
	$len = substr($crypt_param, $start + 1, 1);
			
	$param = substr($crypt_param, ($start + 1 + 1), $len);
	return $param;
}

function FirstDateOfMonth($date) // as Y-m-d
{
	list($y, $m, $d) = explode('-',$date);
	return $y.'-'.$m.'-01';
}

function MonthDiff($date1, $date2)
{
	list($y1, $m1, $d1) = explode('-', $date1);		
	list($y2, $m2, $d2) = explode('-', $date2);	

	return (($y2 - $y1) * 12) + ($m2 - $m1) + 1;
}

function EnsureReportStartDate($dfrom, $time_flag=false, $dmy_flag=true)
{
	if($dmy_flag) $dfrom = ConvertFromDMYToYMD($dfrom, $time_flag);
	$start_date = ($time_flag)? START_DATE.' 00:00:00': START_DATE;
	if($dfrom < $start_date) $dfrom = $start_date;
	return ($dmy_flag)? ConvertFromYMDToDMY($dfrom, $time_flag): $dfrom;
}

function MultiSort($a, $b)
{
	$args = explode('~',USORT_ORDER);

	$i = 0; 
	$c = count($args); 
	$cmp = 0; 
	while($cmp == 0 && $i < $c) 
	{
		list($key, $is_asc) = explode(':', $args[$i]);

		$cmp = ($is_asc)? strcmp($a[$key], $b[$key]): strcmp($b[$key], $a[$key]); 
		$i++; 
	} 
	
	return $cmp;
}

function GetFirstDayOfWeek($date, $is_ymd=true)
{
	$today_dayno = date("w", strtotime($date)); // wht day is it?
	$format = ($is_ymd)? 'Y-m-d': 'd-m-Y';
	return DateTimeAdd($date, (WEEK_START_DAY - $today_dayno), 0, 0, 0, 0, 0, $format); // get the 1st day of the given wk, adjust for offset
}

function GetQtrFromMonth($m=THIS_MONTH) // StartDateX
{
	$mn = $m - QTR_MONTH_OFFSET;
	$mn = AdjustMonthValues($mn);
	return ceil($mn / 3);
}

function AdjustMonthValues($mn)
{
	if($mn < 0) $mn = 12 + $mn + 1;
	elseif($mn==0) $mn = 12;
	elseif($mn > 12) $mn = $mn % 12;

	return $mn;
}

function SummarizeDataArr($arr)
{
	foreach($arr as $ref=>$A)
		echo $ref.': '.array_sum($A).'<br />';
}

function ListDataArr($arr)
{
	foreach($arr as $ref=>$A)
		foreach($A as $b_id=>$b_val)
			if($b_val != 0)
				echo $ref.': '.$b_id.' = '.$b_val.'<br />';
}

function ListCalcDataArrByBatch($arr)

{
	$a = array();
	
	foreach($arr as $ref=>$A)
		foreach($A as $b_id=>$b_val)
		{
			if(!isset($a[$b_id])) $a[$b_id] = 0;
			
			if($b_val != 0)
				$a[$b_id] += $b_val;
		}
		
	foreach($a as $id=>$val)
		if($val!=0)
			echo $id.': '.$val.'<br />';

}

function IsDate($date, $is_dmy=false)
{
	$x = false;
	
	$date = trim($date);
	if(!empty($date) && strpos($date,'-'))
	{
		$d = explode('-', $date);
		
		if(count($d)==3)
			if((!$is_dmy && checkdate($d[1], $d[2], $d[0])) || checkdate($d[1], $d[0], $d[2]))
				$x = true;
	}
	
	return $x;
}

function JustID(&$val, $default=0) // $mode: INTEGER/ REAL
{
	JustNumeric($val, 'INTEGER');
}

function JustNumeric(&$val, $mode='REAL', $default=0) // $mode: INTEGER/ REAL
{
	$val = trim($val);
	$val = ($mode=='INTEGER')? intval($val): floatval($val);
	if(!is_numeric($val)) $val = $default;
}

function FormatDateForIMS($date_val)
{
	if(!empty($date_val))
	{
		$dt = date("Y-m-d", strtotime($date_val));
		$y1 = date("Y", strtotime($date_val));
		$y2 = date("Y");
		$d = DateDiff($dt, TODAY);
		
		if($d)
		{
			$date_format_str = "M j";
			
			if($y1<$y2)
				$date_format_str .= ", Y";
		}	
		else	
			$date_format_str = "H:i";
		
		return date($date_format_str, strtotime($date_val));	
	}
	else
		return '-NA-';
}

function FormatDateForIMS2($date_val)
{
	$dt = date("Y-m-d", strtotime($date_val));
	$y1 = date("Y", strtotime($date_val));
	$y2 = date("Y");
	$d = DateDiff($dt, TODAY);
	
	if($d)
	{
		$date_format_str = "M j";
		
		if($y1<$y2)
			$date_format_str .= ", Y";

		$date_format_str .= " H:i a";
	}	
	else	
		$date_format_str = "H:i a";
	
	return date($date_format_str, strtotime($date_val));	
}

function MustString($val)
{
	return (trim($val)=='')? 1: 0;
}

function MustID($val)
{
	JustID($val);
	return ($val<1)? 1: 0;
}

function MustNumeric($val, $mode='REAL', $min_value=0, $max_value=0)
{
	JustNumberic($val, $mode);
	return ($val<$min_value || $val>$max_value)? 1: 0;
}

function EnsureDateTimeDuration(&$dtstart, &$dtend, $min_diff=30) // min_diff is expressed in minutes
{
	$start = strtotime($dtstart);
	$end = strtotime($dtend);
	
	$diff = (strtotime($dtend) - strtotime($dtstart))/ 60;

	if($diff < $min_diff)
		$dtend = DateTimeAdd($dtstart, 0, 0, 0, 0, $min_diff, 0);
}

function GetPageHeader($page_orientation='P', $page_prefix=false)
{
	global $is_pdf;
	
	if($is_pdf)
	{
		if($page_prefix) $page_orientation .= '.'.$page_prefix;
		return '[PAGE_START]['.$page_orientation.']';
	}

	return '';// <div align="center">&nbsp;</div>';
}

function CalcSQMetersToSQFeet($val)
{
	return $val * 10.76391;
}

function IsValidFile($file_type, $extension, $type, $size=false, $max_file_size=false)
{
	global $IMG_TYPE, $DOC_TYPE, $IMG_FILE_TYPE, $DOC_FILE_TYPE;

	$str = false;

	if($type=='P')
	{
		if(in_array($extension,$IMG_TYPE))
			$str = true;
	}
	elseif($type=='D')
	{
		if(in_array($extension,$DOC_TYPE))
			$str = true;
	}

	return $str;
}

function GenerateDayDropDown($ctrl,$sDate='',$fn='')
{
	$str = '<select class="from-day inputbox" name="'.$ctrl.'" id="'.$ctrl.'"'.$fn.'>';
	for($i='1';$i<=31;$i++)
	{
		$j = str_pad($i,'2','0',STR_PAD_LEFT);
		$selected = ($sDate==$j)?' selected="true"':'';
		$str .= '<option value="'.$j.'"'.$selected.'> '.$i.' </option>';
	}	
	$str .= '</select>';
	
	return $str;
}

function GenerateMonthDropDown($ctrl,$sDate='',$fn='')
{
	$mLeft = 12 - CURRENT_MONTH;
	$mGenerate = 24 +  $mLeft;
	$str = '<select class="from-month inputbox" name="'.$ctrl.'" id="'.$ctrl.'"'.$fn.'>';
	for($i='0';$i<=$mGenerate;$i++)
	{
		$date = DateTimeAdd(TODAY, 0, $i, 0, 0, 0, 'Y-m-d');
		$value = date("Y", strtotime($date)).'-'.date("m", strtotime($date));
		$name = date("F", strtotime($date)).'&nbsp;'.date("Y", strtotime($date));

		$selected = ($sDate==$value)?' selected="true"':'';

		$str .= '<option value="'.$value.'"'.$selected.'> '.$name.' </option>';
	}	
	$str .= '</select>';
	
	return $str;
}

function FillMultiCombo($selected, $ctr, $type, $comp, $values, $fn="", $class="box", $combo_type="KEY_VALUE") //fill the values from an array
{
	$display = ($type<>"COMBO")? "size=10": "";

	$str = "<select name='".$ctr."[]' id='$ctr' multiple='multiple' class='$class' $display $fn>"; //  

	if(($comp<>"y" )&&( $comp<>"Y") )
	{
		if($comp=='0')
			$str .= "<option value='0' selected> - select - </option>\n";
		elseif($comp=='1')
			$str .= "<option value='0' selected> - main category - </option>\n";
		elseif($comp=='2')
			$str .= "<option value='0' selected>MM</option>\n";
		else
			$str .= "";
	}
	
	if($combo_type == "KEY_VALUE")
	{
		foreach($values as $key_val=>$var)
		{
			$select_str = (isset($selected[$key_val]) && $selected[$key_val]==$key_val)? "selected": "";
			$str .= "<option value='$key_val' $select_str> $var</option>";
		}
	}
	elseif($combo_type == "KEY_IS_VALUE")
	{
		foreach($values as $var)
		{
			$select_str = (isset($selected[$var]) && $selected[$var]==$var)? "selected": "";
			$str .= "<option value='$var' $select_str> $var</option>";
		}
	}
	elseif($combo_type == "SPLIT_FOR_KEY_VALUE")
	{
		foreach($values as $var)
		{
			$v = explode("~", $var);
			$key = $v[0];
			$txt = $v[1];
			
			$select_str = (isset($selected[$key]) && $selected[$key]==$key)? "selected": "";
			$str .= "<option value='$key' $select_str> $txt</option>";
		}
	}

	$str .= "</select>";
	return $str;
}

function SuggestCode()
{
	$arr = array();
	
	$len = rand(10, 12);	
	
	// atleast 1 uppercase char
	$a_len = rand(1, $len-3);
	// echo 'a_len: '.$a_len.'<br>';
	
	for($i=0; $i<$a_len; $i++)
		$arr[$i] = chr(rand(65, 90));

	$ctr = $i;

	// atleast 1 lowercase char
	$b_len = rand(1, $len-2-$a_len);
	// echo 'b_len: '.$b_len.'<br>';

	for(;$i<($ctr+$b_len); $i++)
		$arr[$i] = chr(rand(97, 122));

	$ctr = $i;

	// atleast 1 number
	$c_len = rand(1, $len-1-$a_len-$b_len);
	// echo 'c_len: '.$c_len.'<br>';
	
	for(;$i<($ctr+$c_len); $i++)
		$arr[$i] = rand(0, 9);
	
	// DFA($arr);
	shuffle($arr);
	// DFA($arr);
	
	$str = '';	
	foreach($arr as $a)
		$str .= $a;
	
	return $str;
}

function GenerateCouponCode()
{
	$str = '';
	
	$code = SuggestCode();
	$code2 = GetXFromYID('select count(*) from disc_coupon where vCode="'.$code.'"');
	if(!empty($code2))
		GenerateCouponCode();
	else
		$str = $code;
		
	return $str;
}

function GetSEO($name,$seo_title,$seo_keywords,$seo_desc)
{
	$str = $SEO_Title = $SEO_Keyword = $SEO_Desc = '';

	if($name=='' && $seo_title=='') $title = ' PIAL ';
	else $title = ' PIAL: ';
		
	/*$q_s = 'select vSEOTitle, vSEOKeywords, vSEODesc from settings';
	$r_s = sql_query($q_s,'GBS_MS.4098');
	list($seotitle,$seokeywords,$seodesc) = sql_fetch_row($r_s);*/
	
	$SEO_Title = ($seo_title!='')?$title.$seo_title:$title.$name;
	$SEO_Keyword = ($seo_keywords!='')?$seo_keywords:$seokeywords;
	$SEO_Desc =  ($seo_desc!='')?$seo_desc:$seodesc;

	/*$str .= '<title>'.$SEO_Title.'</title>';
	$str .= '<meta name="keywords" content="'.$SEO_Keyword.'">';
	$str .= '<meta name="description" content="'.$SEO_Desc.'">';*/
	$str .= '<title>'.$SEO_Title.'</title>';
	$str .= '<meta name="keywords" content="'.$SEO_Keyword.'" />';
	$str .= '<meta name="description" content="'.$SEO_Desc.'" />';

	$str .= '<meta property="og:type" content="Website" />';
	$str .= '<meta property="og:title" content="'.$SEO_Title.'" />';
	$str .= '<meta property="og:url" content="" />';
	$str .= '<meta property="og:description" content="'.$SEO_Desc.'" />';
	$str .= '<meta name="twitter:card" content="summary" />';
	$str .= '<meta name="twitter:site" content=" " />';
	$str .= '<meta name="twitter:title" content="'.$SEO_Title.'"  /> ';
	$str .= '<meta name="twitter:description" content="'.$SEO_Desc.'" />';
	$str .= '<meta name="twitter:image" content=" " />';
	$str .= '<meta name="twitter:url" content="" />';

	return $str;	
}

function GetSEOFromTable($page_name,$pk_field,$pk_id,$table_name,$url)//page Tile, primary key, table name, url;
{
	$str = $SEO_Title = $SEO_Keyword = $SEO_Desc = $image = $image_str = '';
	$page_title = $page_name;

	if($page_name=='' && $seo_title=='') 
		$title = 'Premier Irrigation Adritec Private Limited ';
	else 
		$title = '';
		
	$q_s = 'select vSeoTitle, vSeoKeywords, vSeoDesc from '.$table_name.' where '.$pk_field.'='.$pk_id;
	$r_s = sql_query($q_s,'GBS_MS.2331');
	list($seotitle,$seokeywords,$seodesc) = sql_fetch_row($r_s);


	if($page_name == 'Product')
	{
		$image = GetXFromYID("select vPic from product_images where iProdID=".$pk_id." and cType='PROD' and iRank='1' limit 1");
		$image_str = PRODUCT_IMG_PATH.$image;
	}

	if($page_name == 'Category')
	{
		$parent = GetXFromYID("select iSID from category where iCatID=".$pk_id);
		$image = GetXFromYID("select vPic from solutions where iSID=".$parent);
		$image_str = SOLUTION_IMG_PATH.$image;
	}

	$name_field = 'vName';

	$page_title = GetXFromYID("select $name_field from $table_name where $pk_field=$pk_id");

	$SEO_Title = ($seotitle!='')?$seotitle:$page_title;
	$SEO_Keyword = ($seokeywords!='')?$seokeywords:"";
	$SEO_Desc =  ($seodesc!='')?$seodesc:"";

	/*$str .= '<title>'.$SEO_Title.'</title>';
	$str .= '<meta name="keywords" content="'.$SEO_Keyword.'">';
	$str .= '<meta name="description" content="'.$SEO_Desc.'">';*/
	$str .= '<title>'.$SEO_Title.'</title>'.NEWLINE;
	$str .= '<meta name="keywords" content="'.$SEO_Keyword.'" />'.NEWLINE;
	$str .= '<meta name="description" content="'.$SEO_Desc.'" />'.NEWLINE;

	$str .= '<script type="application/ld+json">
		{"@context": "https://schema.org", 
		"@type": "Website", 
		"image": "'.$image_str.'", 
		"starRating" :{"@type" : "Rating", "ratingValue" : " "}, 
		"priceRange" : " ", 
		"address":{"@type": "PostalAddress",
		"streetAddress": " ",
		"addressLocality": " ",
		"addressRegion": " ",
		"postalCode": " ", 
		"addressCountry": " "}, 
		"description": "'.$SEO_Desc.'", 
		"name": "", 
		"alternateName": " ", 
		"logo": " ", 
		"telephone": " ", 
		"email": " ", 
		"url": "'.$url.'",}, 
		"hasMap": ""}, 
		"potentialAction":{"@type":"ReserveAction",
		 "target":{"@type":"EntryPoint", "urlTemplate":" ", 
		 "http://schema.org/IOSPlatform","https://schema.org/AndroidPlatform"]}, 
		 "result":{"@type":"LodgingReservation", "name":"Book Now"}}}
	</script>';


	$str .= '<meta property="og:type" content="Website" />'.NEWLINE;
	$str .= '<meta property="og:title" content="'.$SEO_Title.'" />'.NEWLINE;
	$str .= '<meta property="og:url" content="'.$url.'" />'.NEWLINE;
	$str .= '<meta property="og:description" content="'.$SEO_Desc.'" />'.NEWLINE;
	$str .= '<meta property="og:image" content="'.$image_str.'">'.NEWLINE;
	$str .= '<meta name="twitter:card" content="summary" />'.NEWLINE;
	$str .= '<meta name="twitter:site" content="PIAL" />'.NEWLINE;
	$str .= '<meta name="twitter:title" content="'.$SEO_Title.'"  /> '.NEWLINE;
	$str .= '<meta name="twitter:description" content="'.$SEO_Desc.'" />'.NEWLINE;
	$str .= '<meta name="twitter:url" content="'.$url.'" />'.NEWLINE;
	$str .= '<link rel="canonical" href="'.$url.'" />'.NEWLINE;
	$str .= '<meta name="twitter:image" content="'.$image_str.'">'.NEWLINE;

	return $str;	
}

function chop_words($str, $words = 20, $limit = 0, $suffix = ' ...')
{
    //string  $str --The input string
    //$words  The number of words to return, default 20, 0 to skip
    //$limit  Maximum length of the returned string 
     //string  $suffix  The string to append to the input if shortened.

    if($limit) $limit -= strlen($suffix);
       
    for ($i = 0, $ix = 0; $i < $words; $i++)
        if (($is = strpos($str, ' ', $ix)) !== false)
        {
            if ($limit && $is + 1 > $limit)
                break;

            $ix = $is + 1;        
        }
        else
            return $str;

    return substr($str, 0, $ix) . $suffix;
}

function FillRadios2($selected, $ctrl, $value_arr, $fn_str='')
{

	$str = '';

	foreach($value_arr as $key=>$txt)
	{
		$ctrl_id = $ctrl.'_'.strtolower($key);
		$chk_str = ($key === $selected)? 'checked': '';
		
		$str .= '<div class="md-radio">';
		$str .= '<input type="radio" name="'.$ctrl.'" id="'.$ctrl_id.'" value="'.$key.'" class="md-radiobtn" '.$chk_str.' '.$fn_str.' /><label for="'.$ctrl_id.'"> <span></span> <span class="check"></span> <span class="box"></span>'.$txt.'</label>';
		$str .= '</div>';
	}

	return $str;
}

function GetAccessCountry()
{
	$str = '';
	
	$ip = $_SERVER['REMOTE_ADDR']; // the IP address to query
	$query = @unserialize(file_get_contents('http://ip-api.com/php/'.$ip));
	if($query && $query['status'] == 'success')
	{
		$str = $query['countryCode'];
		if(isset($query['country']))
			$str .= '~'.$query['country'];
		if(isset($query['city']))
			$str .= '~'.$query['city'];
		if(isset($query['regionName']))
			$str .= '~'.$query['regionName'];
	}
	
	return $str;
}

function GetBreadCrumb($id)
{
	$str = '';
	
	$q = 'select vName, iParentID from content_cat where iCCatID='.$id;
	$r = sql_query($q,'GBC.3676');
	if(sql_num_rows($r))
	{
		list($cNAME,$cPID) = sql_fetch_row($r);

		if(!empty($cPID))
			$str = GetBreadCrumb($cPID);
	
    	$str .= '<li>'.$cNAME.'</li>';
   	 	$str .= '<li>&#xbb;</li>';
	}

	return $str;
}

function GetGUSlider()
{
	$str = '';
	
	$q = 'select iSlideID, vTitle, cTitleDisp, vPic, vPicMobile, vLink, cDisplaySpecificPeriod, dFrom, dTo from slideshow where cStatus="A" order by iRank';
	$r = sql_query($q,'GGUS.3701');
	if(sql_num_rows($r))
	{
		$str .= '<div class="slider-block">';
		$str .= '<div id="owl-demo" class="owl-carousel">';
		
		while(list($_id,$_title,$_titledisp,$_pic,$_mobilepic,$_link,$_display,$_from,$_to) = sql_fetch_row($r))
		{
			if(IsExistFile($_pic,SLIDESHOW_UPLOAD))
			{
				$SHOW = 'Y';
				if($_display=='Y')
				{
					$SHOW = 'N';
					if(TODAY>=$_from && TODAY<=$_to)
						$SHOW = 'Y';
				}
			
				if($SHOW=='Y')
				{			
					$str .= '<div class="item">';
					$str .= '<div class="textoverlay">';
					if($_titledisp=='Y')
						$str .= '<p>'.$_title.'</p>';
					$str .= '</div>';
					$str .= '<a href="'.$_link.'" target="_blank"><img src="'.SLIDESHOW_PATH.$_pic.'" class="desktop-banner"></a>';
					$str .= '<a href="'.$_link.'" target="_blank"><img src="'.SLIDESHOW_PATH.$_mobilepic.'" class="mobile-banner"></a>';
					$str .= '<div class="mobile_block">';
					$str .= '<p>'.$_title.'</p>';
					$str .= '</div>';
					$str .= '</div>';
				}
			}
		}
		
		$str .= '</div>';
		$str .= '</div>';
	}
	
	return $str;
}

function GetGUSlider2()
{
	$str = '';
	
	$q = 'select iHSliderID, vHeading, vTitle, vText, vPic, vLink from home_slider2 where cStatus="A" order by iRank';
	$r = sql_query($q,'GGUS2.3747');
	if(sql_num_rows($r))
	{
		$str .= '<div class="home1_left">';
		$str .= '<div class="slider-block">';
		$str .= '<div id="owl-demo1" class="owl-carousel">';
		
		while(list($_id,$_heading,$_title,$_text,$_pic,$_link) = sql_fetch_row($r))
		{
			$str .= '<div class="item">';
			$str .= '<h3>'.$_heading.'</h3>';
			$str .= '<div class="spacer20"></div>';
			
			if(IsExistFile($_pic,SLIDESHOW2_UPLOAD))
				$str .= '<div class="il1"> <img src="'.SLIDESHOW2_PATH.$_pic.'" alt="" title="'.$_title.'"> </div>';
			$str .= '<div class="ir1">';
			$str .= '<h4>'.htmlspecialchars_decode($_title).'</h4>';
			$str .= '<p class="red">'.$_text.'</p>';
			$str .= '<div class="spacer20"></div>';
			
			if(!empty($_link))
			{
				$str .= '<div class="btn-class"> <a href="'.$_link.'" target="_blank">';
				$str .= '<button class="know-more">Know More</button>';
				$str .= '</a> </div>';
			}
			
			$str .= '</div>';
			$str .= '</div>';
		}
		
		$str .= '</div>';
		$str .= '</div>';
		$str .= '</div>';
 	}
	
	return $str;
}

function GetHomePocket()
{
	$str = '';
	
	$q = 'select iHPID, vTitle, vContent, vPic, vLink, vViewAllLink, cDisplaySpecificPeriod, dFrom, dTo from home_pockets where cStatus="A" order by iRank';
	$r = sql_query($q,'GHP.3787');
	if(sql_num_rows($r))
	{
		$str .= '<div class="home2">';

		while(list($_id,$_title,$_content,$_pic,$_link,$_viewalllink,$_display,$_from,$_to) = sql_fetch_row($r))
		{
			$SHOW = 'Y';
			if($_display=='Y')
			{
				$SHOW = 'N';
				if(TODAY>=$_from && TODAY<=$_to)
					$SHOW = 'Y';
			}
		
			if($SHOW=='Y')
			{			
				$href = '';
				if(!empty($_link))
					$href = '  href="'.$_link.'" target="_blank"';
			
				$str .= '<div class="col4">';
				$str .= '<div class="col4_in">';
				if(!empty($_title))
					$str .= '<h3><a style="cursor:pointer;"'.$href.'>'.$_title.'</a></h3>';
				if(IsExistFile($_pic,POCKET_UPLOAD))
					$str .= '<a style="cursor:pointer;"'.$href.'><img src="'.POCKET_PATH.$_pic.'" alt="'.$_title.'"></a>';
	
				$str .= '<div class="news_details">'.htmlspecialchars_decode($_content).'</div>';
				if(!empty($_viewalllink))
					$str .= '<a href="'.$_viewalllink.'" target="blank"><button class="view">View All</button></a>';
				$str .= '<div class="clearfix"></div>';
				$str .= '</div>';
				$str .= '</div>';
			}
		}
  		
		$str .= '<div class="clearfix"></div>';
		$str .= '</div>';
	}
	
	return $str;
}

function GetParentURLDetails($table, $pk, $id)
{
	$str = '';
	
	$q = 'select vUrlName from '.$table.' where '.$pk.'='.$id;
	$r = sql_query($q,'GPURLD.3480');
	if(sql_num_rows($r))
	{
		list($url,$pid) = sql_fetch_row($r);
		// if(!empty($pid))
		// 	$str .= GetParentURLDetails($pid);
			
		$str .= $url.'/';
	}
	
	return $str;
}

function FillMenuCombo($selected, $ctr, $type, $comp, $values, $fn="", $class="form-control", $combo_type="KEY_VALUE",$LEVEL=0) //fill the values from an array
{
	$display = ($type<>"COMBO" && $type<>"COMBO2")? "size=10": "";

	$str = "<select name='$ctr' id='$ctr' class='$class' $display $fn>"; //  

	if(($comp<>"y" )&&( $comp<>"Y") )
	{
		if($comp=='0')
			$str .= "<option value='0' selected> - select - </option>\n";
		elseif($comp=='1')
			$str .= "<option value='0' selected> - main category - </option>\n";
		elseif($comp=='2')
			$str .= "<option value='0' selected>MM</option>\n";
		elseif($comp=='-1')
			$str .= "<option value='-1' selected> - select - </option>\n";
		elseif($comp=='-2')
			$str .= "<option value='0' selected> - Choose Subject - </option>\n";
		elseif($comp=='3')
			$str .= "<option value='0' selected> Login Type </option>\n";
		else
			$str .= "<option value='0' selected> - select - </option>\n";
	}
	
	$k = '1';
	foreach($values as $C) 
	{			
		$var = $C['NAME'];
		$key_val = $C['ID'];
		$select_str = ($selected==$key_val)? "selected='selected'": "";

		if($C['LEVEL']=='1') $css = 'class="level1"';
		elseif($C['LEVEL']=='2') $css = 'class="level2"';
		elseif($C['LEVEL']=='3') $css = 'class="level3"';
		elseif($C['LEVEL']=='4') $css = 'class="level4"';
		else $css = '';


		$str .= "<option $css value='$key_val' $select_str>".$C['SPACE']."$var</option>";
	}
	
	if($k!=1)
		$str .= '</optgroup>';
	
	$str .= "</select>";
	return $str;
}

function GetURL($_id,$_pid,$_url,$type)
{
	global $MENU_STATIC_URL;

	$str = $pURL = '';
	if(!empty($_pid))
	{
		if($type=='CAT' || $type=='ART')
			$pURL = GetParentURLDetails($_pid);
	}
	
	if(URL_REWRITTING=='ON')
		$str = SITE_ADDRESS.$pURL.$_url.'.html';
	else
		$str = SITE_ADDRESS.$MENU_STATIC_URL[$type].$_id;

	return $str;
}

function GetWebsiteParentURLDetails($id)
{
	$str = '';
	
	$q = 'select vUrlName, iParentID from menu_manager where iMMID='.$id;
	$r = sql_query($q,'GPURLD.3480');
	if(sql_num_rows($r))
	{
		list($url,$pid) = sql_fetch_row($r);
		if(!empty($pid))
			$str .= GetWebsiteParentURLDetails($pid);
			
		$str .= $url.'/';
	}
	
	return $str;
}

function GetWebsiteTopURL($_id,$_pid,$_url,$type,$_refid,$pURL='')
{
	global $MENU_STATIC_URL;
	$str = $pURL = '';
	if(!empty($_pid) && empty($pURL))
		$pURL = GetWebsiteParentURLDetails($_pid);
	
	if(URL_REWRITTING=='ON')
		$str = SITE_ADDRESS.$pURL.$_url.'.html';
	else
		$str = SITE_ADDRESS.$MENU_STATIC_URL[$type].$_refid;

	return $str;
}

function GetParentURL($_id,$arr)
{
	$str = '';
	
	$_pid = $arr[$_id]['PID'];
	if(!empty($_pid))
		$str .= GetWebsiteParentURLDetails($_pid,$arr);
	
	$str .= $arr[$_id]['URLNAME'].'/';
	
	return $str;
}

function GetWebsiteBreadCrumb($id)
{
	$str = '';
	
	$q = 'select vAltName, vUrlName, iParentID, iRefID, cRefType, cModule, cIsLink, vLink from menu_manager where iMMID='.$id;
	$r = sql_query($q,'GBC.3676');
	if(sql_num_rows($r))
	{
		list($cNAME,$cURL,$cPID,$refID,$cRefType,$cModule,$isLink,$link) = sql_fetch_row($r);
		if(!empty($cPID))
			$str = GetWebsiteBreadCrumb($cPID);
		
		$aSTART = $aCLOSE = $href = '';
		if($isLink=='Y')
		{
			if(!empty($link))
				$href = $link;
			else
			{
				if($cModule=='CMS')
					$href = GetWebsiteURL($id,$cPID,$cURL,$cRefType,$refID);
				elseif($cModule=='NIL')
					$href = '';
				else
					$href = GetWebsiteURL($id,$cPID,$cURL,$cModule,$refID);
			}
		}

		if(!empty($href))
		{
			$aSTART = '<a href="'.$href.'">';
			$aCLOSE = '</a>';
		}

    	$str .= '<li>'.$aSTART.$cNAME.$aCLOSE.'</li>';
   	 	$str .= '<li>&#xbb;</li>';
	}

	return $str;
}

function GetMainParent($id)
{
	$str = '';

	$pID = GetXFromYID('select iParentID from menu_manager where iMMID='.$id);
	if(!empty($pID))
		$id = GetMainParent($pID);

	$str = $id;

	return $str;
}

function GetSlider()
{
	$str = '';
	
	$q = "select iSlideID, vTitle, cTitleDisp, vPic, vPicMobile, vLink, vDesc from slideshow where cStatus='A' order by iRank";
	$r = sql_query($q,"DEMPO_GEN.2795");
	if(sql_num_rows($r))
	{
		$str .= '<div class="slider-block">';
		$str .= '<div id="owl-demo1" class="owl-carousel">';
		
		while(list($_sid,$_stitle,$_stitledisp,$_spic,$_picmobile,$_slink,$s_desc) = sql_fetch_row($r))
		{
			if(IsExistFile($_spic,SLIDESHOW_UPLOAD))
			{
				$str .= '<div class="item">';
				$str .= '<div class="left_slider"> <img src="'.SLIDESHOW_PATH.$_spic.'" class="desktop-banner"> </div>';
				$str .= '<div class="right_slider">';
				$str .= '<div class="s_text">';
				if($_stitledisp=='Y')
					$str .= '<h2>'.$_stitle.'</h2>';
					
				$str .= '<p>'.$s_desc.'</p>';
				if(!empty($_slink))
				{
					$str .= '<div class="know_more"> <a href="'.$_slink.'">';
					$str .= '<button class="know_btn">Know More</button>';
					$str .= '</a></div>';
				}
				$str .= ' <div class="clearfix"></div>';
				$str .= '</div>';
				$str .= '</div>';
				$str .= '<div class="slider-overlay"></div>';
				$str .= '</div>';
			}
		}
		$str .= '</div>';
		$str .= '<div class="r_content"></div>';
		$str .= '</div>';
	}
	
	return $str;
}


function GetChairmanMessage()
{
	$str = '';
	$_cq = "select iMsgID, vContent from chairman_msg where dDate=(select max(dDate) from chairman_msg) and cStatus='A' order by iRank";
	$_cr = sql_query($_cq,"DEMPO_GEN.2833");
	if(sql_num_rows($_cr))
	{
		list($_mid,$_mcontent) = sql_fetch_row($_cr);
		
		$str .= '<div class="col-lg-5 col-md-5 col-sm-11 col-xs-11 rspacing">';
		$str .= '<h3><i>Chairman'."'".'s Message</i></h3>';
		$str .= '<div class="spacer20"></div>';
		$str .= '<div class="chairman">';
		$str .= '<p>'.substr(htmlspecialchars_decode($_mcontent),0,500).'....'.'';
		$str .= '<a href="dempo_sports_club_chairmans_msg.php"><span class="read_label">Read More</span></a></p>';
		$str .= '<div class="cream-block">';
		$str .= '<div class="c_addr">';
		$str .= '<h4>Shrinivas V. Dempo</h4>';
		$str .= '<h5>Director & CEO, Dempo Group</h5>';
		$str .= '</div>';
		$str .= '<div class="c_pic"><img src="images/dir.jpg" alt=""> </div>';
		$str .= '</div>';
		$str .= '</div>';
		$str .= '</div>';
	}
	
	return $str;
}

function GetTechnicalSpeaks()
{
	$str = '';
	$_tq = "select iSpeakID, vTitle, vContent, dDate from director_speak where cStatus='A' order by dDate desc LIMIT 1";
	$_tr = sql_query($_tq,"DEMPO.2863");
	if(sql_num_rows($_tr))
	{
		$str .= '<div class="col-lg-5 col-md-5 col-sm-11 col-xs-11">';
		$str .= '<h3><i>Technical Director Speaks </i></h3>';
		$str .= '<ul class="bullet">';
		$count = 1;
		
		while(list($_tid,$_ttitle,$_tcontent,$_tdate) = sql_fetch_row($_tr))
		{
		//	if($count==1)
		//	{
				$str .= '<li><a href="dempo_sports_club_technical_director.php?id='.$_tid.'">'.$_ttitle.'</a> <br>';
				$str .= '<span class="date">'.FormatDate($_tdate,'B').'</span> <br>';
				$str .= '<p class="det_info">'.substr(htmlspecialchars_decode($_tcontent),0,250).'...'.'';
				$str .= '<a href="dempo_sports_club_technical_director.php" class="read_gold">Read more</a></p></li>';
		/*	}
			else
			{
				$str .= '<li><a href="dempo_sports_club_technical_director.php?id='.$_tid.'">'.$_ttitle.'</a> <br>
          <span class="date">'.FormatDate($_tdate,'B').'</span></li>';
			}*/
			
			//$count++;
		}
	}
	$str .= '</ul>';
	$str .= '<div class="cream-block">';
	$str .= '<div class="c_addr">';
	$str .= '<h4>Karnagaran Naidoo</h4>';
	$str .= '<h5>Technical Director</h5>';
	$str .= '</div>';
	$str .= '<div class="c_pic"><img src="images/kn.png" alt=""> </div>';
	$str .= '</div>';
	$str .= '</div>';
	return $str;
}
function GetNewsUploads()
{
	$str = '';
	
	$_nq = "select iNewsID, vTitle, dDateNews, vDesc, vPic from news where dDateNews<='".TODAY."' and cStatus='A' order by dDateNews desc,iRank limit 3";
	$_nr = sql_query($_nq,"DEMPO_GEN.2896");
	if(sql_num_rows($_nr))
	{
		$str .= '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 align-to">';
		$str .= '<h3 class="white"><i>Latest News</i></h3>';
		$str .= '<div class="latest_news">';
		$str .= '<div class="v_scroll">';
		
		while(list($_nid,$_ntitle,$_ndatenews,$_ndesc,$_npic) = sql_fetch_row($_nr))
		{		
			$str .= '<div class="ln">';
			$str .= '<div class="col-md-5 col-sm-5 col-xs-5 inner-block">';
			
			if(IsExistFile($_npic,NEWS_UPLOAD))
				$str .= '<div class="news-img"><a href="'.SITE_ADDRESS.'dempo_sports_club_news_details.php?id='.$_nid.'"><img src="'.NEWS_PATH.$_npic.'" alt=""></a></div>';
			
		
			$str .= '<h6><a href="'.SITE_ADDRESS.'dempo_sports_club_news_details.php?id='.$_nid.'">'.htmlspecialchars_decode($_ntitle).'</a></h6>';
			$str .= '<p>'.substr(htmlspecialchars_decode($_ndesc),0,200).'....'.'</p>';
			$str .= '</div>';
			$str .= '<div class="clearfix"></div>';
			$str .= '</div>';
			//$str .= '<div class="clearfix"></div>';
		}
		
		$str .= '</div>';
        $str .= '<div class="clearfix"></div>';
		$str .= '</div>';
		$str .= '<div class="clearfix"></div>';
		$str .= '</div>';
	}
	return $str;
}
function GetPocket()
{
	$str = '';
	
	$_pq = "select iHPID, vTitle, vContent, vPic, vLink from home_pockets where cStatus='A' order by iRank";	
	$_pr = sql_query($_pq,"DEMPO_GEN.2936");
	if(sql_num_rows($_pr))
	{
		$str .= '<div id="owl-demo2" class="owl-carousel">';
		
		while(list($_pid,$_ptitle,$_pcontent,$_ppic,$_plink) = sql_fetch_row($_pr))
		{
			$str .= ' <div class="item">';
			
			if(IsExistFile($_ppic,POCKET_UPLOAD))
	        	$str .= '<div class="academy_left"> <img src="'.POCKET_PATH.$_ppic.'" alt=""> </div>';
			$str .= '<div class="academy_right">';
			$str .= '<h4><i>'.$_ptitle.'</i></h4>';
			$str .= '<p>'.substr(htmlspecialchars_decode($_pcontent),0,500).'...'.'</p>';
			$str .= '<div class="clearfix spacer20"></div>';
			if(!empty($_plink))
				$str .= '<button class="bttn acad_color"><a href="'.$_plink.'">Read more</a></button>';
			$str .= '</div>';
			$str .= '<div class="clearfix"></div>';
			$str .= '</div>';
		}
        $str .= '</div>';
	}
	return $str;
}

// MODIF20210211 --start
function GetParentCategoryDetails($id)
{
	$str = '';
	
	$q = 'select vName, vUrlName, iSID from category where iCatID='.$id;
	$r = sql_query($q,'');
	if(sql_num_rows($r))
	{
		list($name,$url,$pid) = sql_fetch_row($r);
		
		if(!empty($pid))
			$str .= GetParentSolutionDetails($pid);

		$str .= $url.'/';
	}
	
	return $str;
}

function GetParentSolutionDetails($id)
{
	$str = '';
	
	$q = 'select vName, vUrlName from solutions where iSID='.$id;
	$r = sql_query($q,'');
	if(sql_num_rows($r))
	{
		list($name,$url) = sql_fetch_row($r);

		$str = $url.'/';
	}
	
	return $str;
}

function GetSeoURL($_id,$_pid,$_url,$type)
{
	$str = $pURL = '';
	$suffix = "-irrigation-solutions";

	$_urlstr = $_url;

	if($type=="PROD") {
		if(!empty($_pid))
			$pURL = GetParentCategoryDetails($_pid);

		$suffix = "-irrigation-products";
	}
	else if($type=='CAT') {
		if(!empty($_pid))
			$pURL = GetParentSolutionDetails($_pid);
	}
	else if($type=='CROP') {
		$suffix = "-crop-manual";
	}
	else if($type=='APL') {
		$suffix = "-application-solutions";
	}

	$_urlstr .= $suffix;
	
	if(URL_REWRITTING=='ON')
		$str = SITE_ADDRESS.$pURL.$_urlstr.'-india.html';
	else
		$str = SITE_ADDRESS.$_urlstr.'-india.html';

	return $str;
}

function GetIDFromSeo($urlname, $pk, $table, $cond="")
{
	$id = "";

	$val_id = GetXFromYID("select $pk from $table where vUrlName='$urlname' $cond limit 1 ");

	if(is_numeric($val_id)) 
		$id = $val_id;
	else
		$id = 0;

	return $id;
}
// MODIF20210211 --end
?>