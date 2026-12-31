<div style="width:99%; height:87%; margin:auto; overflow:auto; border:#666 1px solid;">
    <p class="t cent botli">選單管理</p>
    <form action="./api/edit.php" method="post">
        <table width="100%">
            <tbody>
                <tr class="yel">
                    <td width="25%">主選單名稱</td>
                    <td width="25%">選單連結網址</td>
                    <td width="10%">次選單數</td>
                    <td width="10%">顯示</td>
                    <td width="10%">刪除</td>
                    <td></td>
                </tr>
                <?php 
            $rows=${ucfirst($do)}->all();
            foreach($rows as $row):
            ?>
                <tr>
                    <td>
                        <input type="text" name="name[]" value="<?= $row['name']; ?>" style="width:95%">
                    </td>
                    <td>
                        <input type="text" name="url[]" value="<?= $row['url']; ?>" style="width:95%">
                    </td>
                    <td></td>
                    <td>
                        <input type="checkbox" name="sh[]" value="<?= $row['id']; ?>" <?=($row['sh']==1)?"checked":"";?>>
                    </td>
                    <td>
                        <input type="hidden" name="id[]" value="<?= $row['id']; ?>">
                        <input type="checkbox" name="del[]" value="<?= $row['id']; ?>">
                    </td>
                    <td><button type='button'
                            onclick="op('#cover','#cvr','./modal/update_<?= $do ?>.php?id=<?= $row['id']; ?>')">編輯次選單</button></td>
                </tr>
                <?php 
            endforeach;
            ?>
            </tbody>
        </table>
        <table style="margin-top:40px; width:70%;">
            <tbody>
                <tr>
                    <td width="200px"><input type="button"
                            onclick="op('#cover','#cvr','./modal/<?= $do ?>.php?table=<?= $do ?>')" value="新增主選單"></td>
                    <td class="cent">
                        <input type="hidden" name='table' value="<?= $do ?>">
                        <input type="submit" value="修改確定"><input type="reset" value="重置">
                    </td>
                </tr>
            </tbody>
        </table>

    </form>
</div>