<?php
function IsUniqueEntry($id_fld, $id_val, $txt_fld, $txt_val, $tbl)
{
	$ret_val = '2';
	$curr_txt = (isset($id_val))? GetXFromYID("select $txt_fld from $tbl where $id_fld=$id_val"): "";
	
	if($txt_val!='' && $txt_val != $curr_txt) // no change in value, ignore
	{
		$q_str = (isset($id_val))? " and $id_fld!=$id_val": "";
		$chk = GetXFromYID("select count(*) from $tbl where $txt_fld='$txt_val' " . $q_str);

		$ret_val = ($chk)? '0': '1';
	}
	
	return $ret_val;
}

function FillYearArr()
{
	$arr = array();
	for($i=START_YEAR;$i<=THIS_YEAR;$i++)
		$arr[$i] = $i.'-'.($i+1);
	return $arr;
}

function ContactDetails($phone, $mobile, $email)
{	
	$arr = array();

	if($phone!='' || $mobile!='' || $email!='')
	{
		if(!empty($email))
			$arr['email'] = $email;

		if(!empty($mobile))
			$arr['mobile'] = $mobile;

		if(!empty($phone))
			$arr['phone'] = $phone;
	}

	return '&nbsp;'.implode(', ',$arr);
}

function GetDuration($dfrom, $dto)
{
	$str = '';
	
	if($dfrom!='')	$str .= $dfrom;	
	if($dfrom!='' && $dto!='')	$str .= ' to: ';	
	if($dto!='')	$str .= $dto;
	
	if($str=='')	$str = '&nbsp;';	
	return $str;
}

function GetUrlName($title)
{
	$URL_CHAR_ARR = array("%","/",".","#","?","*","!","@","&",":","|",";","+","=","<",">","^","~","'","\"",",","-","(",")","'",'"','\\');
	$rurl = trim($title);
	$rurl = str_replace($URL_CHAR_ARR,'',$title);
	$rurl = preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $rurl);
	$rurl = str_replace('   ',' ',$rurl);
	$rurl = str_replace('  ',' ',$rurl);
	$rurl = str_replace(' ','-',$rurl);
	$rurl = trim(strtolower($rurl));

	return $rurl;
}

function GenerateSpace($level, $symbol='&nbsp;&nbsp;')
{
	$space = '';
	
	for($i=0; $i < $level; $i++)
		$space .= $symbol;
		
	return $space;
}

function GetFirstOfMonth($date_ymd)
{
	list($y,$m,$d) = explode('-',$date_ymd);
	return $y.'-'.$m.'-01';
}

function GetLastOfMonth($date_ymd, $month_offset=0)
{
	$d = GetFirstOfMonth($date_ymd);
	return DateTimeAdd($d, -1, ($month_offset+1), 0, 0, 0, 0, $format="Y-m-d");
}

function SetStatusFlags($status)
{
	global $is_inactive, $is_active, $is_complete;
	
	if($status=='C')		$is_complete = true;
	else if($status=='A')	$is_active = true;
	else					$is_inactive = true;
} 

function GetWeekStart($dt)
{
	$curr_day = date('w', strtotime($dt));
	
	$curr_week_start_offset = ($curr_day != WEEK_START_DAY)? ($curr_day - WEEK_START_DAY): 0;
	return DateTimeAdd($dt, -$curr_week_start_offset, 0, 0, 0, 0, 0, 'Y-m-d');
}

function GetLevelStr($level, $char='&nbsp;')
{
	$str = '';
	
	for($i=1; $i < $level; $i++)
		$str .= $char;
		
	return $str;
}

function GetStatusString($status, $status_arr, $mode='1')
{
	$str = '';

	if($status == 'A')		$css = 'success';
	else if($status == 'I')	$css = 'warning';
	else if($status == 'P')	$css = 'warning';
	else					$css = 'info';
		
	if(isset($status_arr[$status]))
	{
		if($mode=='2')
			$str = '<span class="badge badge-'.$css.'">'.$status_arr[$status].'</span>';
		else if($mode=='3')
			$str = '<input type="button" name="btn_just" value="'.$status_arr[$status].'" class="btn-'.$css.' btn">';
		else
			$str = '<span class="label label-'.$css.'">'.$status_arr[$status].'</span>';
	}
	
	return $str;
}

function GetUserDetails($cond="")
{
	$arr = array();	
	//$q = "select iUserID, vName, vPic, cStatus from users where 1 $cond order by iLevel, vName";
	$q = "select iUID, vName, cStatus from users where 1 $cond order by iLevel, vName";
	$r = sql_query($q, 'COM.1187');
	//while(list($id, $name, $pic, $status) = sql_fetch_row($r))
	while(list($id, $name, $status) = sql_fetch_row($r))
		$arr[$id] = array('id'=>$id, 'text'=>$name, 'status'=>$status);
	
	return $arr;
}

function GetSubContentCatCategory($level, $parentid, $arr, $mode="1", $cond="")
{
	$space = "";
	$level++;
	$q = "select iCategoryID, vName, iParentID, cStatus, cFeatured from category where iParentID=$parentid $cond order by iRank";
	$r = sql_query($q, 'COM.67');
	
	if(sql_num_rows($r))
	{
		if($mode == "1")
		{
			for($i=1; $i < $level; $i++)
				$space .= "&nbsp;&nbsp;&nbsp;";
		
			while(list($id,$nm,$g_nm,$pid,$stat,$feat)=sql_fetch_row($r))
			{
				$arr[$id] = $space . $nm;
				$arr = GetSubContentCatCategory($level, $id, $arr, $mode);
			}
		}
		elseif($mode == "2") 
		{		
			for($i=1; $i < $level; $i++)
				$space .= "&nbsp;&nbsp;&nbsp;";
		
			for($i=1; list($id,$nm,$pid,$stat,$feat)=sql_fetch_row($r); $i++)
			{
				$arr[$id] = array("I"=>$i, "LEVEL"=>$level, "SPACE"=>$space, "ID"=>$id, "NAME"=>$nm, "PARENTID"=>$pid, "STATUS"=>$stat, "FEATURED"=>$feat);
				$arr = GetSubContentCatCategory($level, $id, $arr, $mode);
			}
		}
		else if($mode == "3")
		{
			for($i=1; $i < $level; $i++)
				$space .= "&nbsp;&nbsp;";
		
			while(list($id,$nm,$pid,$stat,$feat)=sql_fetch_row($r))
			{
				$pnm = (isset($arr[$pid]))? trim($arr[$pid]) . ' &gt;&gt; ': '';
				$arr[$id] = $space . $pnm . $nm;
				$arr = GetSubContentCatCategory($level, $id, $arr, $mode);
			}
		}
	}
	return $arr;
}

function GetTableTreeDetails($parent_id, $pk_id, $tbl, $pk_fld)
{
	$ancestorid = $pk_id;
	$level = 0;

	if(!empty($parent_id))
	{
		$q = "select iAncestorID, iLevel from $tbl where $pk_fld=$parent_id";
		$r = sql_query($q, 'GL_E.250');
		if(sql_num_rows($r))
		{
			list($ancestorid, $level) = sql_fetch_row($r);
			
			if(empty($ancestorid)) $ancestorid = $pk_id;
			$level++;
		}
	}

	return array($ancestorid, $level);
}

function GetTreeArr($tbl, $pk_fld, $level, $parentid, $arr, $mode="1", $cond='', $order='iLevel')
{
	$space = "";
	$level++;
	$q = "select * from $tbl where iParentID=$parentid and $pk_fld!=$parentid $cond order by $order";
	$r = sql_query($q, 'COM.400');
	
	if(sql_num_rows($r))
	{
		if($mode == "1")
		{
			for($i=0; $i < $level; $i++)
				$space .= "&nbsp;&nbsp;";
		}
		elseif($mode == "2") {}
		
		while($a = sql_fetch_assoc($r))
		{
			$id = $a[$pk_fld];
			$arr[$id] = $a;
			$arr[$id]['space'] = $space;
			
			if($mode=='3')
				$arr[$id] = $id;
			else
			{
				$arr[$id] = $a;
				$arr[$id]['space'] = $space;
				$arr[$id]['level'] = $level;
			}
			
			$arr = GetTreeArr($tbl, $pk_fld, $level, $id, $arr, $mode, $cond, $order);
		}
	}

	return $arr;
}

function SortTreeStruct($tbl, $pk_fld)
{
	$arr = array();
	$arr = GetTreeArr($tbl, $pk_fld, -1, 0, $arr);
	
	$i=0;
	foreach($arr as $id=>$a)
	{		
		$q = "update $tbl set iRank=".(++$i).", iLevel=".$a['level']." where $pk_fld=$id;";
		$r = sql_query($q, 'COM.704');
	}
}
function SuggestPassword()
{
	$arr = array();
	
	// length: 6 - 8 chars
	$len = rand(6, 8);	
	// echo $len."<br>";
	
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

	$ctr = $i;

	// atleast 1 symbol
	$symb_arr = array('!', '#', '$', '%', '&', '*', '+', ',', '-', '.', ':', '=', '?', '@', '_', '~');
	$d_len = $len-$a_len-$b_len-$c_len;
	// echo 'd_len: '.$d_len.'<br>';
	
	for(;$i<($ctr+$d_len); $i++)
		$arr[$i] = $symb_arr[rand(0, count($symb_arr)-1)];

	// DFA($arr);
	shuffle($arr);
	// DFA($arr);
	
	$str = '';	
	foreach($arr as $a)
		$str .= $a;
	
	return $str;
}
?>