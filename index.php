<?php 
include_once("xuly.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản Lý Điểm Sinh Viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>THÊM SINH VIÊN MỚI</h2>
    <?php if($error != "") echo "<p class='error'>$error</p>"; ?>
    <?php if($success != "") echo "<p class='success'>$success</p>"; ?>

    <form method="POST" action="">
        Mã SV: <input type="text" name="mssv"> | 
        Họ tên: <input type="text" name="fullname"><br><br>
        Điểm PHP: <input type="number" step="0.1" name="php"> | 
        Điểm MySQL: <input type="number" step="0.1" name="mysql"> | 
        Điểm HTML: <input type="number" step="0.1" name="html"><br><br>
        <button type="submit" name="btn_add">Thêm Sinh Viên</button>
    </form>

    <hr>

    <h2>DANH SÁCH SINH VIÊN</h2>
    <table>
        <tr>
            <th>MSSV</th>
            <th>Họ Tên</th>
            <th>PHP</th>
            <th>MySQL</th>
            <th>HTML</th>
            <th>ĐTB</th>
            <th>Xếp Loại</th>
            <th>Học Bổng</th>
            <th>Cao Nhất</th>
            <th>Thấp Nhất</th>
            <th>ĐTB Môn</th>
            <th>Hành Động</th>
        </tr>

        <?php
        // LẤY DỮ LIỆU TỪ DATABASE
        $result = mysqli_query($conn, "SELECT * FROM sinhvien");
        
        while ($row = mysqli_fetch_assoc($result)) {
            $tong_sv++; 

            // Tính ĐTB hệ số và Xếp loại
            $dtb = ($row['php'] * 2 + $row['mysql'] * 2 + $row['html']) / 5;
            
            if ($dtb >= 8) { $xeploai = "Giỏi"; $sv_gioi++; }
            elseif ($dtb >= 6.5) { $xeploai = "Khá"; $sv_kha++; }
            elseif ($dtb >= 5) { $xeploai = "Trung bình"; $sv_tb++; }
            else { $xeploai = "Yếu"; $sv_yeu++; }

            // Xét học bổng
            if ($dtb >= 8 && $row['php'] >= 7 && $row['mysql'] >= 7 && $row['html'] >= 7) {
                $hoc_bong = "Đủ điều kiện";
                $tong_hoc_bong++;
            } else {
                $hoc_bong = "Không đủ điều kiện";
            }

            // Điểm cao nhất, thấp nhất, trung bình 
            $max = max($row['php'], $row['mysql'], $row['html']);
            $min = min($row['php'], $row['mysql'], $row['html']);
            $dtb_mon = ($row['php'] + $row['mysql'] + $row['html']) / 3;
        ?>
            <tr>
                <td><?php echo $row['mssv']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['php']; ?></td>
                <td><?php echo $row['mysql']; ?></td>
                <td><?php echo $row['html']; ?></td>
                <td><strong><?php echo round($dtb, 1); ?></strong></td>
                <td><?php echo $xeploai; ?></td>
                <td><?php echo $hoc_bong; ?></td>
                <td><?php echo $max; ?></td>
                <td><?php echo $min; ?></td>
                <td><?php echo round($dtb_mon, 1); ?></td>
                <td>
                    <a href="?action=delete&mssv=<?php echo $row['mssv']; ?>" onclick="return confirm('Xóa thật không?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <hr>

    <div class="thong-ke">
        <h2>BẢNG THỐNG KÊ CHUNG</h2>
        <p>Tổng số sinh viên: <?php echo $tong_sv; ?></p>
        <p>Tổng sinh viên có học bổng: <?php echo $tong_hoc_bong; ?></p>
        <p>Số lượng sinh viên Giỏi: <?php echo $sv_gioi; ?> | Khá: <?php echo $sv_kha; ?> | Trung bình: <?php echo $sv_tb; ?> | Yếu: <?php echo $sv_yeu; ?></p>
    </div>
</body>
</html>