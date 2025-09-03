<?php
session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    // Nếu chưa đăng nhập, chuyển hướng về trang đăng nhập
    header("Location: login.php");
    exit();
}

include('Connect.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Form Nhập Dữ Liệu Nhân Viên</title>
</head>
<body>
    <h2>Chào mừng, <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Người Dùng'; ?>!</h2> <!-- Hiển thị tên người dùng -->

    <!-- Nút đăng xuất -->
    <a href="loguot.php"><button>Đăng Xuất</button></a>
    
    <!-- Hiển thị thông báo khi dữ liệu đã được gửi thành công -->
    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<p style='color: green;'>Dữ liệu đã được lưu thành công!</p>";
    }
    ?>
    <!-- Form nhập liệu -->
    <form action="process.php" method="POST" enctype="multipart/form-data">
        <h3>Thông Tin Nhân Viên</h3>
        
        <label for="first_name">Tên:</label>
        <input type="text" id="first_name" name="first_name" required><br><br>

        <label for="middle_name">Đệm:</label>
        <input type="text" id="middle_name" name="middle_name"><br><br>

        <label for="last_name">Họ:</label>
        <input type="text" id="last_name" name="last_name" required><br><br>

        <label for="employee_type">Loại Nhân Viên:</label>
        <select id="employee_type" name="employee_type">
            <option value="part_time">Part time</option>
            <option value="full_time">Full time</option>
        </select><br><br>

        <label for="id_card">Số Thẻ CCCD/CMT:</label>
        <input type="text" id="id_card" name="id_card" required><br><br>

        <label for="old_id_card">Số Thẻ CCCD/CMT Cũ:</label>
        <input type="text" id="old_id_card" name="old_id_card"><br><br>

        <label for="tax_code">Mã Số Thuế:</label>
        <input type="text" id="tax_code" name="tax_code"><br><br>

        <label for="company">Công Ty:</label>
        <input type="text" id="company" name="company" required><br><br>

        <label for="status">Trạng Thái:</label>
        <select id="status" name="status">
            <option value="activated">Đã Kích Hoạt</option>
            <option value="inactive">Chưa Kích Hoạt</option>
        </select><br><br>

        <label for="gender">Giới Tính:</label>
        <select id="gender" name="gender">
            <option value="male">Nam</option>
            <option value="female">Nữ</option>
        </select><br><br>

        <label for="birth_date">Ngày Sinh:</label>
        <input type="date" id="birth_date" name="birth_date" required><br><br>

        <label for="start_date">Ngày Nhận Việc:</label>
        <input type="date" id="start_date" name="start_date" required><br><br>

        <label for="end_date">Ngày Kết Thúc Làm Việc:</label>
        <input type="date" id="end_date" name="end_date"><br><br>

        <label for="employee_count">Số nhân viên:</label>
        <input type="number" id="employee_count" name="employee_count" required><br><br>

        <h3>Thông Tin Liên Lạc Khẩn Cấp (Không bắt buộc)</h3>

        <label for="emergency_contact_name">Tên Người Liên Lạc Khẩn Cấp:</label>
        <input type="text" id="emergency_contact_name" name="emergency_contact_name"><br><br>

        <label for="emergency_contact_id">CCCD/CMT Của Người Liên Hệ Khẩn Cấp:</label>
        <input type="text" id="emergency_contact_id" name="emergency_contact_id"><br><br>

        <label for="emergency_contact_relationship">Mối Quan Hệ Với Người Liên Lạc Khẩn Cấp:</label>
        <input type="text" id="emergency_contact_relationship" name="emergency_contact_relationship"><br><br>

        <label for="emergency_contact_phone">Số Điện Thoại Liên Lạc Khẩn Cấp:</label>
        <input type="text" id="emergency_contact_phone" name="emergency_contact_phone"><br><br>

        <label for="emergency_contact_province">Tỉnh Hoặc Thành Phố:</label>
        <input type="text" id="emergency_contact_province" name="emergency_contact_province"><br><br>

        <label for="emergency_contact_address">Chi Tiết Địa Chỉ Người Liên Lạc Khẩn Cấp:</label>
        <textarea id="emergency_contact_address" name="emergency_contact_address"></textarea><br><br>

        <button type="submit">Gửi</button>
    </form>

    <br>
    <button onclick="window.location.href='employee_list.php'">Xem Danh Sách Nhân Viên</button>
</body>
</html>
