<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $kh=(int)($_POST['khach_hang_id']??0); $nv=(int)($_POST['nhan_vien_id']??0);
    $ngay=$conn->real_escape_string($_POST['ngay_dat_hang']??date('Y-m-d'));
    $coc=(float)($_POST['tien_dat_coc']??0); $st=$conn->real_escape_string($_POST['trang_thai']??'Mới tạo');
    $note=$conn->real_escape_string($_POST['ghi_chu']??'');
    $vt=$_POST['vat_tu_id']??[]; $sl=$_POST['so_luong']??[]; $dg=$_POST['don_gia']??[];

    if($kh<=0||$nv<=0) $error='Chọn khách hàng và nhân viên.';
    elseif(count(array_filter($vt))!==count(array_unique(array_filter($vt)))) $error='Vật tư bị trùng.';
    else{
        $conn->begin_transaction();
        try{
            $conn->query("INSERT INTO don_hang(khach_hang_id,nhan_vien_id,ngay_dat_hang,tien_dat_coc,tong_tien,trang_thai,ghi_chu)
                          VALUES($kh,$nv,'{$ngay} 00:00:00',$coc,0,'$st','$note')");
            $id=$conn->insert_id; $tong=0;
            for($i=0;$i<count($vt);$i++){
                $v=(int)($vt[$i]??0); $s=(int)($sl[$i]??0); $d=(float)($dg[$i]??0);
                if($v>0&&$s>0){ $t=$s*$d; $tong+=$t;
                    $conn->query("INSERT INTO chi_tiet_don_hang(don_hang_id,vat_tu_id,so_luong,don_gia,thanh_tien) VALUES($id,$v,$s,$d,$t)");
                }
            }
            $conn->query("UPDATE don_hang SET tong_tien=$tong WHERE id=$id");
            $conn->commit(); header('Location:index.php'); exit;
        }catch(Exception $e){ $conn->rollback(); $error='Lỗi: '.$e->getMessage(); }
    }
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
<h4 class="fw-bold mb-3">Thêm Đơn Hàng</h4>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
<div class="row mb-3">
    <div class="col-md-3"><label>Khách hàng</label><select name="khach_hang_id" class="form-select" required><option value="">--</option><?php $r=$conn->query("SELECT id,ten_khach_hang FROM khach_hang ORDER BY ten_khach_hang"); while($x=$r->fetch_assoc()) echo "<option value='{$x['id']}'>".htmlspecialchars($x['ten_khach_hang'])."</option>"; ?></select></div>
    <div class="col-md-3"><label>Nhân viên</label><select name="nhan_vien_id" class="form-select" required><option value="">--</option><?php $r=$conn->query("SELECT id,ma_nhan_vien,ho_ten FROM nhan_vien ORDER BY ho_ten"); while($x=$r->fetch_assoc()) echo "<option value='{$x['id']}'>".htmlspecialchars(trim(($x['ma_nhan_vien']??'').' - '.($x['ho_ten']??''),' -'))."</option>"; ?></select></div>
    <div class="col-md-2"><label>Ngày đặt</label><input type="date" name="ngay_dat_hang" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-md-2"><label>Tiền cọc</label><input type="number" name="tien_dat_coc" class="form-control" min="0" step="0.01" value="0"></div>
    <div class="col-md-2"><label>Trạng thái</label><select name="trang_thai" class="form-select"><option>Mới tạo</option><option>Đang xử lý</option><option>Hoàn thành</option><option>Đã hủy</option></select></div>
    <div class="col-12 mt-3"><label>Ghi chú</label><input name="ghi_chu" class="form-control"></div>
</div>

<table class="table table-bordered" id="tbl">
<thead><tr>Xoá<th>Vật tư</th><th>Số lượng</th><th>Đơn giá</th><th></th></tr></thead>
<tbody><tr>
    <td><select name="vat_tu_id[]" class="form-select" required><option value="">--</option><?php $r=$conn->query("SELECT id,ten_vat_tu FROM vat_tu ORDER BY ten_vat_tu"); while($x=$r->fetch_assoc()) echo "<option value='{$x['id']}'>".htmlspecialchars($x['ten_vat_tu'])."</option>"; ?></select></td>
    <td><input type="number" name="so_luong[]" class="form-control" min="1" required></td>
    <td><input type="number" name="don_gia[]" class="form-control" min="0" step="0.01" required></td>
    <button type="button" class="btn btn-danger btn-sm" onclick="delRow(this)" title="Xóa dòng">
    <i class="fas fa-trash"></i>
</button>
</tr></tbody>
</table>

<button type="button" class="btn btn-info btn-sm text-white mb-3" onclick="addRow()">+ Thêm dòng</button><br>
<button class="btn btn-success">Lưu</button> <a href="index.php" class="btn btn-secondary">Hủy</a>
</form>
</div>

<script>
const tb=document.querySelector('#tbl tbody');
function addRow(){const r=tb.rows[0].cloneNode(true);r.querySelectorAll('input').forEach(i=>i.value='');r.querySelector('select').value='';tb.appendChild(r);}
function delRow(b){if(tb.rows.length>1)b.closest('tr').remove();}
</script>

</div></body></html>