<?php 
include "db.php";
$DB=new DB('title');
if(!empty($_FILES['img']['tmp_name'])){
    move_uploaded_file($_FILES['img']['tmp_name'],"../upload/".$_FILES['img']['name']);
    $_POST['img']=$_FILES['img']['name'];
}
$_POST['sh']=0;

$DB->save($_POST);

to("../back.php");