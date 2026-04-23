<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $conn->real_escape_string($_GET['id']);

$row = $conn->query("SELECT * FROM hoadon WHERE maHDon = '$id'")->fetch_assoc();
if (!$row) { echo "Không tìm thấy hóa đơn"; exit; }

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
    $tien_thue = (float)($_POST['tien_thue'] ?? 0);
    $tong = (float)($_POST['tong_tien'] ?? 0);
    $pttt = $conn->real_escape_string($_POST['phuong_thuc_thanh_toan'] ?? 'Tiền mặt');
    $tt = $conn->real_escape_string($_POST['trang_thai'] ?? 'Chưa thanh toán');
    $ntt = !empty($_POST['ngay_thanh_toan']) ? "'" . $conn->real_escape_string($_POST['ngay_thanh_toan']) . " 00:00:00'" : "NULL";
    $note = $conn->real_escape_string($_POST['ghi_chu'] ?? '');

    if ($so === '' || $kh <= 0 || $nv <= 0) {
        $error = "Thiếu Số hóa đơn / Khách hàng / Nhân viên.";
    } else {
        $sql = "UPDATE hoadon SET
                so_hoa_don='$so',
                don_hang_id=" . ($dh > 0 ? $dh : "NULL") . ",
                khach_hang_id=$kh,
                nhan_vien_id=$nv,
                ngay_tao='{$ngay} 00:00:00',
                loai_hoa_don='$loai',
                dia_chi='$dc',
                tong_tien_truoc_thue=$truoc,
                thue_vat=$vat,
                tien_thue=$tien_thue,
                tong_tien=$tong,
                phuong_thuc_thanh_toan='$pttt',
                trang_thai='$tt',
                ngay_thanh_toan=$ntt,
                ghi_chu='$note'
                WHERE maHDon='$id'";

        if ($conn->query($sql)) { header("Location: index.php"); exit; }
        $error = "Lỗi: " . $conn->error;
    }
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <h4 class="fw-bold mb-3">Sửa Hóa Đơn #<?= $id ?></h4>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-3 mb-3"><label>Số HĐ *</label><input name="so_hoa_don" class="form-control" required value="<?= htmlspecialchars($row['sohoadon']) ?>"></div>
            <div class="col-md-3 mb-3"><label>Đơn hàng</label><select name="don_hang_id" class="form-select"><option value="">--</option><?php $r=$conn->query("SELECT id FROM don_hang ORDER BY id DESC"); while($x=$r->fetch_assoc()){ $s=((int)$row['maDH']===(int)$x['id'])?'selected':''; echo "<option value='{$x['id']}' $s>DH#{$x['id']}</option>"; } ?></select></div>
            <div class="col-md-3 mb-3"><label>Khách hàng *</label><select name="khach_hang_id" class="form-select" required><?php $r=$conn->query("SELECT id,ten_khach_hang FROM khach_hang ORDER BY ten_khach_hang"); while($x=$r->fetch_assoc()){ $s=((int)$row['maCNKH']===(int)$x['id'])?'selected':''; echo "<option value='{$x['id']}' $s>".htmlspecialchars($x['ten_khach_hang'])."</option>"; } ?></select></div>
            <div class="col-md-3 mb-3"><label>Nhân viên *</label><select name="nhan_vien_id" class="form-select" required><?php $r=$conn->query("SELECT id,ma_nhan_vien,ho_ten FROM nhan_vien ORDER BY ho_ten"); while($x=$r->fetch_assoc()){ $s=((int)$row['maNV_Lap']===(int)$x['id'])?'selected':''; $t=trim(($x['ma_nhan_vien']??'').' - '.($x['ho_ten']??''),' -'); echo "<option value='{$x['id']}' $s>".htmlspecialchars($t)."</option>"; } ?></select></div>

            <div class="col-md-3 mb-3"><label>Ngày tạo</label><input type="date" name="ngay_tao" class="form-control" value="<?= !empty($row['ngaytao']) ? date('Y-m-d', strtotime($row['ngaytao'])) : date('Y-m-d') ?>"></div>
            <div class="col-md-3 mb-3"><label>Loại HĐ</label><input name="loai_hoa_don" class="form-control" value="<?= htmlspecialchars($row['loaihoadon']) ?>"></div>
            <div class="col-md-3 mb-3"><label>Trước thuế</label><input type="number" name="tong_tien_truoc_thue" class="form-control" min="0" step="0.01" value="<?= $row['tongtientruocthue'] ?>"></div>
            <div class="col-md-3 mb-3"><label>VAT (%)</label><input type="number" name="thue_vat" class="form-control" min="0" value="<?= (int)$row['thuevat'] ?>"></div>

            <div class="col-md-3 mb-3"><label>Tiền thuế</label><input type="number" name="tien_thue" class="form-control" min="0" step="0.01" value="<?= $row['tienthue'] ?>"></div>
            <div class="col-md-3 mb-3"><label>Tổng tiền</label><input type="number" name="tong_tien" class="form-control" min="0" step="0.01" value="<?= $row['tongtien'] ?>"></div>
            <div class="col-md-3 mb-3"><label>Thanh toán</label><select name="phuong_thuc_thanh_toan" class="form-select"><?php foreach(['Tiền mặt','Chuyển khoản','Quẹt thẻ','Công nợ'] as $p){ $s=($row['phuongthucthanhtoan']===$p)?'selected':''; echo "<option $s>$p</option>"; } ?></select></div>
            <div class="col-md-3 mb-3"><label>Trạng thái</label><select name="trang_thai" class="form-select"><?php foreach(['Chưa thanh toán','Đã thanh toán','Thanh toán một phần','Đã hủy'] as $p){ $s=($row['trangthai']===$p)?'selected':''; echo "<option $s>$p</option>"; } ?></select></div>

            <div class="col-md-6 mb-3"><label>Địa chỉ</label><input name="dia_chi" class="form-control" value="<?= htmlspecialchars($row['diachi']) ?>"></div>
            <div class="col-md-3 mb-3"><label>Ngày thanh toán</label><input type="date" name="ngay_thanh_toan" class="form-control" value="<?= !empty($row['ngaythanhtoan']) ? date('Y-m-d', strtotime($row['ngaythanhtoan'])) : '' ?>"></div>
            <div class="col-md-3 mb-3"><label>Ghi chú</label><input name="ghi_chu" class="form-control" value="<?= htmlspecialchars($row['ghichu']) ?>"></div>
        </div>

        <button class="btn btn-warning">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

</div></body></html>