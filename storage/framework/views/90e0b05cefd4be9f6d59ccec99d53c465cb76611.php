<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>user</h1>
    <p>adslfkja;sdlkfj</p>
    <form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="submit">Se déconnecter</button>
</form></body>
</html><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/user/dashboard.blade.php ENDPATH**/ ?>