<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $conn->real_escape_string($_GET['id']);

$sql = "
    SELECT h.*, d.id AS ma_don_hang, k.ten_khach_hang, nv.ma_nhan_vien, nv.ho_ten
    FROM hoadon h
    LEFT JOIN don_hang d ON h.maDH = d.id
    LEFT JOIN khach_hang k ON h.maCNKH = k.id
    LEFT JOIN nhan_vien nv ON h.maNV_Lap = nv.id
    WHERE h.maHDon = '$id'
";
$row = $conn->query($sql)->fetch_assoc();
if (!$row) { echo "Không tìm thấy hóa đơn"; exit; }

$nv = trim(($row['ma_nhan_vien'] ?? '') . ' - ' . ($row['ho_ten'] ?? ''), ' -');
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">Chi tiết Hóa Đơn #<?= htmlspecialchars($row['maHDon']) ?></h4>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </div>

    <p><strong>Số hóa đơn:</strong> <?= htmlspecialchars($row['sohoadon']) ?></p>
    <p><strong>Đơn hàng:</strong> <?= $row['maDH'] ? 'DH#' . (int)$row['maDH'] : 'N/A' ?></p>
    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($row['ten_khach_hang'] ?? 'N/A') ?></p>
    <p><strong>Nhân viên:</strong> <?= htmlspecialchars($nv ?: 'N/A') ?></p>
    <p><strong>Ngày tạo:</strong> <?= !empty($row['ngaytao']) ? date('d/m/Y', strtotime($row['ngaytao'])) : '' ?></p>
    <p><strong>Loại hóa đơn:</strong> <?= htmlspecialchars($row['loaihoadon']) ?></p>
    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($row['diachi']) ?></p>
    <p><strong>Tổng trước thuế:</strong> <?= number_format((float)$row['tongtientruocthue']) ?> đ</p>
    <p><strong>VAT:</strong> <?= (int)$row['thuevat'] ?>%</p>
    <p><strong>Tiền thuế:</strong> <?= number_format((float)$row['tienthue']) ?> đ</p>
    <p><strong>Tổng tiền:</strong> <span class="text-danger fw-bold"><?= number_format((float)$row['tongtien']) ?> đ</span></p>
    <p><strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($row['phuongthucthanhtoan']) ?></p>
    <p><strong>Trạng thái:</strong> <?= htmlspecialchars($row['trangthai']) ?></p>
    <p><strong>Ngày thanh toán:</strong> <?= !empty($row['ngaythanhtoan']) ? date('d/m/Y', strtotime($row['ngaythanhtoan'])) : 'N/A' ?></p>
    <p><strong>Ghi chú:</strong> <?= htmlspecialchars($row['ghichu']) ?></p>
</div>

</div></body></html>