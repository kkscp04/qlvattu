<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $so = $conn->real_escape_string($_POST['so_hoa_don'] ?? '');
    $dh = (int)($_POST['don_hang_id'] ?? 0);
    $kh = (int)($_POST['khach_hang_id'] ?? 0);
    $nv = (int)($_POST['nhan_vien_id'] ?? 0);
    $ngay = $conn->real_escape_string($_POST['ngay_tao'] ?? date('Y-m-d'));
    $loai = $conn->real_escape_string($_POST['loai_hoa_don'] ?? 'Bán hàng');
    $dc = $conn->real_escape_string($_POST['dia_chi'] ?? '');
    $truoc = (float)($_POST['tong_tien_truoc_thue'] ?? 0);
    $vat = (int)($_POST['thue_vat'] ?? 0);
    $tien_thue = (float)($_POST['tien_thue'] ?? ($truoc * $vat / 100));
    $tong = (float)($_POST['tong_tien'] ?? ($truoc + $tien_thue));
    $pttt = $conn->real_escape_string($_POST['phuong_thuc_thanh_toan'] ?? 'Tiền mặt');
    $tt = $conn->real_escape_string($_POST['trang_thai'] ?? 'Chưa thanh toán');
    $ntt = !empty($_POST['ngay_thanh_toan']) ? "'" . $conn->real_escape_string($_POST['ngay_thanh_toan']) . " 00:00:00'" : "NULL";
    $note = $conn->real_escape_string($_POST['ghi_chu'] ?? '');

    if ($so === '' || $dh <= 0 || $kh <= 0 || $nv <= 0) {
        $error = 'Thiếu Số hóa đơn / Đơn hàng / Khách hàng / Nhân viên.';
    } else {
        $sql = "$maHDon = uniqid("HD"); INSERT INTO hoadon(maHDon, 
                    so_hoa_don, don_hang_id, khach_hang_id, nhan_vien_id, ngay_tao,
                    loai_hoa_don, dia_chi, tong_tien_truoc_thue, thue_vat, tien_thue, tong_tien,
                    phuong_thuc_thanh_toan, trang_thai, ngay_thanh_toan, ghi_chu
                ) VALUES (
                    '$so', $dh, $kh, $nv, '{$ngay} 00:00:00',
                    '$loai', '$dc', $truoc, $vat, $tien_thue, $tong,
                    '$pttt', '$tt', $ntt, '$note'
                )";

        if ($conn->query($sql)) {
            header("Location: index.php");
            exit;
        }
        $error = "Lỗi: " . $conn->error;
    }
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <h4 class="fw-bold mb-3">Thêm Hóa Đơn</h4>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-3 mb-3">
                <label>Số HĐ *</label>
                <input name="so_hoa_don" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label>Đơn hàng *</label>
                <select name="don_hang_id" class="form-select" required>
                    <option value="">-- Chọn đơn hàng --</option>
                    <?php
                    $r = $conn->query("SELECT id FROM don_hang ORDER BY id DESC");
                    while ($x = $r->fetch_assoc()) {
                        echo "<option value='{$x['id']}'>DH#{$x['id']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Khách hàng *</label>
                <select name="khach_hang_id" class="form-select" required>
                    <option value="">-- Chọn khách hàng --</option>
                    <?php
                    $r = $conn->query("SELECT id,ten_khach_hang FROM khach_hang ORDER BY ten_khach_hang");
                    while ($x = $r->fetch_assoc()) {
                        echo "<option value='{$x['id']}'>" . htmlspecialchars($x['ten_khach_hang']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Nhân viên *</label>
                <select name="nhan_vien_id" class="form-select" required>
                    <option value="">-- Chọn nhân viên --</option>
                    <?php
                    $r = $conn->query("SELECT id,ma_nhan_vien,ho_ten FROM nhan_vien ORDER BY ho_ten");
                    while ($x = $r->fetch_assoc()) {
                        $txt = trim(($x['ma_nhan_vien'] ?? '') . ' - ' . ($x['ho_ten'] ?? ''), ' -');
                        echo "<option value='{$x['id']}'>" . htmlspecialchars($txt) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3 mb-3"><label>Ngày tạo</label><input type="date" name="ngay_tao" class="form-control" value="<?= date('Y-m-d') ?>"></div>
            <div class="col-md-3 mb-3"><label>Loại HĐ</label><input name="loai_hoa_don" class="form-control" value="Bán hàng"></div>
            <div class="col-md-3 mb-3"><label>Trước thuế</label><input type="number" name="tong_tien_truoc_thue" class="form-control" value="0" min="0" step="0.01"></div>
            <div class="col-md-3 mb-3"><label>VAT (%)</label><input type="number" name="thue_vat" class="form-control" value="0" min="0"></div>

            <div class="col-md-3 mb-3"><label>Tiền thuế</label><input type="number" name="tien_thue" class="form-control" value="0" min="0" step="0.01"></div>
            <div class="col-md-3 mb-3"><label>Tổng tiền</label><input type="number" name="tong_tien" class="form-control" value="0" min="0" step="0.01"></div>
            <div class="col-md-3 mb-3">
                <label>Thanh toán</label>
                <select name="phuong_thuc_thanh_toan" class="form-select">
                    <option>Tiền mặt</option>
                    <option>Chuyển khoản</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Trạng thái</label>
                <select name="trang_thai" class="form-select">
                    <option>Chưa thanh toán</option>
                    <option>Đã thanh toán</option>
                </select>
            </div>

            <div class="col-md-6 mb-3"><label>Địa chỉ</label><input name="dia_chi" class="form-control"></div>
            <div class="col-md-3 mb-3"><label>Ngày thanh toán</label><input type="date" name="ngay_thanh_toan" class="form-control"></div>
            <div class="col-md-3 mb-3"><label>Ghi chú</label><input name="ghi_chu" class="form-control"></div>
        </div>

        <button class="btn btn-success">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

</div>
</body>
</html>