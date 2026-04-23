<?php 
    require_once __DIR__ . '/../../bootstrap.php'; 
    require_once APP_ROOT . '/shared/layout.php'; 
    ?>

    <div class="card p-4">

    <h4>Loại vật tư</h4>
    <a href="create.php" class="btn btn-success mb-2">+ Thêm</a>

    <table class="table table-bordered text-center">

    <tr>
        <th>ID</th>
        <th>Tên loại</th>
        <th>Danh mục</th>
        <th></th>
    </tr>

    <?php
    $sql = "SELECT l.*, dm.ten_danh_muc 
    FROM loai_vat_tu l
    JOIN danh_muc dm ON l.danh_muc_id = dm.id";

    $rs = $conn->query($sql);

    while($r = $rs->fetch_assoc()){
    ?>

    <tr>
        <td><?= $r['id'] ?></td>
        <td><?= $r['ten_loai'] ?></td>
        <td><?= $r['ten_danh_muc'] ?></td>
        <td>
            <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
            <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-danger">Xoá</a>
        </td>
    </tr>

    <?php } ?>

    </table>
    </div>

</div>
</body>
</html>

