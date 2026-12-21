<?php 

switch($_GET['do']){
    case 'title';
?>
<h2>新增標題區圖片</h2>
<hr>
<table>
    <tr>
        <td>標題區圖片：</td>
        <td><input type="file" name="" id=""></td>
    </tr>
    <tr>
        <td>標題區替代文字：</td>
        <td><input type="text"></td>
    </tr>
</table>
<div><input type="submit" value="新增"><input type="reset" value="重置"></div>
<?php 
    break;
}

