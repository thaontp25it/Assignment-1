<?php
// Lấy dữ liệu an toàn từ POST (Nếu không có sẽ nhận giá trị NULL/chờ)
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$code = filter_input(INPUT_POST, 'code');
$name = filter_input(INPUT_POST, 'name');
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);

// Kiểm tra dữ liệu đầu vào
if ($category_id == NULL || $category_id == FALSE || empty($code) || 
    empty($name) || $price == NULL || $price == FALSE) {
    
    $error = "Invalid product data. Check all fields and try again.";
    include('error.php');
} else {
    // Nếu dữ liệu hợp lệ, tiến hành thêm vào CSDL
    require_once('database.php');
    
    try {
        $query = "INSERT INTO products
                     (categoryID, productCode, productName, listPrice)
                  VALUES
                     ('$category_id', '$code', '$name', '$price')";
        $db->exec($query);

        // Hiển thị lại trang danh sách sản phẩm
        include('index.php');
    } catch (PDOException $e) {
        $error = "Database error: Product code '$code' already exists or invalid data.";
        include('error.php');
    }
}
?>