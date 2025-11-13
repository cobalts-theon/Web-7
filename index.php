<?php
require_once('util/main.php');
require_once('model/database.php');
require_once('model/product_db.php');
require_once('model/category_db.php');

// Lấy danh mục
$categories = get_categories();

// Lấy sản phẩm nổi bật (ví dụ: 3 sản phẩm đầu tiên của danh mục 1)
// Bạn có thể thay đổi logic này để lấy sản phẩm ngẫu nhiên hoặc được đánh dấu "featured"
$featured_products = get_products_by_category(1);
if (count($featured_products) > 3) {
    $featured_products = array_slice($featured_products, 0, 3);
}

// Hiển thị trang chủ
include('home_view.php');
?>