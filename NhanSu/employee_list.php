<?php
// Bao gồm file kết nối cơ sở dữ liệu
include('Connect.php');

// Lấy giá trị tìm kiếm nếu có
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Truy vấn lấy danh sách nhân viên với điều kiện tìm kiếm
$sql = "SELECT * FROM employees WHERE first_name LIKE '%$search%' OR middle_name LIKE '%$search%' OR last_name LIKE '%$search%' OR id_card LIKE '%$search%'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Danh Sách Nhân Viên</title>
</head>
<body>
    <h2>Danh Sách Nhân Viên</h2>

    <!-- Form tìm kiếm -->
    <form method="GET">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm kiếm theo tên, CCCD/CMT, ...">
        <button type="submit">Tìm kiếm</button>
    </form>

    <!-- Nút quay lại trang nhập dữ liệu -->
    <button onclick="window.location.href='index.php'">Quay lại trang nhập liệu</button>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Đệm</th>
                <th>Họ</th>
                <th>Loại Nhân Viên</th>
                <th>CCCD/CMT</th>
                <th>Trạng Thái</th>
                <th>Giới Tính</th>
                <th>Ngày Sinh</th>
                <th>Ngày Nhận Việc</th>
                <th>Ngày Kết Thúc Làm Việc</th>
                <th>Số Nhân Viên</th>
                <th>Tên Liên Lạc Khẩn Cấp</th>
                <th>Thông Tin Liên Lạc Khẩn Cấp</th>
                <th>Chức Năng</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                // Lặp qua từng hàng dữ liệu và hiển thị
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['first_name'] . "</td>";
                    echo "<td>" . $row['middle_name'] . "</td>";
                    echo "<td>" . $row['last_name'] . "</td>";
                    echo "<td>" . $row['employee_type'] . "</td>";
                    echo "<td>" . $row['id_card'] . "</td>";
                    echo "<td>" . $row['status'] . "</td>";
                    echo "<td>" . $row['gender'] . "</td>";
                    echo "<td>" . $row['birth_date'] . "</td>";
                    echo "<td>" . $row['start_date'] . "</td>";
                    echo "<td>" . $row['end_date'] . "</td>";
                    echo "<td>" . $row['employee_count'] . "</td>";
                    echo "<td>" . $row['emergency_contact_name'] . "</td>";
                    echo "<td>" . $row['emergency_contact_phone'] . "</td>";
                    echo "<td>
                        <a href='edit_employee.php?id=" . $row['id'] . "'>Sửa</a> | 
                        <a href='delete_employee.php?id=" . $row['id'] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa không?\")'>Xóa</a>
                    </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='14'>Không có dữ liệu tìm kiếm phù hợp</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php
    // Đóng kết nối cơ sở dữ liệu
    mysqli_close($conn);
    ?>
</body>
</html>
