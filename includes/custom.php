<?php 
  function ChangeMode($table,$pk_field,$value)
    {
      $q = "select count(*) from ".$table." where ".$pk_field."=".$value;
      $r = sql_query($q,"custom.05");

      if(sql_num_rows($r))
           list($str) = sql_fetch_row($r);

        return $str;
    }

  function InsertProdSpec($txtpid)
  {
    $q = "select * from gen_spec where cStatus='A'";
    $r = sql_query($q,"product_spec.293");

    if(sql_num_rows($r))
    {
      for($i=0; $o = sql_fetch_object($r);$i++)
      {
      $chk = GetXFromYID("select count(*) from product_tech_spec where iProdID = $txtpid and vSpec ='$o->vSpecName'");
        if($chk == 0)
        {
          $id = NextID("iPSpecID","product_tech_spec");
          $rankid = GetMaxRank("product_tech_spec", "iProdID=$txtpid");
          $q2 = "insert into product_tech_spec values($id, $txtpid, '$o->vSpecName', '', $rankid, 'A')";
          $r2 = sql_query($q2, "product-spec.300");
        }
      }
    }
    }

    function DeleteData($table, $pk_fld, $fld_val)
    {
      $q = "delete from ".$table." where ".$pk_fld."=".$fld_val;
      $r = sql_query($q);
    }

    /*function GenerateMenuFromTable($pkfld, $title, $table)
    {
      $str ='';
      //$query_arr = GetXArrFromYID("select iFID, vTitle from facilities where cStatus='A'",3);
      $query_arr = GetXArrFromYID("select ".$pkfld.", ".$title." from ".$table." where cStatus='A'",3);
      foreach ($query_arr as $key => $value) {
        # code...
        $url = GetUrlName($value);
        $str .= '<li><a href="facilities.php#'.$url.'">'.$value.'</a></li>';
      }

      return $str;
    }*/

    function GetTableforView()
    {
      //$str = '<table class="table table-bordered"><tbody><tr><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td></tr><tr><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td></tr><tr><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td></tr></tbody></table>';
      $str = '<table class="table table-bordered"><tbody><tr><th></th><th></th><th></th><th></th></tr><tr><td></td><td></td><td></td><td></td></tr></tbody></table>';
      return $str;
    }

    function GetSolutionsideMenu($foot='')
    {
        $sol_q = "select * from solutions where cStatus='A'";
        $sol_r = sql_query($sol_q, "ERROR");
        $i =0; $str='';
        while($parent = sql_fetch_assoc($sol_r)) {
          $i++; 
          ($i==1)? $show='show': $show='';

          $sol_name =  $parent['vName'];
          $sol_urlname =  $parent['vUrlName'];
          $sol_id =  $parent['iSID'];

          if(URL_REWRITTING=='ON')
          	$url_footer = GetSeoURL($sol_id,0, $sol_urlname,'');
          else
          	$url_footer = SITE_ADDRESS.'solution-disp.php?id='.$sol_id;

          if($foot=='1')
            $str .= '<a onclick="GoToPage(\''.$url_footer.'\')" href="'.$url_footer.'">'.$sol_name.'</a>';
          else
            $str .= '<button class="tab-btn b'.$i.' '.$show.' " data-tab="tb'.$i.'">'.$sol_name.'</button>';
        }   

    return $str;
    }

    function GetSolutionCategoryMenu()
    {

        $sol_q = "select * from solutions where cStatus='A'";
        $sol_r = sql_query($sol_q, "ERROR");
        $i = 0; $str ='';
      while ($parent = sql_fetch_assoc($sol_r)) {
        # code...
        $i++; 
          ($i==1)? $show='dshow': $show='';

        $sol_id = $parent['iSID'];
        $sol_name = db_output($parent['vName']);
        $sol_desc = db_output($parent['vDesc']);
        (!empty($parent['vPic']))? $sol_img = SOLUTION_IMG_PATH.$parent['vPic']: $sol_img = 'images/drip-m.jpg';
        //echo $parent['vName'];

//--------- display of image an solution content ;
        $str .= '<div class="tab-content tb'.$i.' '.$show.' ">';
        $str .= '<div class="sub-content">';
        $str .= '<img src="'.$sol_img.'" class="menu-img"/>';
        $str .= '<h3>'.$sol_name.'</h3>';
        $str .= '<p>'.$sol_desc.'</p>';
        $str .='</div>';
        
        $cat_q = "select iCatID, vName, cIsProduct from category where cStatus='A' and iSID=".$sol_id;
        $cat_r = sql_query($cat_q,"ERROR");

        $str .= '<div class="sub-content"> ';
        $str .= '<ul class="submenu">';
        
        if(sql_num_rows($cat_r))
            {
              
                while ($child = sql_fetch_assoc($cat_r )) {

                  $txtcatid = $child['iCatID'];
                  $sol_prod = $child['cIsProduct'];
                  $sol_prod_id = GetXFromYID("select iProdID from product where iCatID=$txtcatid");

                  $caturl = 'product-disp.php?id='.$txtcatid;

                  if($sol_prod =='Y')                
                   $caturl = 'product-detail.php?id='.$sol_prod_id;

                  $str .= '<li><a href="'.$caturl.'">'.$child['vName'].'</a></li>';//category name and url;

      //------------- display of products 
                $prod_q = "select * from product where cStatus='A' and iCatID=".$txtcatid;
                $prod_r = sql_query($prod_q,"ERROR");

                if($sol_prod=='N')
                {
                  if(sql_num_rows($prod_r))
                  {
                      $str .= '<ul class="subprod">';
                    while ($prod = sql_fetch_assoc($prod_r)) {
                    $txtprodid = $prod['iProdID'];
                    $prod_url = 'product-detail.php?id='.$txtprodid;

                      $str .= '<li onClick="GoToPage(\''.$prod_url.'\');" ><a href="'.$prod_url.'" > '.$prod['vName'].'</a></li>';//product name and url;
                    
                    }
                      
                      $str .='</ul>';
                  }
                }
              }
            }
            else
            {
              //echo 'no';
      //------------- display of products 
                $prod_q = "select * from product where cStatus='A' and iCatID=0 and iSID=".$sol_id;
                $prod_r = sql_query($prod_q,"ERROR");

                if(sql_num_rows($prod_r))
                {
                    $str .= '<ul class="subprod">';
                  while ($prod = sql_fetch_assoc($prod_r)) {
                  $txtprodid = $prod['iProdID'];
                  $prod_url = 'product-detail.php?id='.$txtprodid;

                    $str .= '<li><a href="'.$prod_url.'">'.$prod['vName'].'</a></li>';//product name and url;
                  
                  }
                    
                    $str .='</ul>';
                }
            
          }
          $str .= '</ul>';
          $str .= '</div>';

    		  $str .= '<div class="sub-content">';
          $str .= '<ul class="submenu">';
    		  $str .= '<li>1</li>';
    		  $str .= '<li>2</li>';
    		  $str .= '<li>3</li>';
    		  $str .= '<li>4</li>';
          $str .= '</ul>';
    		  $str .= '</div>';

      $str .='</div>';
      }
      return $str;


    }


/*function GetSolutionCategoryMenu2()
{
	$sol_q = "select * from solutions where cStatus='A'";
	$sol_r = sql_query($sol_q, "ERROR");
	$i = 0; $str ='';
	while ($parent = sql_fetch_assoc($sol_r)) 
	{
		# code...
		$i++; 
		($i==1)? $show='dshow': $show='';
		
		$sol_id = $parent['iSID'];
		$sol_name = db_output($parent['vName']);
		$sol_desc = db_output($parent['vDesc']);
		(!empty($parent['vPic']))? $sol_img = SOLUTION_IMG_PATH.$parent['vPic']: $sol_img = 'images/drip-m.jpg';
		//echo $parent['vName'];
		$sol_url = "solution-disp.php?id=$sol_id";
    
    //--------- display of image an solution content ;
    $str .= '<div class="tab-content tb'.$i.' '.$show.' ">';
    $str .= '<div class="sub-content">';
    $str .= '<a href="'.$sol_url.'"><img src="'.$sol_img.'" class="menu-img"/></a>';
    $str .= '<a href="'.$sol_url.'"><h3>'.$sol_name.'</h3></a>';
    $str .= '<p>'.$sol_desc.'</p>';
    $str .='</div>';
	
		
		$LEFT = $RIGHT = array();
	
		$cat_q = "select iCatID, vName, cIsProduct from category where cStatus='A' and iSID=".$sol_id;
		$cat_r = sql_query($cat_q,"ERROR");

		if(sql_num_rows($cat_r))
		{
			$j = '1';
			while ($child = sql_fetch_assoc($cat_r )) 
			{
				$txtcatid = $child['iCatID'];
				$sol_prod = $child['cIsProduct'];
				$sol_prod_id = GetXFromYID("select iProdID from product where iCatID=$txtcatid and cStatus='A'");
				
				$caturl = 'product-disp.php?id='.$txtcatid;
				if($sol_prod =='Y')                
					$caturl = 'product-detail.php?id='.$sol_prod_id;
				
				$r = $l = 0;
				if(($j%2)==0)
				{
					$RIGHT[$txtcatid] = array('NAME'=>$child['vName'], 'URL'=>$caturl, 'CHILD'=>array());
					$r = '1';
				}
				else
				{
					$LEFT[$txtcatid] = array('NAME'=>$child['vName'], 'URL'=>$caturl, 'CHILD'=>array());
					$l = '1';
				}

				//------------- display of products 
				$prod_q = "select * from product where cStatus='A' and iCatID=".$txtcatid;
				$prod_r = sql_query($prod_q,"ERROR");
				
				if($sol_prod=='N')
				{
					if(sql_num_rows($prod_r))
					{
						while ($prod = sql_fetch_assoc($prod_r)) 
						{
							$txtprodid = $prod['iProdID'];
							$prod_url = 'product-detail.php?id='.$txtprodid;

							$carr = array();
							$carr['URL'] = $prod_url;
							$carr['NAME'] = $prod['vName'];
						
							if($r=='1')
								array_push($RIGHT[$txtcatid]['CHILD'],$carr);
							elseif($l=='1')
								array_push($LEFT[$txtcatid]['CHILD'],$carr);
						}
					}
				}
				
				$j++;
			}
		}
		else
		{
			$prod_q = "select * from product where cStatus='A' and iCatID=0 and iSID=".$sol_id;
			$prod_r = sql_query($prod_q,"ERROR");
			
			$j = '1';
			if(sql_num_rows($prod_r))
			{
				$str .= '<ul class="subprod">';
				while ($prod = sql_fetch_assoc($prod_r)) 
				{
					$txtprodid = $prod['iProdID'];
					$prod_url = 'product-detail.php?id='.$txtprodid;
				
					$r = $l = 0;
					if(($j%2)==0)
					{
						$RIGHT[$txtprodid] = array('NAME'=>$prod['vName'], 'URL'=>$prod_url);
						$r = '1';
					}
					else
					{
						$LEFT[$txtprodid] = array('NAME'=>$prod['vName'], 'URL'=>$prod_url);
						$l = '1';
					}
					
					$j++;
				}
			}
		}

		if(!empty($LEFT) && count($LEFT))
		{
			$str .= '<div class="sub-content"> ';
			$str .= '<ul class="submenu">';
			foreach($LEFT as $lKEY=>$lVALUE)
			{
				 $str .= '<li onClick="GoToPage(\''.$lVALUE['URL'].'\');" ><a href="'.$lVALUE['URL'].'">'.$lVALUE['NAME'].'</a></li>';
				 if(isset($lVALUE['CHILD']))
				 {
				 	 $str .= '<ul class="subprod">';
					 
					 foreach($lVALUE['CHILD'] as $l2KEY=>$l2VALUE)
					 {
					 	$str .= '<li onClick="GoToPage(\''.$l2VALUE['URL'].'\');" ><a href="'.$l2VALUE['URL'].'" > '.$l2VALUE['NAME'].'</a></li>';
					 }
					 
					 $str .= '</ul>';
				 }
				 
				 
			}
			$str .= '</ul>';
			$str .= '</div>';
		}

		if(!empty($RIGHT) && count($RIGHT))
		{
			$str .= '<div class="sub-content"> ';
			$str .= '<ul class="submenu">';
			foreach($RIGHT as $rKEY=>$rVALUE)
			{
				 $str .= '<li onClick="GoToPage(\''.$rVALUE['URL'].'\');"><a href="'.$rVALUE['URL'].'">'.$rVALUE['NAME'].'</a></li>';
				 if(isset($rVALUE['CHILD']))
				 {
				 	 $str .= '<ul class="subprod">';
					 
					 foreach($rVALUE['CHILD'] as $r2KEY=>$r2VALUE)
					 {
					 	$str .= '<li onClick="GoToPage(\''.$r2VALUE['URL'].'\');" ><a href="'.$r2VALUE['URL'].'" > '.$r2VALUE['NAME'].'</a></li>';
					 }
					 
					 $str .= '</ul>';
				 }
				 
				 
			}
			$str .= '</ul>';
			$str .= '</div>';
		}
		
		$str .='</div>';
	}
	
	return $str;
}*/

function GetSolutionCategoryMenu2()
{
	$sol_q = "select * from solutions where cStatus='A'";
	$sol_r = sql_query($sol_q, "ERROR");
	$i = 0; $str ='';
	while ($parent = sql_fetch_assoc($sol_r)) 
	{
		# code...
		$i++; 
		($i==1)? $show='dshow': $show='';
		
		$sol_id = $parent['iSID'];
		$sol_name = db_output($parent['vName']);
		$sol_urlname = db_output($parent['vUrlName']);
		$sol_desc = db_output($parent['vDesc']);
		(!empty($parent['vPic']))? $sol_img = SOLUTION_IMG_PATH.$parent['vPic']: $sol_img = 'images/drip-m.jpg';
		//echo $parent['vName'];

		if(URL_REWRITTING=='ON')
			$sol_url = GetSeoURL($sol_id, 0, $sol_urlname, "");
		else
			$sol_url = SITE_ADDRESS."solution-disp.php?id=$sol_id";
    
    //--------- display of image an solution content ;
    $str .= '<div class="tab-content tb'.$i.' '.$show.' ">';
    $str .= '<div class="sub-content">';
    $str .= '<a href="'.$sol_url.'"><img src="'.$sol_img.'" class="menu-img"/></a>';
    $str .= '<a href="'.$sol_url.'"><h3>'.$sol_name.'</h3></a>';
    $str .= '<p>'.$sol_desc.'</p>';
    $str .='</div>';
	
		
		$LEFT = $RIGHT = array();
	
		$cat_q = "select iCatID, vName, vUrlName, cIsProduct, cIsTrademark from category where cStatus='A' and iSID=".$sol_id;
		$cat_r = sql_query($cat_q,"ERROR");

		if(sql_num_rows($cat_r))
		{
			$j = '1';
			while ($child = sql_fetch_assoc($cat_r )) 
			{
				$txtcatid = $child['iCatID'];
				$sol_prod = $child['cIsProduct'];
        		$sol_tm = ($child['cIsTrademark']=='Y')?'&#8482;':'';
        		$child_urlname = $child['vUrlName'];
				$sol_prod_id = GetXFromYID("select iProdID from product where iCatID=$txtcatid and cStatus='A'");

				if(URL_REWRITTING=='ON')
				{
					$caturl = GetSeoURL($txtcatid, $sol_id, $child_urlname, 'CAT');
					if($sol_prod =='Y')
						$caturl = GetSeoURL($sol_prod_id, $txtcatid, $child_urlname, 'PROD');
				}
				else 
				{
					$caturl = SITE_ADDRESS.'product-disp.php?id='.$txtcatid;
					if($sol_prod =='Y')                
						$caturl = SITE_ADDRESS.'product-detail.php?id='.$sol_prod_id;
				}
				
				$r = $l = 0;
				if(($j%2)==0)
				{
					$RIGHT[$txtcatid] = array('NAME'=>$child['vName'].$sol_tm, 'URL'=>$caturl, 'CHILD'=>array());
					$r = '1';
				}
				else
				{
					$LEFT[$txtcatid] = array('NAME'=>$child['vName'].$sol_tm, 'URL'=>$caturl, 'CHILD'=>array());
					$l = '1';
				}

				//------------- display of products 
				$prod_q = "select * from product where cStatus='A' and iCatID=".$txtcatid;
				$prod_r = sql_query($prod_q,"ERROR");
				
				if($sol_prod=='N')
				{
					if(sql_num_rows($prod_r))
					{
						while ($prod = sql_fetch_assoc($prod_r)) 
						{
							$txtprodid = $prod['iProdID'];
							$txtcid = $prod['iCatID'];
							$txtprodurlname = $prod['vUrlName'];

							if(URL_REWRITTING=='ON')
								$prod_url = GetSeoURL($txtprodid, $txtcid, $txtprodurlname, 'PROD');
							else
								$prod_url = SITE_ADDRESS.'product-detail.php?id='.$txtprodid;

							$carr = array();
							$carr['URL'] = $prod_url;
              				$carr_tm = ($prod['cIsTrademark']=='Y')?'&#8482;':'';
							$carr['NAME'] = $prod['vName'].$carr_tm;
						
							if($r=='1')
								array_push($RIGHT[$txtcatid]['CHILD'],$carr);
							elseif($l=='1')
								array_push($LEFT[$txtcatid]['CHILD'],$carr);
						}
					}
				}
				
				$j++;
			}
		}
		else
		{
			$prod_q = "select * from product where cStatus='A' and iCatID=0 and iSID=".$sol_id;
			$prod_r = sql_query($prod_q,"ERROR");
			
			$j = '1';
			if(sql_num_rows($prod_r))
			{
				$str .= '<ul class="subprod">';
				while ($prod = sql_fetch_assoc($prod_r)) 
				{
					$txtprodid = $prod['iProdID'];
					$txtcid = $prod['iCatID'];
					$txtprodurlname = $prod['vUrlName'];
          			$prod_tm = ($prod['cIsTrademark']=='Y')?'&#8482;':'';

					if(URL_REWRITTING=='ON')
						$prod_url = GetSeoURL($txtprodid, $txtcid, $txtprodurlname, 'PROD');
					else
						$prod_url = SITE_ADDRESS.'product-detail.php?id='.$txtprodid;
				
					$r = $l = 0;
					if(($j%2)==0)
					{
						$RIGHT[$txtprodid] = array('NAME'=>$prod['vName'].$prod_tm, 'URL'=>$prod_url);
						$r = '1';
					}
					else
					{
						$LEFT[$txtprodid] = array('NAME'=>$prod['vName'].$prod_tm, 'URL'=>$prod_url);
						$l = '1';
					}
					
					$j++;
				}
			}
		}

		if(!empty($LEFT) && count($LEFT))
		{
			$str .= '<div class="sub-content"> ';
			$str .= '<ul class="submenu">';
			foreach($LEFT as $lKEY=>$lVALUE)
			{
				 $str .= '<li onClick="GoToPage(\''.$lVALUE['URL'].'\');" ><a href="'.$lVALUE['URL'].'">'.$lVALUE['NAME'].'</a></li>';
				 if(isset($lVALUE['CHILD']))
				 {
				 	 $str .= '<ul class="subprod">';
					 
					 foreach($lVALUE['CHILD'] as $l2KEY=>$l2VALUE)
					 {
					 	$str .= '<li onClick="GoToPage(\''.$l2VALUE['URL'].'\');" ><a href="'.$l2VALUE['URL'].'" > '.$l2VALUE['NAME'].'</a></li>';
					 }
					 
					 $str .= '</ul>';
				 }
				 
				 
			}
			$str .= '</ul>';
			$str .= '</div>';
		}

		if(!empty($RIGHT) && count($RIGHT))
		{
			$str .= '<div class="sub-content"> ';
			$str .= '<ul class="submenu">';
			foreach($RIGHT as $rKEY=>$rVALUE)
			{
				 $str .= '<li onClick="GoToPage(\''.$rVALUE['URL'].'\');"><a href="'.$rVALUE['URL'].'">'.$rVALUE['NAME'].'</a></li>';
				 if(isset($rVALUE['CHILD']))
				 {
				 	 $str .= '<ul class="subprod">';
					 
					 foreach($rVALUE['CHILD'] as $r2KEY=>$r2VALUE)
					 {
					 	$str .= '<li onClick="GoToPage(\''.$r2VALUE['URL'].'\');" ><a href="'.$r2VALUE['URL'].'" > '.$r2VALUE['NAME'].'</a></li>';
					 }
					 
					 $str .= '</ul>';
				 }
				 
				 
			}
			$str .= '</ul>';
			$str .= '</div>';
		}
		
		$str .='</div>';
	}
	
	return $str;
}


    function GetProductList($id, $cond='')
    {
      $q = "select * from product where iCatID=".$id." and 1 $cond";
      $r = sql_query($q, "ERROR");
      $str = '';
      for ($i=0; $o = sql_fetch_object($r) ; $i++) { 
            
            $x_id = $o->iProdID;
            $c_id = $o->iCatID;
            $x_urlname = $o->vUrlName;
            $x_tm = ($o->cIsTrademark=="Y")?'&#8482;':'';
            $x_name = db_output($o->vName).$x_tm;
            
            if(URL_REWRITTING=='ON')
            	$url = GetSeoURL($x_id, $c_id, $x_urlname, 'PROD');
            else
            	$url = SITE_ADDRESS.'product-detail.php?id='.$x_id;

            $str .= '<div class="col-md-4 col-xs-12 b">';
            $str .= '<a href="'.$url.'"><div class="sp-blocks">';
            $str .= '<p>'.$x_name.'</p>';
            $str .= '</div></a>';
            $str .= '</div>';

      }

      return $str; 
        
    }

    function GetCategoryList($id)
    {
      $q = "select * from category where iSID=".$id;
      $r = sql_query($q, "ERROR");
      $str = '';
      for ($i=0; $o = sql_fetch_object($r) ; $i++) { 
            
           $x_id = $o->iCatID;
            $x_sid = $o->iSID;
            $x_urlname = $o->vUrlName;
            $prod_id = GetXFromYID("select iProdID from product where iCatID=$x_id limit 1");
            
            if(!empty($prod_id))
            	$prod_urlname = GetXFromYID("select vUrlName from product where iProdID=$prod_id limit 1");
            else
            	$prod_urlname = "";
            
            $x_name = db_output($o->vName);
            $is_product = $o->cIsProduct;
            
            if(URL_REWRITTING=='ON')
            {
	            $url = GetSeoURL($x_id, $x_sid, $x_urlname, 'CAT');// 'product-disp.php?id='.$x_id;
	            
	            if($is_product=='Y')
	                $url = GetSeoURL($prod_id, $x_id, $prod_urlname, 'PROD');
	        }
	        else
	        {
	        	$url = SITE_ADDRESS.'product-disp.php?id='.$x_id;
	        	
	        	if($is_product=='Y')
	        	    $url = SITE_ADDRESS.'product-detail.php?id='.$prod_id;	
	        }
                
            $str .= '<div class="col-md-4 col-xs-12 b">';
            $str .= '<a href="'.$url.'"><div class="sp-blocks">';
            $str .= '<p>'.$x_name.'</p>';
            $str .= '</div></a>';
            $str .= '</div>';

      }

      return $str; 
        
    }


    function ProductTabs($prod_attr="",$prod_application="",$prod_feat="", $prod_spec="", $prod_other_spec="", $prod_tech_spec="",$prod_tech_pic="" )
    {
      $str ='';
        if((strip_tags($prod_attr))!=='')
        {
          $str .='<li class = "active" >Attributes</li>';
        }

        if((strip_tags($prod_application))!=='')
        {
          $str .='<li>Applications</li>';
        }

        if((strip_tags($prod_feat))!=='')
        {
          $str .='<li>Key Features</li>';
        }

        if((strip_tags($prod_spec))!=='')
        {
          $str .='<li>Specifications</li>';
        }

        if((strip_tags($prod_other_spec))!=='')
        {
          $str .='<li>Other Specifications</li>';
        }

        if((strip_tags($prod_tech_spec))!=='' || $prod_tech_pic !== '')
        {
          $str .='<li>Technical Specifications</li>';
        }
    
      return $str;
    }

    function ProductTabPane($prod_attr="",$prod_application="",$prod_feat="", $prod_spec="", $prod_other_spec="", $prod_tech_spec="",$prod_tech_pic="" )
    {
      $str ='';
        if((strip_tags($prod_attr))!=='')
        {
          $str .= '<div class="tab-pane">'.$prod_attr.'</div>';
        }

        if((strip_tags($prod_application))!=='')
        {
          $str .= '<div class="tab-pane">'.$prod_application.'</div>';
          
        }

        if((strip_tags($prod_feat))!=='')
        {
          $str .= '<div class="tab-pane">'.$prod_feat.'</div>';
          
        }

        if((strip_tags($prod_spec))!=='')
        {
          $str .= '<div class="tab-pane">'.$prod_spec.'</div>';
          
        }

        if((strip_tags($prod_other_spec))!=='')
        {
          $str .='<div class="tab-pane">'.$prod_other_spec.'</div>';
        }

        if((strip_tags($prod_tech_spec))!=='' || $prod_tech_pic !== '')
        {
          if((strip_tags($prod_tech_spec))!=='')
            $str .='<div class="tab-pane">'.$prod_tech_spec.'</div>';
          else
            $str .='<div class="tab-pane"><img src='.TECH_IMG_PATH.$prod_tech_pic.'></div>';

        }

      return $str;
    }

    function ProductFooterImages($txtprodid)
    {
      $q = "select * from product_images where cType='FOOT' and iProdID=$txtprodid order by iRank";
              $r = sql_query($q,'PROD_DETAIL.226');
              $str ='';

              if(sql_num_rows($r))
              {            
                $str .= '<h4>Application Images</h4>';
                for ($i=0; $o = sql_fetch_object($r) ; $i++) 
                { 
                  $file_pic = db_output($o->vPic);
                  $title = db_output($o->vTitle);

                  $image = '<img src="images/no-image.png" alt="" />';
                    if(IsExistFile($file_pic,PRODUCT_IMG_UPLOAD))
                      $image = '<img src="'.PRODUCT_IMG_PATH.$file_pic.'" width="100%" />';

                $str .= '<div class="product-list">';
                $str .= '<a href="#">'.$image.'</a>';
                $str .= '<a href="#"><p>'.$title.'</p></a></div>';
                }
              }

              return $str;
    }

    function ProductLargeImage($txtprodid)
    {
      $q = "select * from product_images where cType='PROD' and iProdID=$txtprodid order by iRank";
      
      $r = sql_query($q,'PROD_DETAIL.226');
              $str ='';


              for ($i=0; $o = sql_fetch_object($r) ; $i++) 
              { 
                if($i==0)
                  $active ='active';
                else
                  $active ='';
                
                $file_pic = db_output($o->vPic);
                $title = db_output($o->vTitle);

                $image = '<img src="images/no-image.png" alt="" />';
                  if(IsExistFile($file_pic,PRODUCT_IMG_UPLOAD))
                    $image = '<img src="'.PRODUCT_IMG_PATH.$file_pic.'"/>';

                    $str .='<div class="item '.$active.'">';
                      $str .= $image;
                    $str .= '</div>';
            
              }
              return $str;
    }

    function ProductThumbImage($txtprodid)
    {
      $q = "select * from product_images where cType='PROD' and iProdID=$txtprodid order by iRank";
      
      $r = sql_query($q,'PROD_DETAIL.226');
              $str ='';


              for ($i=0; $o = sql_fetch_object($r) ; $i++) 
              { 
                if($i==1)
                  $active ='active';
                else
                  $active ='';
                
                $file_pic = db_output($o->vPic);
                $title = db_output($o->vTitle);

                $image = '<img src="images/no-image.png" alt="" />';
                  if(IsExistFile($file_pic,PRODUCT_IMG_UPLOAD))
                    $image = '<img src="'.PRODUCT_IMG_PATH.$file_pic.'"/>';

                    $str .='<div data-target="#carousel" data-slide-to="'.$i.'" class="thumb">';
                      $str .= $image;
                    $str .= '</div>';
            
              }
              return $str;
    }
    
    function GetCropManualMenu()
    {
      $q = "select iCropID, vName, vUrlName from crop_manual where cStatus='A' order by iRank";
      $r = sql_query($q,'CROP_MENU.226');
              $str ='';

              for ($i=0; $o = sql_fetch_object($r) ; $i++) 
              {                                
                $txtid = db_output($o->iCropID);
                $title = db_output($o->vName);
                $txturlname = db_output($o->vUrlName);

                if(URL_REWRITTING=='ON')
                	$url = GetSeoURL($txtid, 0, $txturlname, 'CROP');
                else
                	$url = SITE_ADDRESS."crop-manual.php?id=".$txtid;

                $str .= '<li><a href="'.$url.'">'.$title.'</a></li>';
              }
          return $str;
    }

    function GetApplicationMenu()
    {
      $q = "select * from application where cStatus='A' order by iRank";
      $r = sql_query($q,'APPLICATION.401');
              $str ='';

              for ($i=0; $o = sql_fetch_object($r) ; $i++) 
              {                                
                $txtid = db_output($o->iAID);
                $title = db_output($o->vName);
                $txturlname = db_output($o->vUrlName);
                $isExternal = db_output($o->cExternal);
                
                $ext_url = (!empty($o->vLink))?db_output($o->vLink):'#';

                if(URL_REWRITTING=='ON')
                	$url = GetSeoURL($txtid, 0, $txturlname, "APL");
                else
                	$url = SITE_ADDRESS."application-disp.php?id=".$txtid;
                
                if($isExternal=='Y')
                  $str .= '<li><a href="'.$ext_url.'">'.$title.'</a></li>';
                else
                  $str .= '<li><a href="'.$url.'">'.$title.'</a></li>';
              }
          return $str;
    }

    function GetCropManualSideMenu()
    {
      $q = "select iCropID, vName, vUrlName from crop_manual where cStatus='A' order by iRank";
      $r = sql_query($q,'CROP_MENU.226');
              $str ='';

              for ($i=0; $o = sql_fetch_object($r) ; $i++) 
              {                                
                $txtid = db_output($o->iCropID);
                $title = db_output($o->vName);
                $txturlname = db_output($o->vUrlName);

                if(URL_REWRITTING=='ON')
                	$url = GetSeoURL($txtid, 0, $txturlname, 'CROP');
                else
                	$url = "crop-manual.php?id=".$txtid;

                    //$str .= '<li><a href="'.$url.'">'.$title.'</a></li>';
                    $str .= '<a href="'.$url.'"><button id="'.$txtid.'" >'.$title.'</button></a>';
              }
          return $str;
    }

    function GetApplicationSideMenu()
    {
      $q = "select iAID, vName, vUrlName from application where cStatus='A' order by iRank";
      $r = sql_query($q,'APPL_D.226');
              $str ='';

              for ($i=0; $o = sql_fetch_object($r) ; $i++) 
              {                                
                $txtid = db_output($o->iAID);
                $title = db_output($o->vName);
                $txturlname = db_output($o->vUrlName);

                if(URL_REWRITTING=='ON')
                	$url = GetSeoURL($txtid, 0, $txturlname, 'APL');
                else
                	$url = SITE_ADDRESS."application-disp.php?id=".$txtid;

                    //$str .= '<li><a href="'.$url.'">'.$title.'</a></li>';
                    $str .= '<a href="'.$url.'"><button id="'.$txtid.'" >'.$title.'</button></a>';
              }
          return $str;
    }
    
    function GetInitialContent(){
      $str ='';
      //varities heading;
      $str .= '<h4>Varieties of :</h4>';
      //varieties text
      $str .= '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500s, 
                  when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                <ol>
                  <li>Point1 : Lorem Ipsum</li>
                  <li>Point2 : Lorem Ipsum</li>
                  <li>Point3 : Lorem Ipsum</li>
                  <li>Point4 : Lorem Ipsum</li>
                </ol><p></p><br>';

      //growth heading;
      $str .= '<h4>Growth period and water requirement :</h4>';
      //growth table
      $str .= '<table class="table table-bordered">
              <thead>
                <tr>
                  <td colspan="6" align="center">Stage of Growth</td>
                </tr>
                <tr>
                  <td>Parameter</td>
                  <td>Initial Stage</td>
                  <td>Crop Development</td>
                  <td>Mid-Season</td>
                  <td>Late Season</td>
                  <td>Growth Period</td>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                
              </tbody>
            </table><p></p><br>';

      //recomendation heading
      $str .= '<h4>Recommendation :</h4>';
      //recomendation text
      $str .= '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500s, 
                  when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>';
      //recomendation table
      $str .= '<table class="table table-bordered">
              <thead>
                <tr>
                  <th>Crop Spacing<br>(m)</th>
                  <th>Soil Type</th>
                  <th>Product Selection Premier Range</th>
                  <th>Lateral Spacing<br>(m)</th>
                  <th>Emitter Spacing<br>(m)</th>
                  <th>Emitter Discharge<br>(1ph)</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
              </tbody>
            </table><p></p><br>';

      //Fertiliser recomendation
      $str .= '<h4>Fertilizer Recommendation :</h4>';
      //Fertiliser table
      $str .= '<table class="table table-bordered">
              <thead>
                <tr>
                  <th>Irrigation Method</th>
                  <th>Parameters</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                </tr>
              </tbody>
            </table><p></p><br>';

      //Glossary heading
      $str .='<h4>Glossary</h4>';
      //Glossary text
      $str .='<p>Kc = Crop co-efficient.<br>
      ETo = Reference evapo-transpiration (mm)<br>
      ETm = Maximum evapo-transpiration = Kc x ETo (mm)<br>
      ETa = Evapo-transpiration actual (mm)<br>
      Ya = Actual yield<br>
      Ym = Maximum yield </p><br>';

      $str .='** <p>Note: <i>The advice and descriptions give herein is for general information only. Premier Irrigation cannot be held responsible for its use or application</i><p>';


      return $str;
    }

function GetCropGuideCorusal()
{
    $str ='';

    $q = "select iCropID, vName, vUrlName, vPic from crop_manual where cStatus='A' order by iRank";
    $r = sql_query($q,'custom.601');

    for ($i=0; $o=sql_fetch_object($r); $i++) { 
        
        $txtid = $o->iCropID;
        $txtname = db_output($o->vName);
        $txturlname = db_output($o->vUrlName);
        $image = (!empty($o->vPic))?CROP_IMG_PATH.$o->vPic: '';

        if(URL_REWRITTING=='ON')
        	$url = GetSeoURL($txtid, 0, $txturlname,"CROP");
        else
        	$url = SITE_ADDRESS."crop-manual.php?id=$txtid";

        if(!empty($image)){
        $str .= '<div class="item">
            <div class="animate-box">
                <div class="blog-entry">
                    <a href="'.$url.'" class="blog-img" style="background-image: url('.$image.');"></a>
                    <div class="desc">
                        <h3><a href="'.$url.'">'.$txtname.'</a></h3>
                        <!--<p class="gray-text">To maximize both your yields and your long-term success, our agronomists work with you, offering personalized support, guidance  </p>
                        -->
                        <a href="'.$url.'">Read more <i class="icon-arrow-right3"></i></a>
                    </div>
                </div>
            </div>
        </div>';   
        }   
    }

    return $str;
}
?>