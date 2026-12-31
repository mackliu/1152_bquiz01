<div style="width:99%; height:87%; margin:auto; overflow:auto; border:#666 1px solid;">
    <p class="t cent botli">最新消息資料管理</p>
    <form action="./api/edit.php" method="post">
        <table width="100%">
            <tbody>
                <tr class="yel">
                    <td width="68%">最新消息資料內容</td>
                    <td width="7%">顯示</td>
                    <td width="7%">刪除</td>
                </tr>
                <?php 
                
            $rows=${ucfirst($do)}->all();
            foreach($rows as $row):
            ?>
                <tr>
                    <td>
                        <textarea type="text" name="text[]" style="width:95%;height:45px"><?= $row['text']; ?></textarea>

                    </td>
                    <td>
                        <input type="checkbox" name="sh[]" value="<?= $row['id']; ?>"
                            <?=($row['sh']==1)?"checked":"";?>>

                    </td>
                    <td>
                        <input type="hidden" name="id[]" value="<?= $row['id']; ?>">
                        <input type="checkbox" name="del[]" value="<?= $row['id']; ?>">
                    </td>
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
                            onclick="op('#cover','#cvr','./modal/<?= $do ?>.php?table=<?= $do ?>')" value="新增最新消息資料"></td>
                    <td class="cent">
                        <input type="hidden" name='table' value="<?= $do ?>">
                        <input type="submit" value="修改確定"><input type="reset" value="重置">
                    </td>
                </tr>
            </tbody>
        </table>

    </form>
</div>