<?php 
include_once "db.php";

if(isset($_POST['id'])){
    foreach($_POST['id'] as $idx => $id){
        if(isset($_POST['del']) && in_array($id,$_POST['del'])){
            $Ad->del($id);
        }else{
            /* 1. 設定sh
            2. 更新text */
            $row=$Ad->find($id);
            //dd($row);
            $row['sh']=(isset($_POST['sh']) && in_array($id,$_POST['sh']))?1:0;
            $row['text']=$_POST['text'][$idx];

            $Ad->save($row);
        }
    }
}

to("../back.php?do=ad");