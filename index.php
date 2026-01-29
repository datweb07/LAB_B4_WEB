<!-- <?php
        function TinhTong($a, $b)
        {
                return $a + $b;
        }
        $a = 4;
        $b = 4;
        echo "Tong $a va $b la:" . TinhTong($a, $b) . "<br>";


        $max = $a;
        if ($max < $b) {
                $max = $b;
        }
        echo " So lon nhat la cua $a va $b: $max" . "<br>";

        $n = 100;
        $sum = 0;
        for ($i = 1; $i <= $n; $i++) {
                $sum += $i;
        }
        echo "1 + 2 +....+ $n = $sum" . "<br>";

        $m = 10;
        for ($i = 0; $i <= $m; $i++) {
                if ($i % 2 == 0) {
                        echo "<button class='chan'> $i la so chan </button>";
                } else {
                        echo "<button class='le'> $i la so le </button>";
                }
        }

        ?>

<style>
        .chan {
                background-color: blue;
                color: white;
                margin: 5px;
                padding: 10px;
        }

        .le {
                background-color: red;
                color: white;
                margin: 5px;
                padding: 10px;
        }
</style>

<table>
        <?php
        $k = 10;
        for ($i = 0; $i <= $k; $i++) {
                $cond = ($i % 2 == 0) ? "chan" : "le";
                echo "
        <tr class=$cond>
                <td>Nam</td>
                <td>11</td>
        </tr>

        <tr class=$cond>
                <td>Nu</td>
                <td>12</td>
        </tr>
        ";
        }

        ?>
</table> -->


<?php
echo "<!DOCTYPE html>";
echo "<html lang='vi'><head><meta charset='UTF-8'><title>Bài thêm/xóa</title>";

echo "<style>
    body{font-family: Arial; padding:20px;}
    .box{border:1px solid #333; padding:15px; width:520px; margin-bottom:20px;}
    .row{margin:10px 0;}
    label{display:inline-block; width:140px;}
    input[type=text], input[type=date]{width:320px; padding:6px;}
    .btn{padding:8px 14px; margin-right:10px; cursor:pointer;}
    table{border-collapse:collapse; width:700px;}
    th,td{border:1px solid #333; padding:8px; text-align:center;}

    /*  tô màu dòng có giới tính Nữ */
    .nu{background: #ffe1e1;} 
</style>";

echo "</head><body>";

echo "<div class='box'>
    <div class='row'><label>Họ và tên</label><input type='text' id='hoten'></div>
    <div class='row'><label>Ngày tháng năm sinh</label><input type='date' id='ngaysinh'></div>

    <div class='row'>
        <label>Giới tính</label>
        <input type='radio' name='gioitinh' value='Nam' checked> Nam
        <input type='radio' name='gioitinh' value='Nữ'> Nữ
    </div>

    <div class='row'>
        <label>Học vấn</label>
        <input type='radio' name='hocvan' value='Dưới 12' checked> Dưới 12
        <input type='radio' name='hocvan' value='TN12'> TN12
        <input type='radio' name='hocvan' value='ĐH'> ĐH
        <input type='radio' name='hocvan' value='SĐH'> SĐH
    </div>

    <div class='row'>
        <button class='btn' onclick='them()'>Thêm</button>
        <button class='btn' onclick='xoa()'>Xóa</button>
    </div>
</div>";

echo "<table>
    <thead>
        <tr>
            <th>STT</th><th>Họ tên</th><th>Ngày sinh</th><th>Giới tính</th><th>Học vấn</th>
        </tr>
    </thead>
    <tbody id='bang'></tbody>
</table>";

echo "<script>
    var stt = 1;

    function them(){
        var hoten = document.getElementById('hoten').value.trim();
        var ngaysinh = document.getElementById('ngaysinh').value;
        var gioitinh = document.querySelector(\"input[name='gioitinh']:checked\").value;
        var hocvan   = document.querySelector(\"input[name='hocvan']:checked\").value;

        if(hoten === '' || ngaysinh === ''){
            alert('Vui lòng nhập Họ tên và Ngày sinh!');
            return;
        }

        var tr = document.createElement('tr');

        // nếu là Nữ thì tô màu
        if(gioitinh === 'Nữ'){
            tr.className = 'nu';
        }

        tr.innerHTML =
            '<td>' + (stt++) + '</td>' +
            '<td>' + hoten + '</td>' +
            '<td>' + ngaysinh + '</td>' +
            '<td>' + gioitinh + '</td>' +
            '<td>' + hocvan + '</td>';

        document.getElementById('bang').appendChild(tr);
    }

    function xoa(){
        document.getElementById('hoten').value = '';
        document.getElementById('ngaysinh').value = '';
        document.querySelector(\"input[name='gioitinh'][value='Nam']\").checked = true;
document.querySelector(\"input[name='hocvan'][value='Dưới 12']\").checked = true;
    }
</script>";

echo "</body></html>";
