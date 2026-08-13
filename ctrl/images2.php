<?php
require_once('../includes/common.php');
require_once('../includes/thumbnail.php');

$PAGE_TITLE = 'Images';

  $file_name = $_POST['src']; // $src = $_POST['src'];

        if(unlink($file_name))
        {
            echo 'File Delete Successfully';
        }

?>