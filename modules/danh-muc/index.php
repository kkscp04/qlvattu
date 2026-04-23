<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">Danh sách danh mục</h4>
        <a href="create.php" class="btn btn-success">+ Thêm</a>
    </div>

    <table class="table table-bordered table-hover text-center">
        <thead class="table-primary">
            <tr>
                <th>Tên</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $rs = $conn->query("SELECT * FROM danh_muc");

        while ($row = $rs->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $row['ten_danh_muc'] ?></td>
            <td><?= $row['mo_ta'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">Xóa</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</div>
</body>
</html>
