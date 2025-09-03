<?php
// Kết nối cơ sở dữ liệu
include('Connect.php');

// Kiểm tra xem người dùng đã gửi form đăng ký chưa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy thông tin từ form và làm sạch dữ liệu
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Kiểm tra xem tên đăng nhập đã tồn tại chưa
    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $error_message = "Tên đăng nhập hoặc email đã tồn tại!";
    } else {
        // Mã hóa mật khẩu
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Lưu tài khoản mới vào cơ sở dữ liệu
        $insert_sql = "INSERT INTO users (username, password, email, role) VALUES ('$username', '$hashed_password', '$email', 'user')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $success_message = "Tạo tài khoản thành công! Bạn có thể đăng nhập ngay bây giờ.";
        } else {
            $error_message = "Đã có lỗi xảy ra. Vui lòng thử lại!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Đăng Ký Tài Khoản</title>
</head>
<body>
    <h2>Đăng Ký Tài Khoản</h2>
    
    <?php
    // Hiển thị thông báo thành công hoặc lỗi
    if (isset($success_message)) {
        echo "<p style='color: green;'>$success_message</p>";
    } elseif (isset($error_message)) {
        echo "<p style='color: red;'>$error_message</p>";
    }
    ?>

    <!-- Form đăng ký -->
    <form action="register.php" method="POST">
        <label for="username">Tên Đăng Nhập:</label>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Mật Khẩu:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <button type="submit">Đăng Ký</button>
    </form>

    <br>
    <p>Đã có tài khoản? <a href="login.php">Đăng nhập ngay!</a></p>
</body>
</html>
