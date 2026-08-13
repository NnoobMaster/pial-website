<?php
require_once('../includes/common.php');
require_once('../includes/thumbnail.php');

$PAGE_TITLE = 'Images';

if(is_uploaded_file($_FILES["image"]["tmp_name"]))
{
	$uploaded_pic = $_FILES["image"]["name"];
	$name = basename($_FILES['image']['name']);
	$file_type = $_FILES['image']['type'];
	$size = $_FILES['image']['size'];
	$extension = substr($name, strrpos($name, '.') + 1);

	if(IsValidFile($file_type, $extension, 'P') && $size<=3000000)
	{
		$pic_name = $_FILES['image']['name'];
		$newname = NOW3.'~'.NormalizeFilename($pic_name);
		$dir = opendir(MANUAL_IMAGES_UPLOAD);
		copy($_FILES["image"]["tmp_name"], MANUAL_IMAGES_UPLOAD.$newname);
		closedir($dir);		// close the directory
 
 		echo MANUAL_IMAGES_PATH.$newname;
		exit;
	}
}
?>