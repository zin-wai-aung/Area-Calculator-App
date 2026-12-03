<?php

echo "<pre>";

$saveFolder = "photos";

// print_r($_FILES); 

if(!is_dir($saveFolder)){
  mkdir($saveFolder,0777);
}

// $ext= pathinfo($_FILES["upload"]["name"])["extension"];

// $saveFileName = $saveFolder."/".uniqid().".".$ext;

// if(move_uploaded_file($_FILES["upload"]["tmp_name"],$saveFileName)){
//   header("Location:gallery.php");
// }


// ========
$error = false;

foreach($_FILES["upload"]["name"] as $key=>$name){
  $ext= pathinfo($name)["extension"];
  $saveFileName = $saveFolder."/".uniqid().".".$ext;

  if(!move_uploaded_file($_FILES["upload"]["tmp_name"][$key],$saveFileName)){
    $error = true;
  }
}

if($error === false){
  header("Location:gallery.php");
}


