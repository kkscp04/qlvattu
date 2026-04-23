<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold"><i class="fas fa-file-import"></i> Danh sach phieu nhap</h4>
        <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Tao Phieu Nhap</a>
    </div>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>So Phieu</th>
                <th>Ngay Nhap</th>
                <th>Nha Cung Cap</th>
                <th>Nhan Vien</th>
                <th>Tong Tien</th>
                <th>Ghi Chu</th>
                <th>Hanh Dong</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $sql = "
            SELECT pn.*, ncc.tenNCC, nv.ma_nhan_vien, nv.ho_ten
            FROM phieu_nhap pn
            LEFT JOIN nha_cung_cap ncc ON pn.nha_cung_cap_id = ncc.id
            LEFT JOIN nhan_vien nv ON pn.nhan_vien_id = nv.id
            ORDER BY pn.ngay_nhap DESC, pn.id DESC
        ";
        $rs = $conn->query($sql);
        if ($rs && $rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
                $nhan_vien_text = trim(($row['ma_nhan_vien'] ?? '') . ' - ' . ($row['ho_ten'] ?? ''), ' -');
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td class="fw-bold text-primary"><?= htmlspecialchars($row['so_phieu']) ?></td>
            <td><?= date('d/m/Y', strtotime($row['ngay_nhap'])) ?></td>
            <td><?= htmlspecialchars($row['tenNCC'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($nhan_vien_text !== '' ? $nhan_vien_text : 'N/A') ?></td>
            <td class="text-danger fw-bold"><?= number_format($row['tong_tien']) ?> d</td>
            <td><?= htmlspecialchars($row['ghi_chu']) ?></td>
            <td>
                <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm text-white">Xem</a>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sua</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Ban co chac muon xoa phieu nhap nay?')">Xoa</a>
            </td>
        </tr>
        <?php } } else { ?>
            <tr>
                <td colspan="8" class="text-muted">Chua co phieu nhap nao</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</div>
</body>
</html>
