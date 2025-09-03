<?php
// Kết nối cơ sở dữ liệu
include('Connect.php');
session_start();

// Kiểm tra nếu người dùng đã đăng nhập thì chuyển hướng đến trang chính
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Kiểm tra xem người dùng đã gửi form đăng nhập chưa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy thông tin người dùng từ form
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Truy vấn cơ sở dữ liệu để lấy thông tin tài khoản
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);
    
    // Kiểm tra mật khẩu
    if ($user && password_verify($password, $user['password'])) {
        // Mật khẩu đúng, bắt đầu session
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Chuyển hướng đến trang quản lý nhân viên (hoặc trang khác)
        header("Location: employee_list.php");
        exit();
    } else {
        // Mật khẩu sai
        $error_message = "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Đăng Nhập</title>
</head>
<body>
    <h2>Đăng Nhập Hệ Thống</h2>
    
    <?php
    // Hiển thị thông báo lỗi nếu có
    if (isset($error_message)) {
        echo "<p style='color: red;'>$error_message</p>";
    }
    ?>

    <!-- Form đăng nhập -->
    <form action="login.php" method="POST">
        <label for="username">Tên Đăng Nhập:</label>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Mật Khẩu:</label>
        <input type="password" id="password" name="password" required><br><br>

            <button type="submit">Đăng Nhập</button>
        <a href="register.php">Đắng kí</a>
    </form>
</body>
</html>
