<?php
// Kết nối cơ sở dữ liệu
include('Connect.php');

// Lấy dữ liệu từ form
$first_name = $_POST['first_name'];
$middle_name = $_POST['middle_name'];
$last_name = $_POST['last_name'];
$employee_type = $_POST['employee_type'];
$id_card = $_POST['id_card'];
$old_id_card = $_POST['old_id_card'];
$tax_code = $_POST['tax_code'];
$company = $_POST['company'];
$status = $_POST['status'];
$gender = $_POST['gender'];
$birth_date = $_POST['birth_date'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$employee_count = $_POST['employee_count'];

$emergency_contact_name = $_POST['emergency_contact_name'];
$emergency_contact_id = $_POST['emergency_contact_id'];
$emergency_contact_relationship = $_POST['emergency_contact_relationship'];
$emergency_contact_phone = $_POST['emergency_contact_phone'];
$emergency_contact_province = $_POST['emergency_contact_province'];
$emergency_contact_address = $_POST['emergency_contact_address'];

// Chèn dữ liệu vào bảng `employees`
$sql = "INSERT INTO employees (first_name, middle_name, last_name, employee_type, id_card, old_id_card, tax_code, company, status, gender, birth_date, start_date, end_date, employee_count, emergency_contact_name, emergency_contact_id, emergency_contact_relationship, emergency_contact_phone, emergency_contact_province, emergency_contact_address)
        VALUES ('$first_name', '$middle_name', '$last_name', '$employee_type', '$id_card', '$old_id_card', '$tax_code', '$company', '$status', '$gender', '$birth_date', '$start_date', '$end_date', '$employee_count', '$emergency_contact_name', '$emergency_contact_id', '$emergency_contact_relationship', '$emergency_contact_phone', '$emergency_contact_province', '$emergency_contact_address')";

if (mysqli_query($conn, $sql)) {
    // Nếu thành công, chuyển hướng về trang index với thông báo thành công
    header("Location: index.php?status=success");
} else {
    // Nếu có lỗi
    echo "Lỗi: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
