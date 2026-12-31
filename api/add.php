<?php 
include "db.php";

$table=$_POST['table'];
$db=ucfirst($table);

unset($_POST['table']);

if(!empty($_FILES['img']['tmp_name'])){
    move_uploaded_file($_FILES['img']['tmp_name'],"../upload/".$_FILES['img']['name']);
    $_POST['img']=$_FILES['img']['name'];
}

switch($table){
    case 'title':
        $_POST['sh']=0;
    break;
    case 'admin';
    break;
    default:
        $_POST['sh']=1;
    
}

$$db->save($_POST);

to("../back.php?do=".$table);