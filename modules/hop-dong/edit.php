<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
if(!isset($_GET['id'])){ header('Location:index.php'); exit; }
$id=(int)$_GET['id'];

$hd=$conn->query("SELECT * FROM hop_dong WHERE id=$id")->fetch_assoc();
if(!$hd){ echo 'Không tìm thấy hợp đồng'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $kh=(int)($_POST['khach_hang_id']??0);
    $nv=(int)($_POST['nhan_vien_id']??0);
    $ngay=$conn->real_escape_string($_POST['ngay_ky']??date('Y-m-d'));
    $st=$conn->real_escape_string($_POST['trang_thai']??'Chưa thực hiện');

    $vt=$_POST['vat_tu_id']??[]; $sl=$_POST['so_luong']??[]; $dg=$_POST['don_gia']??[];

    if($kh<=0||$nv<=0) $error='Vui lòng chọn khách hàng và nhân viên.';
    elseif(count(array_filter($vt))!==count(array_unique(array_filter($vt)))) $error='Vật tư bị trùng.';
    else{
        $conn->begin_transaction();
        try{
            $conn->query("UPDATE hop_dong SET khach_hang_id=$kh,nhan_vien_id=$nv,ngay_ky='$ngay',trang_thai='$st' WHERE id=$id");
            $conn->query("DELETE FROM chi_tiet_hop_dong WHERE hop_dong_id=$id");

            $tong=0;
            for($i=0;$i<count($vt);$i++){
                $v=(int)($vt[$i]??0); $s=(int)($sl[$i]??0); $d=(float)($dg[$i]??0);
                if($v>0&&$s>0){
                    $t=$s*$d; $tong+=$t;
                    $conn->query("INSERT INTO chi_tiet_hop_dong(hop_dong_id,vat_tu_id,so_luong,don_gia,thanh_tien) VALUES($id,$v,$s,$d,$t)");
                }
            }
            $conn->query("UPDATE hop_dong SET tong_gia_tri_hop_dong=$tong WHERE id=$id");
            $conn->commit(); header('Location:index.php'); exit;
        }catch(Exception $e){ $conn->rollback(); $error='Lỗi: '.$e->getMessage(); }
    }
}

$ct=[]; $rs=$conn->query("SELECT * FROM chi_tiet_hop_dong WHERE hop_dong_id=$id"); while($r=$rs->fetch_assoc()) $ct[]=$r;
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
<h4 class="fw-bold mb-3">Sửa Hợp Đồng #<?= $id ?></h4>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
<div class="row mb-3">
    <div class="col-md-4"><label>Khách hàng</label><select name="khach_hang_id" class="form-select" required><?php $r=$conn->query("SELECT id,ten_khach_hang FROM khach_hang ORDER BY ten_khach_hang"); while($x=$r->fetch_assoc()){ $s=$x['id']==$hd['khach_hang_id']?'selected':''; echo "<option value='{$x['id']}' $s>".htmlspecialchars($x['ten_khach_hang'])."</option>"; } ?></select></div>
    <div class="col-md-4"><label>Nhân viên</label><select name="nhan_vien_id" class="form-select" required><?php $r=$conn->query("SELECT id,ma_nhan_vien,ho_ten FROM nhan_vien ORDER BY ho_ten"); while($x=$r->fetch_assoc()){ $s=$x['id']==$hd['nhan_vien_id']?'selected':''; echo "<option value='{$x['id']}' $s>".htmlspecialchars(trim(($x['ma_nhan_vien']??'').' - '.($x['ho_ten']??''),' -'))."</option>"; } ?></select></div>
    <div class="col-md-2"><label>Ngày ký</label><input type="date" name="ngay_ky" class="form-control" value="<?= date('Y-m-d',strtotime($hd['ngay_ky'])) ?>" required></div>
    <div class="col-md-2"><label>Trạng thái</label><select name="trang_thai" class="form-select"><?php foreach(['Chưa thực hiện','Đang thực hiện','Kết thúc'] as $x){ $s=$hd['trang_thai']===$x?'selected':''; echo "<option $s>$x</option>"; } ?></select></div>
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