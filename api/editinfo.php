<?php

include_once "db.php";
$table=$_POST['table'];
$db=${ucfirst($table)};
$db->save(['id'=>1,$table=>$_POST[$table]]);

to("../back.php?do=".$table);
