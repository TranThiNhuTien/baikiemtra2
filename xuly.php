<?php
include_once("ketnoi.php");

// XỬ LÝ THÊM SINH VIÊN
if (isset($_POST['btn_add'])) {
    $mssv = $_POST['mssv'];
    $fullname = $_POST['fullname'];
    $php = $_POST['php'];
    $mysql = $_POST['mysql'];
    $html = $_POST['html'];

    if ($mssv == "" || $fullname == "" || $php == "" || $mysql == "" || $html == "") {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } 
    elseif ($php < 0 || $php > 10 || $mysql < 0 || $mysql > 10 || $html < 0 || $html > 10) {
        $error = "Điểm phải nằm trong khoảng từ 0 đến 10!";
    } 
    else {
        $sql = "INSERT INTO sinhvien VALUES ('$mssv', '$fullname', '$php', '$mysql', '$html')";
        if (mysqli_query($conn, $sql)) {
            $success = "Thêm thành công!";
        } else {
            $error = "Lỗi: Mã sinh viên có thể đã tồn tại!";
        }
    }
}

// XỬ LÝ XÓA SINH VIÊN
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $mssv_xoa = $_GET['mssv'];
    mysqli_query($conn, "DELETE FROM sinhvien WHERE mssv = '$mssv_xoa'");
    $success = "Đã xóa sinh viên $mssv_xoa";
}

// KHỞI TẠO CÁC BIẾN THỐNG KÊ
$tong_sv = 0;
$tong_hoc_bong = 0;
$sv_gioi = 0; $sv_kha = 0; $sv_tb = 0; $sv_yeu = 0;
?>