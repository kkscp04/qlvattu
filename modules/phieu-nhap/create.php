<?php require_once __DIR__ . '/../../bootstrap.php'; ?>
<?php
function fetchOptions(mysqli $conn, string $sql): array
{
    $result = $conn->query($sql);
    $items = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }

    return $items;
}

$nha_cung_caps = fetchOptions($conn, "SELECT id, tenNCC FROM nha_cung_cap ORDER BY tenNCC ASC, id ASC");
$nhan_viens = fetchOptions($conn, "SELECT id, ma_nhan_vien, ho_ten FROM nhan_vien ORDER BY ho_ten ASC, id ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $so_phieu = $conn->real_escape_string(trim($_POST['so_phieu'] ?? ''));
    $ngay_nhap = $_POST['ngay_nhap'] ?? date('Y-m-d');
    $nha_cung_cap_id = (int) ($_POST['nha_cung_cap_id'] ?? 0);
    $nhan_vien_id = (int) ($_POST['nhan_vien_id'] ?? 0);
    $ghi_chu = $conn->real_escape_string(trim($_POST['ghi_chu'] ?? ''));
    $vat_tu_ids = $_POST['vat_tu_id'] ?? [];
    $so_luongs = $_POST['so_luong'] ?? [];
    $don_gias = $_POST['don_gia'] ?? [];

    $tong_tien = 0;

    $conn->begin_transaction();
    try {
        if ($nha_cung_cap_id <= 0) {
            throw new Exception('Vui long chon nha cung cap.');
        }

        if ($nhan_vien_id <= 0) {
            throw new Exception('Vui long chon nhan vien.');
        }

        $selected_vids = [];
        for ($i = 0; $i < count($vat_tu_ids); $i++) {
            $vid = (int) $vat_tu_ids[$i];
            if ($vid <= 0) {
                throw new Exception('Vui long chon vat tu hop le.');
            }
            if (in_array($vid, $selected_vids, true)) {
                throw new Exception('Vat tu bi trung lap trong phieu nhap.');
            }
            $selected_vids[] = $vid;

            $sl = (int) $so_luongs[$i];
            $dg = (float) $don_gias[$i];
            $tong_tien += ($sl * $dg);
        }

        $sql_phieu = "INSERT INTO phieu_nhap (so_phieu, ngay_nhap, nha_cung_cap_id, nhan_vien_id, tong_tien, ghi_chu)
                      VALUES ('$so_phieu', '$ngay_nhap', $nha_cung_cap_id, $nhan_vien_id, $tong_tien, '$ghi_chu')";
        if (!$conn->query($sql_phieu)) {
            throw new Exception('Error phieu_nhap: ' . $conn->error);
        }

        $phieu_nhap_id = $conn->insert_id;

        for ($i = 0; $i < count($vat_tu_ids); $i++) {
            $v_id = (int) $vat_tu_ids[$i];
            $sl = (int) $so_luongs[$i];
            $dg = (float) $don_gias[$i];
            $tt = $sl * $dg;

            $sql_ct = "INSERT INTO chi_tiet_phieu_nhap (phieu_nhap_id, vat_tu_id, so_luong, don_gia, thanh_tien)
                       VALUES ($phieu_nhap_id, $v_id, $sl, $dg, $tt)";
            if (!$conn->query($sql_ct)) {
                throw new Exception('Error chi_tiet: ' . $conn->error);
            }

            $sql_vt = "UPDATE vat_tu SET so_luong = so_luong + $sl WHERE id = $v_id";
            if (!$conn->query($sql_vt)) {
                throw new Exception('Error update vat_tu: ' . $conn->error);
            }
        }

        $conn->commit();
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = $e->getMessage();
    }
}

$vt_query = $conn->query("
    SELECT vt.id, vt.ten_vat_tu, dv.ten_don_vi
    FROM vat_tu vt
    LEFT JOIN don_vi_tinh dv ON vt.don_vi_id = dv.id
");
$vt_options = '';
while ($row = $vt_query->fetch_assoc()) {
    $code = 'VT' . str_pad($row['id'], 5, '0', STR_PAD_LEFT);
    $unit = htmlspecialchars($row['ten_don_vi'] ?? '');
    $name = htmlspecialchars($row['ten_vat_tu']);
    $vt_options .= "<option value='{$row['id']}' data-code='{$code}' data-unit='{$unit}'>{$name}</option>";
}
?>
<?php require_once APP_ROOT . '/shared/layout.php'; ?>

<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold"><i class="fas fa-plus"></i> Tao Phieu Nhap</h4>
        <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lai</a>
    </div>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if (empty($nha_cung_caps) || empty($nhan_viens)) { ?>
        <div class="alert alert-warning">
            Can co du lieu nha cung cap va nhan vien truoc khi tao phieu nhap.
        </div>
    <?php } ?>

    <form method="POST">
        <input type="hidden" name="action" value="add">

        <div class="row mb-3">
            <div class="col-md-3">
                <label>So Phieu <span class="text-danger">*</span></label>
                <input type="text" name="so_phieu" class="form-control" required placeholder="PN...">
            </div>
            <div class="col-md-3">
                <label>Ngay Nhap <span class="text-danger">*</span></label>
                <input type="date" name="ngay_nhap" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <label>Nha Cung Cap <span class="text-danger">*</span></label>
                <select name="nha_cung_cap_id" class="form-select" required>
                    <option value="">-- Chon nha cung cap --</option>
                    <?php foreach ($nha_cung_caps as $ncc) { ?>
                        <option value="<?= (int) $ncc['id'] ?>"><?= htmlspecialchars($ncc['tenNCC']) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Nhan Vien <span class="text-danger">*</span></label>
                <select name="nhan_vien_id" class="form-select" required>
                    <option value="">-- Chon nhan vien --</option>
                    <?php foreach ($nhan_viens as $nhan_vien) { ?>
                        <option value="<?= (int) $nhan_vien['id'] ?>">
                            <?= htmlspecialchars($nhan_vien['ma_nhan_vien'] . ' - ' . $nhan_vien['ho_ten']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3 mt-3">
                <label>Ghi Chu</label>
                <input type="text" name="ghi_chu" class="form-control">
            </div>
        </div>

        <h5 class="fw-bold mt-4">Danh sach chi tiet nhap kho</h5>
        <table class="table table-bordered text-center align-middle" id="tblChiTiet">
            <thead class="table-light">
                <tr>
                    <th style="width: 25%">Ten Vat Tu <span class="text-danger">*</span></th>
                    <th style="width: 15%">Ma VT</th>
                    <th style="width: 10%">DVT</th>
                    <th style="width: 15%">So luong <span class="text-danger">*</span></th>
                    <th style="width: 15%">Don gia <span class="text-danger">*</span></th>
                    <th style="width: 15%">Thanh tien</th>
                    <th style="width: 5%">Xoa</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <select name="vat_tu_id[]" class="form-select select-vt" required onchange="updateVT(this)">
                            <option value="">-- Chon Vat Tu --</option>
                            <?= $vt_options ?>
                        </select>
                    </td>
                    <td><span class="vt-code fw-bold text-primary">-</span></td>
                    <td><span class="vt-unit">-</span></td>
                    <td><input type="number" name="so_luong[]" class="form-control sl-input" min="1" required oninput="calcTotal(this)"></td>
                    <td><input type="number" name="don_gia[]" class="form-control dg-input" min="0" step="0.01" required oninput="calcTotal(this)"></td>
                    <td><span class="vt-total fw-bold text-danger">0 d</span></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
                </tr>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="5" class="text-end fw-bold">Tong cong:</td>
                    <td class="text-danger fw-bold" id="tongTatCa">0 d</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <button type="button" class="btn btn-primary btn-sm mb-3" onclick="addRow()"><i class="fas fa-plus"></i> Them Dong</button>

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success fw-bold px-4 py-2" <?= (empty($nha_cung_caps) || empty($nhan_viens)) ? 'disabled' : '' ?>>
                <i class="fas fa-save"></i> Hoan Tat & Luu Phieu Nhap
            </button>
        </div>
    </form>
</div>

<script>
function updateVT(select) {
    var val = select.value;
    if (val !== "") {
        var allSelects = document.querySelectorAll(".select-vt");
        for (var i = 0; i < allSelects.length; i++) {
            if (allSelects[i] !== select && allSelects[i].value === val) {
                alert("Vat tu nay da duoc chon o dong khac!");
                select.value = "";
                val = "";
                break;
            }
        }
    }

    var tr = select.closest("tr");
    if (val === "") {
        tr.querySelector(".vt-code").innerText = "-";
        tr.querySelector(".vt-unit").innerText = "-";
    } else {
        var option = select.options[select.selectedIndex];
        var code = option.getAttribute("data-code") || "-";
        var unit = option.getAttribute("data-unit") || "-";
        tr.querySelector(".vt-code").innerText = code;
        tr.querySelector(".vt-unit").innerText = unit;
    }
    calcTotal(select);
}

function calcTotal(elem) {
    var tr = elem.closest("tr");
    var sl = parseFloat(tr.querySelector(".sl-input").value) || 0;
    var dg = parseFloat(tr.querySelector(".dg-input").value) || 0;
    var total = sl * dg;
    tr.querySelector(".vt-total").innerText = new Intl.NumberFormat('vi-VN').format(total) + ' d';

    var rows = document.querySelectorAll("#tblChiTiet tbody tr");
    var grandTotal = 0;
    for (var i = 0; i < rows.length; i++) {
        var s = parseFloat(rows[i].querySelector(".sl-input").value) || 0;
        var d = parseFloat(rows[i].querySelector(".dg-input").value) || 0;
        grandTotal += (s * d);
    }
    document.getElementById("tongTatCa").innerText = new Intl.NumberFormat('vi-VN').format(grandTotal) + ' d';
}

function addRow() {
    var tbody = document.querySelector("#tblChiTiet tbody");
    var firstRow = tbody.querySelector("tr");
    var newRow = firstRow.cloneNode(true);

    newRow.querySelector(".select-vt").value = "";
    newRow.querySelector(".sl-input").value = "";
    newRow.querySelector(".dg-input").value = "";
    newRow.querySelector(".vt-code").innerText = "-";
    newRow.querySelector(".vt-unit").innerText = "-";
    newRow.querySelector(".vt-total").innerText = "0 d";

    tbody.appendChild(newRow);
}

function removeRow(btn) {
    var tr = btn.closest("tr");
    var tbody = tr.closest("tbody");
    if (tbody.querySelectorAll("tr").length > 1) {
        tr.remove();
        calcTotal(tbody.querySelector("tr"));
    } else {
        alert("Phai co it nhat 1 mat hang!");
    }
}
</script>

</div>
</body>
</html>
