<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold"><i class="fas fa-users"></i> Danh sách khách hàng</h4>
        <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Thêm Khách Hàng</a>
    </div>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Tên Khách Hàng</th>
                <th>Điện Thoại</th>
                <th>Địa Chỉ</th>
                <th>Loại Khách Hàng</th>
                <th>Hành Động</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $rs = $conn->query("SELECT * FROM khach_hang ORDER BY id DESC");
        if ($rs && $rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td class="fw-bold text-primary"><?= htmlspecialchars($row['ten_khach_hang']) ?></td>
            <td><?= htmlspecialchars($row['dien_thoai']) ?></td>
            <td><?= htmlspecialchars($row['dia_chi']) ?></td>
            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['loai_khach_hang']) ?></span></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm text-dark"><i class="fas fa-edit"></i> Sửa</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm text-white" onclick="return confirm('Xác nhận xóa khách hàng này?')"><i class="fas fa-trash"></i> Xóa</a>
            </td>
        </tr>
        <?php } } else { ?>
            <tr>
                <td colspan="6" class="text-muted">Chưa có khách hàng nào</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</div>
</body>
</html>
