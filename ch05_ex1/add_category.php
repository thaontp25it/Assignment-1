<?php
// Lấy dữ liệu tên danh mục từ form
$name = $_POST['name'];

// Kiểm tra dữ liệu đầu vào
if (empty($name)) {
    $error = "Invalid category data. Check name field and try again.";
    include('error.php');
} else {
    // Kết nối CSDL và thêm danh mục
    require_once('database.php');
    $query = "INSERT INTO categories (categoryName) VALUES ('$name')";
    $db->exec($query);

    // Chuyển hướng quay lại trang danh sách danh mục
    header("Location: category_list.php");
}
?>