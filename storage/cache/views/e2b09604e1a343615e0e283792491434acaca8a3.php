<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php echo e(wp_head()); ?>

</head>
<body>
   <div class="header">
        <p>Hello it's Blade render.</p>
        <p><?php echo e(get_stylesheet_directory_uri()); ?></p>
   </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\wp-automix\wp-content\themes\headless_theme\views/web/index.blade.php ENDPATH**/ ?>