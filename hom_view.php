<?php include 'view/header.php'; ?>

<div id="main">
    <h1>My Guitar Shop</h1>
    <h2>Featured products</h2>
    <?php
    $products = get_products_by_category(1); // Guitar category
    foreach ($products as $product) :
        $description_tags = add_tags($product['description']);
    ?>
        <h3><?php echo htmlspecialchars($product['productName']); ?></h3>
        <p>Your price: $<?php echo number_format($product['listPrice'], 2); ?></p>
        <?php echo $description_tags; ?>
    <?php endforeach; ?>
</div>

<?php include 'view/footer.php'; ?>