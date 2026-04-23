<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<?php
$loai = $conn->query("SELECT * FROM loai_vat_tu");
$donvi = $conn->query("SELECT * FROM don_vi_tinh");
?>

<h3>Thêm vật tư</h3>

<form method="post" class="card p-4 shadow">
    <div class="mb-3">
        <label>Tên vật tư</label>
        <input type="text" name="ten" class="form-control">
    </div>

    <div class="mb-3">
        <label>Loại</label>
        <select name="loai_id" class="form-control">
            <?php while($l = $loai->fetch_assoc()){ ?>
                <option value="<?= $l['id'] ?>"><?= $l['ten_loai'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Đơn vị</label>
        <select name="donvi_id" class="form-control">
            <?php while($d = $donvi->fetch_assoc()){ ?>
                <option value="<?= $d['id'] ?>"><?= $d['ten_don_vi'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Giá nhập</label>
        <input type="text" name="gia_nhap" class="form-control">
    </div>

    <div class="mb-3">
        <label>Giá bán</label>
        <input type="text" name="gia_ban" class="form-control">
    </div>

    <div class="mb-3">
        <label>Số lượng</label>
        <input type="text" name="so_luong" class="form-control">
    </div>

    <button name="them" class="btn btn-success">Lưu</button>
</form>

<?php
if(isset($_POST['them'])){
    $conn->query("INSERT INTO vat_tu(ten_vat_tu, loai_id, don_vi_id, gia_nhap, gia_ban, so_luong)
    VALUES(
        '".$_POST['ten']."',
        '".$_POST['loai_id']."',
        '".$_POST['donvi_id']."',
        '".$_POST['gia_nhap']."',
        '".$_POST['gia_ban']."',
        '".$_POST['so_luong']."'
    )");

    header("Location: index.php");
}
?>

</div>
</body>
</html>
