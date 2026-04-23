<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = (int)$_GET['id'];

$hd = $conn->query("
    SELECT h.*, k.ten_khach_hang, nv.ma_nhan_vien, nv.ho_ten
    FROM hop_dong h
    LEFT JOIN khach_hang k ON h.khach_hang_id = k.id
    LEFT JOIN nhan_vien nv ON h.nhan_vien_id = nv.id
    WHERE h.id = $id
")->fetch_assoc();

if (!$hd) { echo "Không tìm thấy hợp đồng"; exit; }

$ct = $conn->query("
    SELECT ct.*, v.ten_vat_tu
    FROM chi_tiet_hop_dong ct
    JOIN vat_tu v ON ct.vat_tu_id = v.id
    WHERE ct.hop_dong_id = $id
");
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">Chi tiết Hợp Đồng #<?= $id ?></h4>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </div>

    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($hd['ten_khach_hang'] ?? 'N/A') ?></p>
    <p><strong>Nhân viên:</strong> <?= htmlspecialchars(trim(($hd['ma_nhan_vien'] ?? '') . ' - ' . ($hd['ho_ten'] ?? ''), ' -')) ?></p>
    <p><strong>Ngày ký:</strong> <?= date('d/m/Y', strtotime($hd['ngay_ky'])) ?></p>
    <p><strong>Trạng thái:</strong> <?= htmlspecialchars($hd['trang_thai']) ?></p>
    <p><strong>Tổng tiền:</strong> <span class="text-danger fw-bold"><?= number_format((float)$hd['tong_gia_tri_hop_dong']) ?> đ</span></p>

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