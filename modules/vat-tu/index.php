<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">Danh sách vật tư</h4>
        <a href="create.php" class="btn btn-success">+ Thêm</a>
    </div>

    <table class="table table-bordered table-hover text-center">
        <thead class="table-primary">
            <tr>
                <th>Tên</th>
                <th>Danh mục</th>
                <th>Loại</th>
                <th>Đơn vị</th>
                <th>Giá bán</th>
                <th>Số lượng</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $sql = "SELECT vt.*, l.ten_loai, d.ten_don_vi, dm.ten_danh_muc
                FROM vat_tu vt
                JOIN loai_vat_tu l ON vt.loai_id = l.id
                JOIN danh_muc dm ON l.danh_muc_id = dm.id
                JOIN don_vi_tinh d ON vt.don_vi_id = d.id";

        $rs = $conn->query($sql);

        while($row = $rs->fetch_assoc()){
        ?>
        <tr>
            <td><?= $row['ten_vat_tu'] ?></td>
            <td><?= $row['ten_danh_muc'] ?></td>
            <td><?= $row['ten_loai'] ?></td>
            <td><?= $row['ten_don_vi'] ?></td>
            <td class="text-danger fw-bold"><?= number_format($row['gia_ban']) ?> đ</td>
            <td><?= $row['so_luong'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" 
                class="btn btn-warning btn-sm">Sửa</a>
                <a href="delete.php?id=<?= $row['id'] ?>" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Bạn có chắc muốn xoá vật tư này?')">Xoá</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</div>
</body>
</html>
