<?php
	require_once('../includes/common.php');
	require_once("../includes/userdat.php");
	session_destroy();
	
	header("location: index.php");
	exit;
?>