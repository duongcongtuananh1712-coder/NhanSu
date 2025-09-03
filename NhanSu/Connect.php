<?php
// Định nghĩa thông tin kết nối cơ sở dữ liệu
$servername = "localhost"; // Tên máy chủ, mặc định là localhost
$username = "root"; // Tên người dùng MySQL, mặc định là root
$password = ""; // Mật khẩu người dùng MySQL, mặc định là rỗng
$dbname = "employee_db"; // Tên cơ sở dữ liệu bạn muốn kết nối

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
echo "Kết nối thành công!";
?>
