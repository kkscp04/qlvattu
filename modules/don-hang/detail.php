<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = (int)$_GET['id'];

$dh = $conn->query("
    SELECT d.*, k.ten_khach_hang, nv.ma_nhan_vien, nv.ho_ten
    FROM don_hang d
    LEFT JOIN khach_hang k ON d.khach_hang_id = k.id
    LEFT JOIN nhan_vien nv ON d.nhan_vien_id = nv.id
    WHERE d.id = $id
")->fetch_assoc();

if (!$dh) { echo "Không tìm thấy đơn hàng"; exit; }

$ct = $conn->query("
    SELECT c.*, v.ten_vat_tu
    FROM chi_tiet_don_hang c
    JOIN vat_tu v ON c.vat_tu_id = v.id
    WHERE c.don_hang_id = $id
");
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">Chi tiết Đơn Hàng #<?= $id ?></h4>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </div>

    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($dh['ten_khach_hang'] ?? 'N/A') ?></p>
    <p><strong>Nhân viên:</strong> <?= htmlspecialchars(trim(($dh['ma_nhan_vien'] ?? '') . ' - ' . ($dh['ho_ten'] ?? ''), ' -')) ?></p>
    <p><strong>Ngày đặt:</strong> <?= date('d/m/Y', strtotime($dh['ngay_dat_hang'])) ?></p>
    <p><strong>Trạng thái:</strong> <?= htmlspecialchars($dh['trang_thai']) ?></p>
    <p><strong>Tiền cọc:</strong> <?= number_format((float)$dh['tien_dat_coc']) ?> đ</p>
    <p><strong>Tổng tiền:</strong> <span class="text-danger fw-bold"><?= number_format((float)$dh['tong_tien']) ?> đ</span></p>
    <p><strong>Ghi chú:</strong> <?= htmlspecialchars($dh['ghi_chu']) ?></p>

    <table class="table table-bordered text-center align-middle mt-3">
        <thead class="table-light">
            <tr><th>STT</th><th>Vật tư</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr>
        </thead>
        <tbody>
            <?php $i=1; while($r=$ct->fetch_assoc()){ ?>
            <tr>
                <td><?= $i++ ?></td>
                <td class="text-start"><?= htmlspecialchars($r['ten_vat_tu']) ?></td>
                <td><?= (int)$r['so_luong'] ?></td>
                <td><?= number_format((float)$r['don_gia']) ?> đ</td>
                <td class="text-danger fw-bold"><?= number_format((float)$r['thanh_tien']) ?> đ</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</div></body></html>