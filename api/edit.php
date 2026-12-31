<?php 
include_once "db.php";

$table=$_POST['table'];
$db=${ucfirst($table)};

if(isset($_POST['id'])){
    foreach($_POST['id'] as $idx => $id){
        if(isset($_POST['del']) && in_array($id,$_POST['del'])){
            $db->del($id);
        }else{
            /* 1. 設定sh
            2. 更新text */
            $row=$db->find($id);
            //dd($row);
            switch($table){
                case "title":
                    $row['sh']=(isset($_POST['sh']) && $_POST['sh']==$id)?1:0;
                    $row['text']=$_POST['text'][$idx];
                break;
                case "admin":
                    $row['acc']=$_POST['acc'][$idx];
                    $row['pw']=$_POST['pw'][$idx];
                break;
                case "menu":
                    $row['name']=$_POST['name'][$idx];
                    $row['url']=$_POST['url'][$idx];
                    $row['sh']=(isset($_POST['sh']) && in_array($id,$_POST['sh']))?1:0;
                break;
                case 'mvim':
                case 'image':
                    $row['sh']=(isset($_POST['sh']) && in_array($id,$_POST['sh']))?1:0;
                break;
                default:
                    $row['sh']=(isset($_POST['sh']) && in_array($id,$_POST['sh']))?1:0;
                    $row['text']=$_POST['text'][$idx];
            }

           $db->save($row);
        }
    }
}

to("../back.php?do=".$table);