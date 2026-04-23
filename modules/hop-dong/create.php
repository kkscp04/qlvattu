<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kh = (int)($_POST['khach_hang_id'] ?? 0);
    $nv = (int)($_POST['nhan_vien_id'] ?? 0);
    $ngay = $conn->real_escape_string($_POST['ngay_ky'] ?? date('Y-m-d'));
    $tt = $conn->real_escape_string($_POST['trang_thai'] ?? 'Chưa thực hiện');

    $vt_ids = $_POST['vat_tu_id'] ?? [];
    $sls = $_POST['so_luong'] ?? [];
    $dgs = $_POST['don_gia'] ?? [];

    if ($kh <= 0 || $nv <= 0) {
        $error = 'Vui lòng chọn khách hàng và nhân viên.';
    } elseif (count(array_filter($vt_ids)) !== count(array_unique(array_filter($vt_ids)))) {
        $error = 'Vật tư bị trùng.';
    } else {
        $conn->query("INSERT INTO hop_dong (khach_hang_id, nhan_vien_id, ngay_ky, trang_thai) VALUES ($kh, $nv, '$ngay', '$tt')");
        $id = $conn->insert_id;
        $tong = 0;

        for ($i = 0; $i < count($vt_ids); $i++) {
            $v = (int)($vt_ids[$i] ?? 0);
            $sl = (int)($sls[$i] ?? 0);
            $dg = (float)($dgs[$i] ?? 0);
            if ($v > 0 && $sl > 0) {
                $t = $sl * $dg;
                $tong += $t;
                $conn->query("INSERT INTO chi_tiet_hop_dong (hop_dong_id, vat_tu_id, so_luong, don_gia, thanh_tien) VALUES ($id, $v, $sl, $dg, $t)");
            }
        }
        $conn->query("UPDATE hop_dong SET tong_gia_tri_hop_dong = $tong WHERE id = $id");
        header("Location: index.php"); exit;
    }
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <h4 class="fw-bold mb-3">Thêm Hợp Đồng</h4>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Khách hàng</label>
                <select name="khach_hang_id" class="form-select" required>
                    <option value="">-- Chọn --</option>
                    <?php $rs=$conn->query("SELECT id,ten_khach_hang FROM khach_hang ORDER BY ten_khach_hang"); while($r=$rs->fetch_assoc()){ ?>
                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['ten_khach_hang']) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Nhân viên</label>
                <select name="nhan_vien_id" class="form-select" required>
                    <option value="">-- Chọn --</option>
                    <?php $rs=$conn->query("SELECT id,ma_nhan_vien,ho_ten FROM nhan_vien ORDER BY ho_ten"); while($r=$rs->fetch_assoc()){ ?>
                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars(trim(($r['ma_nhan_vien']??'').' - '.($r['ho_ten']??''),' -')) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Ngày ký</label>
                <input type="date" name="ngay_ky" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-3">
                <label>Trạng thái</label>
                <select name="trang_thai" class="form-select">
                    <option>Chưa thực hiện</option><option>Đang thực hiện</option><option>Kết thúc</option>
                </select>
            </div>
        </div>

        <table class="table table-bordered" id="tbl">
            <thead><tr><th>Vật tư</th><th>Số lượng</th><th>Đơn giá</th><th></th></tr></thead>
            <tbody>
                <tr>
                    <td>
                        <select name="vat_tu_id[]" class="form-select" required>
                            <option value="">-- Chọn --</option>
                            <?php $rs=$conn->query("SELECT id,ten_vat_tu FROM vat_tu ORDER BY ten_vat_tu"); while($r=$rs->fetch_assoc()){ ?>
                                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['ten_vat_tu']) ?></option>
                            <?php } ?>
                        </select>
                    </td>
                    <td><input type="number" name="so_luong[]" class="form-control" min="1" required></td>
                    <td><input type="number" name="don_gia[]" class="form-control" min="0" step="0.01" required></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="delRow(this)">Xóa</button></td>
                </tr>
            </tbody>
        </table>

        <button type="button" class="btn btn-info btn-sm text-white mb-3" onclick="addRow()">+ Thêm dòng</button><br>
        <button class="btn btn-success">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

<script>
function addRow(){let r=document.querySelector('#tbl tbody tr').cloneNode(true);r.querySelectorAll('input').forEach(i=>i.value='');r.querySelector('select').value='';document.querySelector('#tbl tbody').appendChild(r);}
function delRow(b){if(document.querySelectorAll('#tbl tbody tr').length>1)b.closest('tr').remove();}
</script>

</div></body></html>