<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if(!isset($_GET['id'])){ header('Location:index.php'); exit; }
$id=(int)$_GET['id'];
$dh=$conn->query("SELECT * FROM don_hang WHERE id=$id")->fetch_assoc();
if(!$dh){ echo 'Không tìm thấy đơn hàng'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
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
            $conn->query("UPDATE don_hang SET khach_hang_id=$kh,nhan_vien_id=$nv,ngay_dat_hang='{$ngay} 00:00:00',tien_dat_coc=$coc,trang_thai='$st',ghi_chu='$note' WHERE id=$id");
            $conn->query("DELETE FROM chi_tiet_don_hang WHERE don_hang_id=$id");
            $tong=0;
            for($i=0;$i<count($vt);$i++){
                $v=(int)($vt[$i]??0); $s=(int)($sl[$i]??0); $d=(float)($dg[$i]??0);
                if($v>0&&$s>0){ $t=$s*$d; $tong+=$t; $conn->query("INSERT INTO chi_tiet_don_hang(don_hang_id,vat_tu_id,so_luong,don_gia,thanh_tien) VALUES($id,$v,$s,$d,$t)"); }
            }
            $conn->query("UPDATE don_hang SET tong_tien=$tong WHERE id=$id");
            $conn->commit(); header('Location:index.php'); exit;
        }catch(Exception $e){ $conn->rollback(); $error='Lỗi: '.$e->getMessage(); }
    }
}
$ct=[]; $rs=$conn->query("SELECT * FROM chi_tiet_don_hang WHERE don_hang_id=$id"); while($r=$rs->fetch_assoc()) $ct[]=$r;
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
<h4 class="fw-bold mb-3">Sửa Đơn Hàng #<?= $id ?></h4>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
<div class="row mb-3">
    <div class="col-md-3"><label>Khách hàng</label><select name="khach_hang_id" class="form-select" required><?php $r=$conn->query("SELECT id,ten_khach_hang FROM khach_hang ORDER BY ten_khach_hang"); while($x=$r->fetch_assoc()){ $s=$x['id']==$dh['khach_hang_id']?'selected':''; echo "<option value='{$x['id']}' $s>".htmlspecialchars($x['ten_khach_hang'])."</option>"; } ?></select></div>
    <div class="col-md-3"><label>Nhân viên</label><select name="nhan_vien_id" class="form-select" required><?php $r=$conn->query("SELECT id,ma_nhan_vien,ho_ten FROM nhan_vien ORDER BY ho_ten"); while($x=$r->fetch_assoc()){ $s=$x['id']==$dh['nhan_vien_id']?'selected':''; echo "<option value='{$x['id']}' $s>".htmlspecialchars(trim(($x['ma_nhan_vien']??'').' - '.($x['ho_ten']??''),' -'))."</option>"; } ?></select></div>
    <div class="col-md-2"><label>Ngày đặt</label><input type="date" name="ngay_dat_hang" class="form-control" value="<?= date('Y-m-d',strtotime($dh['ngay_dat_hang'])) ?>" required></div>
    <div class="col-md-2"><label>Tiền cọc</label><input type="number" name="tien_dat_coc" class="form-control" min="0" step="0.01" value="<?= $dh['tien_dat_coc'] ?>"></div>
    <div class="col-md-2"><label>Trạng thái</label><select name="trang_thai" class="form-select"><?php foreach(['Mới tạo','Đang xử lý','Hoàn thành','Đã hủy'] as $x){ $s=$dh['trang_thai']===$x?'selected':''; echo "<option $s>$x</option>"; } ?></select></div>
    <div class="col-12 mt-3"><label>Ghi chú</label><input name="ghi_chu" class="form-control" value="<?= htmlspecialchars($dh['ghi_chu']) ?>"></div>
</div>

<table class="table table-bordered align-middle" id="tbl">
<thead><tr><th>Vật tư</th><th>Số lượng</th><th>Đơn giá</th><th class="text-center" style="width:90px;">Xóa</th></tr></thead>
<tbody>
<?php if($ct){ foreach($ct as $r){ ?>
<tr>
    <td><select name="vat_tu_id[]" class="form-select" required><?php $v=$conn->query("SELECT id,ten_vat_tu FROM vat_tu ORDER BY ten_vat_tu"); while($x=$v->fetch_assoc()){ $s=$x['id']==$r['vat_tu_id']?'selected':''; echo "<option value='{$x['id']}' $s>".htmlspecialchars($x['ten_vat_tu'])."</option>"; } ?></select></td>
    <td><input type="number" name="so_luong[]" class="form-control" min="1" value="<?= (int)$r['so_luong'] ?>" required></td>
    <td><input type="number" name="don_gia[]" class="form-control" min="0" step="0.01" value="<?= $r['don_gia'] ?>" required></td>
    <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="delRow(this)" title="Xóa"><i class="fas fa-trash"></i></button></td>
</tr>
<?php }} else { ?>
<tr>
    <td><select name="vat_tu_id[]" class="form-select" required><option value="">-- Chọn --</option><?php $v=$conn->query("SELECT id,ten_vat_tu FROM vat_tu ORDER BY ten_vat_tu"); while($x=$v->fetch_assoc()) echo "<option value='{$x['id']}'>".htmlspecialchars($x['ten_vat_tu'])."</option>"; ?></select></td>
    <td><input type="number" name="so_luong[]" class="form-control" min="1" required></td>
    <td><input type="number" name="don_gia[]" class="form-control" min="0" step="0.01" required></td>
    <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="delRow(this)" title="Xóa"><i class="fas fa-trash"></i></button></td>
</tr>
<?php } ?>
</tbody>
</table>

<button type="button" class="btn btn-info btn-sm text-white mb-3" onclick="addRow()">+ Thêm dòng</button><br>
<button class="btn btn-warning">Cập nhật</button> <a href="index.php" class="btn btn-secondary">Hủy</a>
</form>
</div>

<script>
const tb=document.querySelector('#tbl tbody');
function addRow(){const r=tb.rows[0].cloneNode(true);r.querySelectorAll('input').forEach(i=>i.value='');r.querySelector('select').selectedIndex=0;tb.appendChild(r);}
function delRow(b){if(tb.rows.length>1)b.closest('tr').remove();}
</script>

</div></body></html>