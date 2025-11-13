<?php include 'view/header.php'; ?>
<?php include 'view/sidebar.php'; ?>
<section>
    <h1>Featured products</h1>
    <p>My Guitar Shop has a great selection of musical instruments including
 guitars, basses, and drums. And we're constantly adding more to give
 you the best selection possible!</p>
    
    <h2>Products</h2>
    <ul>
        <?php foreach ($featured_products as $product) : ?>
        <li>
            <a href="catalog?action=view_product&amp;product_id=<?php echo $product['productID']; ?>">
                <?php echo $product['productName']; ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php include 'view/footer.php'; ?>