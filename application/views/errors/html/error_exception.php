<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exception Error</title>
</head>
<body>
    <h1>Exception Error</h1>

    <p><strong>Message:</strong> <?php echo $message; ?></p>

    <?php if (isset($exception)): ?>
        <p><strong>File:</strong> <?php echo $exception->getFile(); ?></p>
        <p><strong>Line:</strong> <?php echo $exception->getLine(); ?></p>
    <?php endif; ?>
</body>
</html>