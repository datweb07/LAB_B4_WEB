<?php
echo "<!DOCTYPE html>";
echo "<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Bài thêm/xóa</title>";


// css    
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .box { border: 1px solid #333; padding: 15px; width: 520px; margin-bottom: 20px; }
    .row { margin: 10px 0; }
    label { display: inline-block; width: 180px; font-weight: bold; }
    input[type=text], input[type=date] { width: 320px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
    .btn { padding: 8px 14px; margin-right: 10px; cursor: pointer; background: #007bff; color: white; border: none;}
    .btn:hover { background: #0056b3; }
    .btn-clear { background: #dc3545; }
    .btn-clear:hover { background: #a71d2a; }
    
    table { border-collapse: collapse; width: 700px; margin-top: 20px; }
    th, td { border: 1px solid #333; padding: 8px; text-align: center; }
    th { background-color: #f2f2f2; }

    /* Tô màu dòng có giới tính Nữ */
    .nu { background: #ffe1e1; color: #d63384; } 
</style>";

echo "</head><body>";


// html
echo "<div class='box'>
    <div class='row'><label>Họ và tên</label><input type='text' id='hoten' placeholder='Nhập họ tên...'></div>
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

    <div class='row' style='text-align: right;'>
        <button class='btn' onclick='them()'>Thêm </button>
        <button class='btn btn-clear' onclick='xoaForm()'>Xóa</button>
    </div>
</div>";



echo "<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Họ tên</th>
            <th>Ngày sinh</th>
            <th>Giới tính</th>
            <th>Học vấn</th>
        </tr>
    </thead>
    <tbody id='bang'>
        </tbody>
</table>";

// js
echo "<script>
    var stt = 1;

    // Hàm thêm dòng mới vào bảng
    function them(){
        // Lấy giá trị từ form
        var hoten = document.getElementById('hoten').value.trim();
        var ngaysinh = document.getElementById('ngaysinh').value;
        
        // Lấy giá trị radio button đang được chọn
        var gioitinh = document.querySelector(\"input[name='gioitinh']:checked\").value;
        var hocvan   = document.querySelector(\"input[name='hocvan']:checked\").value;

        // Kiểm tra dữ liệu đầu vào
        if(hoten === '' || ngaysinh === ''){
            alert('Vui lòng nhập đầy đủ Họ tên và Ngày sinh!');
            return;
        }

        // Tạo thẻ tr
        var tr = document.createElement('tr');

        // Nếu là Nữ thì thêm class 'nu' để tô màu (CSS đã định nghĩa)
        if(gioitinh === 'Nữ'){
            tr.className = 'nu';
        }

        // Đổ nội dung vào thẻ tr
        tr.innerHTML = 
            '<td>' + (stt++) + '</td>' +
            '<td>' + hoten + '</td>' +
            '<td>' + formatDate(ngaysinh) + '</td>' +
            '<td>' + gioitinh + '</td>' +
            '<td>' + hocvan + '</td>';

        // Gắn dòng mới vào tbody
        document.getElementById('bang').appendChild(tr);
        
        // Tự động xóa form sau khi thêm (tùy chọn)
        // xoaForm(); 
    }

    // Hàm xóa trắng form nhập liệu (Reset form)
    function xoaForm(){
        document.getElementById('hoten').value = '';
        document.getElementById('ngaysinh').value = '';
        
        // Reset radio button về mặc định
        document.querySelector(\"input[name='gioitinh'][value='Nam']\").checked = true;
        document.querySelector(\"input[name='hocvan'][value='Dưới 12']\").checked = true;
        
        // Focus lại vào ô họ tên
        document.getElementById('hoten').focus();
    }

    // Hàm phụ trợ định dạng lại ngày tháng năm cho đẹp (yyyy-mm-dd -> dd/mm/yyyy)
    function formatDate(dateString) {
        if(!dateString) return '';
        var parts = dateString.split('-');
        return parts[2] + '/' + parts[1] + '/' + parts[0];
    }
</script>";

echo "</body></html>";
?>