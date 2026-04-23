<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold"><i class="fas fa-file-invoice"></i> Danh sách đơn hàng</h4>
        <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Thêm Đơn Hàng</a>
    </div>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Nhân viên</th>
                <th>Ngày đặt</th>
                <th>Tiền cọc</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "
            SELECT d.*, k.ten_khach_hang, nv.ma_nhan_vien, nv.ho_ten
            FROM don_hang d
            LEFT JOIN khach_hang k ON d.khach_hang_id = k.id
            LEFT JOIN nhan_vien nv ON d.nhan_vien_id = nv.id
            ORDER BY d.id DESC
        ";
        $rs = $conn->query($sql);

        if ($rs && $rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
                $nv_text = trim(($row['ma_nhan_vien'] ?? '') . ' - ' . ($row['ho_ten'] ?? ''), ' -');
        ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td class="fw-bold text-primary"><?= htmlspecialchars($row['ten_khach_hang'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($nv_text !== '' ? $nv_text : 'N/A') ?></td>
                <td><?= date('d/m/Y', strtotime($row['ngay_dat_hang'])) ?></td>
                <td><?= number_format((float)$row['tien_dat_coc']) ?> đ</td>
                <td class="text-danger fw-bold"><?= number_format((float)$row['tong_tien']) ?> đ</td>
                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['trang_thai']) ?></span></td>
                <td>
                    <a href="detail.php?id=<?= (int)$row['id'] ?>" class="btn btn-info btn-sm text-white">Xem</a>
                    <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này?')">Xóa</a>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr><td colspan="8" class="text-muted">Chưa có đơn hàng nào</td></tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>
</body>
</html>