<?php
$hocVanArr = ["Dưới 12", "TN12", "ĐH", "SĐH"];
$stt = 1;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên</title>

    <style>
    body {
        font-family: Arial;
        padding: 20px;
    }

    h2 {
        text-align: center;
    }

    .form-box {
        border: 2px solid #000;
        padding: 15px;
        width: 600px;
        margin: 0 auto 20px auto;
    }

    .row {
        margin: 12px 0;
    }

    label {
        display: inline-block;
        width: 180px;
    }

    table {
        border-collapse: collapse;
        width: 630px;
        margin: 0 auto;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
    }

    .nu {
        background: #f8c8dc;
    }
    </style>
</head>

<body>


    <div class="form-box">
        <div class="row">
            <label>Họ và tên:</label>
            <input type="text" id="hoten">
        </div>

        <div class="row">
            <label>Ngày sinh:</label>
            <input type="date" id="ngaysinh">
        </div>

        <div class="row">
            <label>Giới tính:</label>
            <input type="radio" name="gioitinh" value="Nam" checked> Nam
            <input type="radio" name="gioitinh" value="Nữ"> Nữ
        </div>

        <div class="row">
            <label>Học vấn:</label>

            <?php foreach ($hocVanArr as $hv): ?>
            <input type="radio" name="hocvan" value="<?= $hv ?>" <?= $hv === "Dưới 12" ? "checked" : "" ?>>
            <?= $hv ?>
            <?php endforeach; ?>

        </div>

        <button onclick="them()">Thêm</button>
        <button onclick="xoa()">Xóa</button>
    </div>

    <table>
        <thead>
            <tr>

                <?php
$headers = ["STT", "Họ tên", "Ngày sinh", "Giới tính", "Học vấn"];
foreach ($headers as $h) {
    echo "<th>$h</th>";
}
?>

            </tr>
        </thead>
        <tbody id="bang"></tbody>
    </table>

    <script>
    let stt = <?= $stt ?>;

    function them() {
        let hoten = document.getElementById("hoten").value.trim();
        let ngaysinh = document.getElementById("ngaysinh").value;
        let gioitinh = document.querySelector("input[name='gioitinh']:checked").value;
        let hocvan = document.querySelector("input[name='hocvan']:checked").value;

        if (hoten === "" || ngaysinh === "") {
            alert("Vui lòng nhập đầy đủ thông tin!");
            return;
        }

        let tr = document.createElement("tr");
        if (gioitinh === "Nữ") tr.className = "nu";

        let p = ngaysinh.split("-");
        let ns = p[2] + "/" + p[1] + "/" + p[0];

        tr.innerHTML = `
        <td>${stt++}</td>
        <td>${hoten}</td>
        <td>${ns}</td>
        <td>${gioitinh}</td>
        <td>${hocvan}</td>
    `;

        document.getElementById("bang").appendChild(tr);
        xoa();
    }

    function xoa() {
        document.getElementById("hoten").value = "";
        document.getElementById("ngaysinh").value = "";
        document.querySelector("input[value='Nam']").checked = true;
        document.querySelector("input[value='Dưới 12']").checked = true;
    }
    </script>

</body>

</html>