<?php
// Bao gồm file kết nối cơ sở dữ liệu
include('Connect.php');

// Lấy ID nhân viên từ URL
$id = $_GET['id'];

// Truy vấn để xóa nhân viên theo ID
$sql = "DELETE FROM employees WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo "Xóa thành công!";
    header('Location: employee_list.php');
    exit;
} else {
    echo "Lỗi: " . mysqli_error($conn);
}

// Đóng kết nối cơ sở dữ liệu
mysqli_close($conn);
?>
    