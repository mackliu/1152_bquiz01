<?php 
include_once "db.php";
dd($_POST);

if(isset($_POST['id'])){
    foreach($_POST['id'] as $idx => $id){
        if(isset($_POST['del']) && in_array($id,$_POST['del'])){
            $Title->del($id);
        }else{
            /* 1. 設定sh
            2. 更新text */
            $row=$Title->find($id);
            dd($row);
            $row['sh']=(isset($_POST['sh']) && $_POST['sh']==$id)?1:0;
            $row['text']=$_POST['text'][$idx];

            $Title->save($row);
        }
    }
}

to("../back.php");