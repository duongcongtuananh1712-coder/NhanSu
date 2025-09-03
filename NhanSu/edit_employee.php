    <?php
// Bao gồm file kết nối cơ sở dữ liệu
include('Connect.php');

// Lấy ID nhân viên từ URL
$id = $_GET['id'];

// Truy vấn để lấy thông tin nhân viên theo ID
$sql = "SELECT * FROM employees WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Kiểm tra nếu nhân viên tồn tại
if (!$row) {
    echo "Nhân viên không tồn tại.";
    exit;
}

// Xử lý cập nhật khi form được gửi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $employee_type = $_POST['employee_type'];
    $id_card = $_POST['id_card'];
    $status = $_POST['status'];
    $gender = $_POST['gender'];
    $birth_date = $_POST['birth_date'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $employee_count = $_POST['employee_count'];
    $emergency_contact_name = $_POST['emergency_contact_name'];
    $emergency_contact_phone = $_POST['emergency_contact_phone'];

    // Cập nhật thông tin nhân viên trong cơ sở dữ liệu
    $update_sql = "UPDATE employees SET first_name = '$first_name', middle_name = '$middle_name', last_name = '$last_name', 
                  employee_type = '$employee_type', id_card = '$id_card', status = '$status', gender = '$gender', 
                  birth_date = '$birth_date', start_date = '$start_date', end_date = '$end_date', 
                  employee_count = '$employee_count', emergency_contact_name = '$emergency_contact_name', 
                  emergency_contact_phone = '$emergency_contact_phone' WHERE id = $id";

    if (mysqli_query($conn, $update_sql)) {
        echo "Cập nhật thành công!";
        header('Location: employee_list.php');
        exit;
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}

// Đóng kết nối cơ sở dữ liệu
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Sửa Nhân Viên</title>
</head>
<body>
    <h2>Sửa Thông Tin Nhân Viên</h2>

    <form method="POST">
        <label for="first_name">Tên:</label>
        <input type="text" id="first_name" name="first_name" value="<?= $row['first_name'] ?>" required><br><br>

        <label for="middle_name">Đệm:</label>
        <input type="text" id="middle_name" name="middle_name" value="<?= $row['middle_name'] ?>"><br><br>

        <label for="last_name">Họ:</label>
        <input type="text" id="last_name" name="last_name" value="<?= $row['last_name'] ?>" required><br><br>

        <label for="employee_type">Loại Nhân Viên:</label>
        <input type="text" id="employee_type" name="employee_type" value="<?= $row['employee_type'] ?>" required><br><br>

        <label for="id_card">Số Thẻ CCCD/CMT:</label>
        <input type="text" id="id_card" name="id_card" value="<?= $row['id_card'] ?>" required><br><br>

        <label for="status">Trạng Thái:</label>
        <input type="text" id="status" name="status" value="<?= $row['status'] ?>" required><br><br>

        <label for="gender">Giới Tính:</label>
        <input type="text" id="gender" name="gender" value="<?= $row['gender'] ?>" required><br><br>

        <label for="birth_date">Ngày Sinh:</label>
        <input type="date" id="birth_date" name="birth_date" value="<?= $row['birth_date'] ?>" required><br><br>

        <label for="start_date">Ngày Nhận Việc:</label>
        <input type="date" id="start_date" name="start_date" value="<?= $row['start_date'] ?>" required><br><br>

        <label for="end_date">Ngày Kết Thúc Làm Việc:</label>
        <input type="date" id="end_date" name="end_date" value="<?= $row['end_date'] ?>"><br><br>

        <label for="employee_count">Số Nhân Viên:</label>
        <input type="number" id="employee_count" name="employee_count" value="<?= $row['employee_count'] ?>" required><br><br>

        <label for="emergency_contact_name">Tên Liên Lạc Khẩn Cấp:</label>
        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="<?= $row['emergency_contact_name'] ?>" required><br><br>

        <label for="emergency_contact_phone">Thông Tin Liên Lạc Khẩn Cấp:</label>
        <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" value="<?= $row['emergency_contact_phone'] ?>" required><br><br>

        <input type="submit" value="Cập Nhật">
    </form>

    <a href="employee_list.php">Quay lại danh sách</a>
</body>
</html>
