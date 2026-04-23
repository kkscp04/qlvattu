<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

$q_phieu = $conn->query("
    SELECT pn.*, ncc.tenNCC, nv.ma_nhan_vien, nv.ho_ten
    FROM phieu_nhap pn
    LEFT JOIN nha_cung_cap ncc ON pn.nha_cung_cap_id = ncc.id
    LEFT JOIN nhan_vien nv ON pn.nhan_vien_id = nv.id
    WHERE pn.id = $id
");
if ($q_phieu->num_rows === 0) {
    echo 'Phieu khong ton tai';
    exit;
}
$phieu = $q_phieu->fetch_assoc();

$q_ct = $conn->query("
    SELECT ct.*, v.ten_vat_tu, d.ten_don_vi
    FROM chi_tiet_phieu_nhap ct
    JOIN vat_tu v ON ct.vat_tu_id = v.id
    LEFT JOIN don_vi_tinh d ON v.don_vi_id = d.id
    WHERE ct.phieu_nhap_id = $id
");

$nhan_vien_text = trim(($phieu['ma_nhan_vien'] ?? '') . ' - ' . ($phieu['ho_ten'] ?? ''), ' -');
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-4 border-bottom pb-3">
        <div>
            <h4 class="fw-bold text-primary"><i class="fas fa-file-invoice"></i> Chi Tiet Phieu Nhap</h4>
            <span class="text-muted">So phieu: <strong><?= htmlspecialchars($phieu['so_phieu']) ?></strong></span>
        </div>
        <div>
            <a href="edit.php?id=<?= $id ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Sua Phieu</a>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lai</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <p><strong>Ngay nhap:</strong> <?= date('d/m/Y', strtotime($phieu['ngay_nhap'])) ?></p>
            <p><strong>Nha cung cap:</strong> <?= htmlspecialchars($phieu['tenNCC'] ?? '') ?></p>
        </div>
        <div class="col-md-6">
            <p><strong>Nhan vien:</strong> <?= htmlspecialchars($nhan_vien_text) ?></p>
            <p><strong>Ghi chu:</strong> <?= htmlspecialchars($phieu['ghi_chu']) ?></p>
        </div>
    </div>

    <h5 class="fw-bold mb-3"><i class="fas fa-list"></i> Danh sach vat tu</h5>
    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>Ten vat tu</th>
                <th>Don vi</th>
                <th>So luong</th>
                <th>Don gia</th>
                <th>Thanh tien</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($ct = $q_ct->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($ct['ten_vat_tu']) ?></td>
                <td><?= htmlspecialchars($ct['ten_don_vi'] ?? '') ?></td>
                <td><?= (int) $ct['so_luong'] ?></td>
                <td><?= number_format($ct['don_gia']) ?> d</td>
                <td class="fw-bold text-danger"><?= number_format($ct['thanh_tien']) ?> d</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="text-end mt-3">
        <h5 class="fw-bold text-danger">Tong tien: <?= number_format($phieu['tong_tien']) ?> d</h5>
    </div>
</div>

</div>
</body>
</html>
