<?php 
    require_once __DIR__ . '/../../bootstrap.php'; 
    require_once APP_ROOT . '/shared/layout.php'; 

    $id = $_GET['id'];

    // lấy vật tư
    $sql = "SELECT * FROM vat_tu WHERE id = $id";
    $rs = $conn->query($sql);
    $row = $rs->fetch_assoc();

    
    $loai = $conn->query("
        SELECT l.*, dm.ten_danh_muc 
        FROM loai_vat_tu l
        JOIN danh_muc dm ON l.danh_muc_id = dm.id
    ");

    // lấy đơn vị
    $donvi = $conn->query("SELECT * FROM don_vi_tinh");
    ?>

    <div class="card p-4 shadow">
    <h4 class="fw-bold mb-3">Sửa vật tư</h4>

    <form method="post">

    
    <label>Tên vật tư</label>
    <input type="text" name="ten" 
    value="<?= $row['ten_vat_tu'] ?>" 
    class="form-control mb-3" required>

   
    <label>Loại vật tư</label>
    <select name="loai" class="form-control mb-3">
    <?php while($l = $loai->fetch_assoc()){ ?>
    <option value="<?= $l['id'] ?>" 
    <?= ($l['id'] == $row['loai_id']) ? 'selected' : '' ?>>
    <?= $l['ten_loai'] ?> (<?= $l['ten_danh_muc'] ?>)
    </option>
    <?php } ?>
    </select>

  
    <label>Đơn vị tính</label>
    <select name="donvi" class="form-control mb-3">
    <?php while($dv = $donvi->fetch_assoc()){ ?>
    <option value="<?= $dv['id'] ?>" 
    <?= ($dv['id'] == $row['don_vi_id']) ? 'selected' : '' ?>>
    <?= $dv['ten_don_vi'] ?>
    </option>
    <?php } ?>
    </select>

   
    <label>Giá bán</label>
    <input type="number" name="gia" 
    value="<?= $row['gia_ban'] ?>" 
    class="form-control mb-3" required>

    
    <label>Số lượng</label>
    <input type="number" name="soluong" 
    value="<?= $row['so_luong'] ?>" 
    class="form-control mb-3" required>

    <button name="sua" class="btn btn-warning">Cập nhật</button>

    </form>
    </div>

    <?php
    if(isset($_POST['sua'])){
        $ten = $_POST['ten'];
        $loai_id = $_POST['loai'];
        $donvi = $_POST['donvi'];
        $gia = $_POST['gia'];
        $soluong = $_POST['soluong'];

        $update = "UPDATE vat_tu SET
            ten_vat_tu = '$ten',
            loai_id = '$loai_id',
            don_vi_id = '$donvi',
            gia_ban = '$gia',
            so_luong = '$soluong'
            WHERE id = $id";

        $conn->query($update);

        header("Location: index.php");
        exit();
    }
    ?>

</div>
</body>
</html>
