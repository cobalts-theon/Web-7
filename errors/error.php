<?php include __DIR__ . '/../view/header.php'; ?>
<main>
    <h1>Error</h1>
    <p class="error"><?php echo isset($error_message) ? $error_message : (isset($error) ? $error : 'An unknown error occurred.'); ?></p>
</main>
<?php include __DIR__ . '/../view/footer.php'; ?>