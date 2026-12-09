<?php
// Lấy ID danh mục cần xóa
$category_id = $_POST['category_id'];

if (!empty($category_id)) {
    require_once('database.php');
    
    // Xóa danh mục tương ứng
    $query = "DELETE FROM categories WHERE categoryID = '$category_id'";
    $db->exec($query);
}

// Chuyển hướng quay lại trang danh sách danh mục
header("Location: category_list.php");
?>