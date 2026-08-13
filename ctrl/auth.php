<?php
$NO_REDIRECT = 1;
require_once('../includes/common.php');

if($_SERVER['REQUEST_METHOD']=="POST")
{   
    ####################################################################################
    // First, make sure the form was posted from a browser.
    // For basic web-forms, we don't care about anything  other than requests from a browser:    
    if(!isset($_SERVER['HTTP_USER_AGENT']))
        ForceOut(5);
    
    // Make sure the form was indeed POST'ed: (requires your html form to use: action="post") 
    if(!$_SERVER['REQUEST_METHOD'] == "POST")
        ForceOut(5);

    #########################################################################################  
    if(isset($_POST["txtuname"]) && isset($_POST["txtpassword"])) // && isset($_POST["btnlogin"]))
    {   
        $txtuname = db_input($_POST["txtuname"]);
        $txtpassword = htmlspecialchars_decode(db_input($_POST["txtpassword"]));
        $password = md5($txtpassword);

        $ret=0; //error flag

        if($txtpassword=='')   
            ForceOut(8);
        elseif($txtuname=='')   
            ForceOut(7);
        else
        {
            $q = "select iUID, vName, vPassword, iLevel from users where vLogin='$txtuname' and cStatus='A'";
            $r = sql_query($q, 'AUTH.61');
            
            if(sql_num_rows($r))
            {
                list($u_id, $u_name, $u_pass, $u_level) = sql_fetch_row($r);
                /*echo $u_pass.'<=>'.$password;
                exit;*/
                $ret = ($u_pass==$password)? 1: -1; // 1 - txtpassword Matches ::  -1 - txtpassword MisMatch
                
            }
            else
                $ret=-2;    //No User Found

            if($ret == -1 || $ret == -2)
            {
               // LogAttempt($txtuname, 'F', 'Wrong User Name');
                ForceOut(4);    
            }
            elseif($ret == 1)
            {           
                //echo '1';exit;
                session_destroy();
                session_start();
                session_regenerate_id();
                ${PROJ_SESSION_ID} = new userdat;
                
                $randomtoken = base64_encode(uniqid(rand(), true));
                
                $_SESSION[PROJ_SESSION_ID] = new userdat;
                $_SESSION[PROJ_SESSION_ID]->log_time = NOW2;    
                $_SESSION[PROJ_SESSION_ID]->log_stat = "A"; 
                $_SESSION[PROJ_SESSION_ID]->user_id = $u_id;    
                $_SESSION[PROJ_SESSION_ID]->user_name = $u_name;    
                $_SESSION[PROJ_SESSION_ID]->user_level = $u_level;
                $_SESSION[PROJ_SESSION_ID]->sess = session_id();
                $_SESSION[PROJ_SESSION_ID]->rmadr = $_SERVER['REMOTE_ADDR'];
                $_SESSION[PROJ_SESSION_ID]->lhs_menu = true;
                $_SESSION[PROJ_SESSION_ID]->sess_token = $randomtoken;
                $_SESSION[PROJ_SESSION_ID]->sess_active = 'Y';

              //  LogAttempt($txtuname, 'S', 'Logged');

                //$q = "update users set dtLastLogin='".NOW."', vLastLoginIP='".$_SERVER['REMOTE_ADDR']."', vToken='$randomtoken', cActive='Y' where iUserID=$u_id";
                //$r = sql_query($q, 'AUTH.78');
                if($u_level == '2'){
                header("location:job_disp.php");
                } else {
                header("location:solution_disp.php");    
                }
            }
        }
    }
    else
        ForceOut(4);
}
else
{
    session_destroy(); // destroy all data in session
    die("Forbidden - You are not authorized to view this page");
    exit;
}

?>