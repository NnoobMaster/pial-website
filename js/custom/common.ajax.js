try 
{
	http = new XMLHttpRequest(); /* e.g. Firefox */
	http2 = new XMLHttpRequest(); /* e.g. Firefox */
} 
catch(e) 
{
	try 
	{
    	http = new ActiveXObject("Msxml2.XMLHTTP"); 
		http2 = new ActiveXObject("Msxml2.XMLHTTP"); 
  	}
	catch (e) 
	{
    	try 
		{
    		http = new ActiveXObject("Microsoft.XMLHTTP");  /* some versions IE */
    		http2 = new ActiveXObject("Microsoft.XMLHTTP");  /* some versions IE */
    	} 
		catch (E) 
		{
			http = false;
			http2 = false;
		} 
	} 
}

// Enliven Process 
function EnlivenPage()
{
	// alert('EnlivenPage');
	timedinterval = setInterval("EnlivenProcess()",30000000);
}

function EnlivenProcess()
{
	var url_str = "./includes/ajax.inc.php?response=ENLIVEN";
	var myRandom=parseInt(Math.random()*99999999);  // cache buster

	http.open("GET", url_str+"&rand=" + myRandom, true);
	http.onreadystatechange = function () {
		if(http.readyState == 4)
		{
			if(document.getElementById('div_enliven'))
				document.getElementById('div_enliven').innerHTML = http.responseText;
		}
	};
	http.send(null);
}

function AddSectionFeature(section_id,tr_id,flag,position)
{
	var url_str = "../includes/ajax.inc.php?response=ADD_FEATURED_SECTION&section_id="+section_id+"&flag="+flag+"&position="+position;
	var myRandom=parseInt(Math.random()*99999999);  // cache buster

	http.open("POST", url_str +"&rand=" + myRandom, true);
	http.onreadystatechange = function () 
	{
		if (http.readyState == 4)
		{
			 //alert(http.responseText);
			//document.getElementById('featured_section').style.visibility = 'hidden';
			//document.getElementById('asd').innerHTML = http.responseText; 
			//alert(tr_id);
			//alert(flag);
			if(flag==1)
			{
				div_name = 'featured_section_left';
			}
			else if(flag==2)
			{
				div_name = 'featured_section_right';
			}
			else if(flag==3)
			{
				div_name = 'schedule_section_left';
			}
			else if(flag==4)
			{
				div_name = 'schedule_section_right';
			}
			//alert(div_name);
			//alert(http.responseText);
			document.getElementById(div_name).innerHTML = http.responseText; 
			//alert(document.getElementById('featured_section').innerHTML);
			//RemoveRow(tr_id);
			//window.location ="";
			//RefreshGRDatRecords();
		}
	}

	http.send(null);
}

function RemoveSectionFeature(section_id, tr_id)
{
	var url_str = "../includes/ajax.inc.php?response=REMOVE_FEATURED_SECTION&section_id="+section_id;
	var myRandom=parseInt(Math.random()*99999999);  // cache buster

	http.open("POST", url_str +"&rand=" + myRandom, true);
	http.onreadystatechange = function () 
	{
		if (http.readyState == 4)
		{
			// alert(tr_id+' ' + http.responseText);
			//document.getElementById('section').innerHTML = http.responseText; 
			RemoveRow(tr_id);
			//RefreshGRDatRecords();
		}
	}

	http.send(null);
}
function Activate_All()
{

	var msg = "You Are About To Activate All Completed Articles. Do You Wish To Continue?";

	if(confirm(msg))
	{
		var url_str = "../includes/ajax.inc.php?response=ACTIVATE_ALL";
		var myRandom=parseInt(Math.random()*99999999);  // cache buster
	
		http.open("POST", url_str +"&rand=" + myRandom, true);
		http.onreadystatechange = function () 
		{
			if (http.readyState == 4)
			{
			}
		}
	
		http.send(null);
	}
}
function RemoveRow(tr_id)
{
	var tr_obj = document.getElementById(tr_id);
	if(tr_obj) tr_obj.parentNode.removeChild(tr_obj);
}

function ChangeStatus(obj, mode, status, id)
{
//		alert("./includes/ajax.inc.php?response=UPDATE_STATUS&mode="+mode+"&status="+status+'&id='+id);
	jQuery.get("../includes/ajax.inc.php", {response:'UPDATE_STATUS', mode:mode, status:status, id:id, rand:parseInt(Math.random()*99999999)}, function(results) {
		var result = results.split('~');
		obj.parentNode.innerHTML=result[0];		
		jQuery('#LBL_INFO').html(NotifyThis(result[1], 'success'));
		InitNotifyClose();
	});
/*	.error(function() {
		jQuery('#LBL_INFO').html(NotifyThis('Error Occured When Making This Request', 'error'));
		InitNotifyClose();
	});	// */
}

function ChangeDisplay(obj, mode, status, id)
{
//		alert("./includes/ajax.inc.php?response=UPDATE_STATUS&mode="+mode+"&status="+status+'&id='+id);
	jQuery.get("../includes/ajax.inc.php", {response:'UPDATE_DISPLAY', mode:mode, status:status, id:id, rand:parseInt(Math.random()*99999999)}, function(results) {
		var result = results.split('~');
		obj.parentNode.innerHTML=result[0];		
		jQuery('#LBL_INFO').html(NotifyThis(result[1], 'success'));
		InitNotifyClose();
	});
/*	.error(function() {
		jQuery('#LBL_INFO').html(NotifyThis('Error Occured When Making This Request', 'error'));
		InitNotifyClose();
	});	// */
}

function ChangeArticleFeature(obj, mode, feature, id, sec_id)
{
		//alert("./includes/ajax.inc.php?response=UPDATE_FEATURE&mode="+mode+"&feature="+feature+'&id='+id+'&sec_id='+sec_id);
	jQuery.get("../includes/ajax.inc.php", {response:'UPDATE_ARTICLE_FEATURE', mode:mode, feature:feature, id:id, sec_id:sec_id, rand:parseInt(Math.random()*99999999)}, function(results) {
		var result = results.split('~');
		obj.parentNode.innerHTML=result[0];		
		jQuery('#LBL_INFO').html(NotifyThis(result[1], 'success'));
		InitNotifyClose();
	});

}	
function ChangeFeature(obj, mode, feature, id)
{
//alert(mode);
		//alert("../includes/ajax.inc.php?response=UPDATE_EVENT_FEATURE&mode="+mode+"&feature="+feature+"&id="+id);
	jQuery.get("../includes/ajax.inc.php", {response:'UPDATE_FEATURE', mode:mode, feature:feature, id:id, rand:parseInt(Math.random()*99999999)}, function(results) {
		var result = results.split('~');
		obj.parentNode.innerHTML=result[0];		
		jQuery('#LBL_INFO').html(NotifyThis(result[1], 'success'));
		InitNotifyClose();
	});
/*	.error(function() {
		jQuery('#LBL_INFO').html(NotifyThis('Error Occured When Making This Request', 'error'));
		InitNotifyClose();
	});	// */
}
function IsCodeUnique(id, obj, mode, prefix)
{
	var val = obj.value;
	if(!prefix || prefix == "undefined")
		prefix = '';
	
	var url_str = './includes/ajax.inc.php?response=UNIQUE_CODE&id='+id+'&val='+val+'&mode='+mode;
	var myRandom=parseInt(Math.random()*99999999);  // cache buster
	
	http.open("POST", url_str + "&rand=" + myRandom, true);
	http.onreadystatechange = function ()
	{
		if (http.readyState == 4)
		{
			// alert(http.responseText);
			
			var ctrl_obj = document.getElementById(prefix+'code_flag');
			
			if(ctrl_obj)
			{
				ctrl_obj.value = http.responseText;
								
				if(ctrl_obj.value=='0') // unavailable
				{
					obj.style.backgroundColor = "#ffcfcf";
				}
				else
				{
					obj.style.backgroundColor = "#cfffcf";
				}
			}
		}
	};
	http.send(null);
}

function GenerateUniqueCode(id, val, mode, txtcode_id)
{
	var code_obj = document.getElementById(txtcode_id);
	val = str_trim(val);
	
	if(val== '' || !code_obj) //  || code_obj.value!=''
		return false;

	var url_str = './includes/ajax.inc.php?response=GENERATE_UNIQUE_CODE&id='+id+'&val='+val+'&mode='+mode;
	var myRandom=parseInt(Math.random()*99999999);  // cache buster
	
	http.open("POST", url_str + "&rand=" + myRandom, true);
	http.onreadystatechange = function ()
	{
		if (http.readyState == 4)
		{
			if(http.responseText!='0')
				code_obj.value = http.responseText;
		}
	};
	http.send(null);
}

/* */
function ACFind(li, input_id) 
{
	var sValue = 0;
	
	if( li == null ) sValue = 0;	
	else if( !!li.extra ) sValue = li.extra[0]; // if coming from an AJAX call, let's use the CityId as the value
	else sValue = li.selectValue; // otherwise, let's just display the value in the text box
	
	if(input_id)
	{
		var this_id = input_id.substr(0, input_id.length-2)+'name';
		var id_obj = document.getElementById(input_id);
		
		if(id_obj)
			id_obj.value = sValue;
	
		document.getElementById(this_id).select();
	}
}

function ACSelect(li, input_id) 
{
	ACFind(li, input_id);
}

function ACFormat(row) 
{
	return row[0]; // + " (id: " + row[1] + ")";
}

function UpdateRank(str,rank, id)
{
	//var rank = obj.value;
	var url_str = '../includes/ajax.inc.php?response='+str+'_RANK&id='+id+'&rank='+rank;
	var myRandom=parseInt(Math.random()*99999999);  // cache buster

	//alert(url_str);
	http.open("POST", url_str+"&rand=" + myRandom, true);
	http.onreadystatechange = handleHttpSilentResponse;
	http.send(null);	// */
}

function handleHttpSilentResponse() // success! now don't do nething!
{
	if (http.readyState == 4) 
	{
		 //alert(http.responseText);
  	}
}
