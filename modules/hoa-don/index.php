<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold"><i class="fas fa-file-invoice-dollar"></i> Danh sách hóa đơn</h4>
        <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Thêm Hóa Đơn</a>
    </div>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Số hóa đơn</th>
                <th>Đơn hàng</th>
                <th>Khách hàng</th>
                <th>Nhân viên</th>
                <th>Ngày tạo</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "
            SELECT h.*, 
                   d.id AS ma_don_hang,
                   k.ten_khach_hang,
                   nv.ma_nhan_vien, nv.ho_ten
            FROM hoadon h
            LEFT JOIN don_hang d ON h.maDH = d.id
            LEFT JOIN khach_hang k ON h.maCNKH = k.id
            LEFT JOIN nhan_vien nv ON h.maNV_Lap = nv.id
            ORDER BY h.ngaytao DESC
        ";
        $rs = $conn->query($sql);

        if ($rs && $rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
                $nv_text = trim(($row['ma_nhan_vien'] ?? '') . ' - ' . ($row['ho_ten'] ?? ''), ' -');
        ?>
            <tr>
                <td><?= (int)$row['maHDon'] ?></td>
                <td class="fw-bold text-primary"><?= htmlspecialchars($row['sohoadon']) ?></td>
                <td><?= $row['ma_don_hang'] ? ('DH#' . (int)$row['ma_don_hang']) : 'N/A' ?></td>
                <td><?= htmlspecialchars($row['ten_khach_hang'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($nv_text !== '' ? $nv_text : 'N/A') ?></td>
                <td><?= !empty($row['ngaytao']) ? date('d/m/Y', strtotime($row['ngaytao'])) : '' ?></td>
                <td class="text-danger fw-bold"><?= number_format((float)$row['tongtien']) ?> đ</td>
                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['trangthai'] ?? '') ?></span></td>
                <td>
                    <a href="detail.php?id=<?= (int)$row['maHDon'] ?>" class="btn btn-info btn-sm text-white">Xem</a>
                    <a href="edit.php?id=<?= (int)$row['maHDon'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="delete.php?id=<?= (int)$row['maHDon'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa hóa đơn này?')">Xóa</a>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="9" class="text-muted">Chưa có hóa đơn nào</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>
</body>
</html>