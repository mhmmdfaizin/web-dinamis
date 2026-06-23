!DOCTYPE html>
<html>
<head>
    <title>PHP Error</title>
</head>
<body>
<h1>PHP Error</h1>

<p><strong>Severity:</strong> <?php echo isset($severity) ? $severity : ''; ?></p>
<p><strong>Message:</strong> <?php echo isset($message) ? $message : ''; ?></p>
<p><strong>Filename:</strong> <?php echo isset($filepath) ? $filepath : ''; ?></p>
<p><strong>Line Number:</strong> <?php echo isset($line) ? $line : ''; ?></p>

</body>
</html>