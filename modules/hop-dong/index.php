<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold"><i class="fas fa-file-contract"></i> Danh sách hợp đồng</h4>
        <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Thêm Hợp Đồng</a>
    </div>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Nhân viên</th>
                <th>Ngày ký</th>
                <th>Tổng giá trị</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "
            SELECT h.*, k.ten_khach_hang, nv.ma_nhan_vien, nv.ho_ten
            FROM hop_dong h
            LEFT JOIN khach_hang k ON h.khach_hang_id = k.id
            LEFT JOIN nhan_vien nv ON h.nhan_vien_id = nv.id
            ORDER BY h.id DESC
        ";
        $rs = $conn->query($sql);

        if ($rs && $rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
                $nhan_vien_text = trim(($row['ma_nhan_vien'] ?? '') . ' - ' . ($row['ho_ten'] ?? ''), ' -');
        ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td class="fw-bold text-primary"><?= htmlspecialchars($row['ten_khach_hang'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($nhan_vien_text !== '' ? $nhan_vien_text : 'N/A') ?></td>
                <td><?= date('d/m/Y', strtotime($row['ngay_ky'])) ?></td>
                <td class="text-danger fw-bold"><?= number_format((float)$row['tong_gia_tri_hop_dong']) ?> đ</td>
                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['trang_thai']) ?></span></td>
                <td>
                    <a href="detail.php?id=<?= (int)$row['id'] ?>" class="btn btn-info btn-sm text-white">Xem</a>
                    <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa hợp đồng này?')">Xóa</a>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="7" class="text-muted">Chưa có hợp đồng nào</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>
</body>
</html>