<?php
$conn = mysqli_connect("localhost", "root", "", "quanly_sinhvien");

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
$error = "";
$success = "";
?>