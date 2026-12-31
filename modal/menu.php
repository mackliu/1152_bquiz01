<h2>新增主選單</h2>
<hr>
<form action="./api/add.php" method="post" enctype="multipart/form-data">
    <table>
        <tr>
            <td>主選單名稱：</td>
            <td><input type="text" name="name" id=""></td>
        </tr>
        <tr>
            <td>選單連結網址：</td>
            <td><input type="text" name="url" id=""></td>
        </tr>
    </table>
    <div>
        <input type="hidden" name="main_id" value='0'>
        <input type="hidden" name="table" value="<?= $_GET['table'] ?>">
        <input type="submit" value="新增">
        <input type="reset" value="重置">
    </div>
</form>