
<?php 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <?php require __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>
<body>
    <body class="p-3">
        <?php require __DIR__ . '/includes/navigation.php'; ?>
        <div class="container">
            <h1>Welcome</h1>
            <p><a href="welcome.php?member=false" class = "btn btn-outline-primary"> VIP Area</a></p>
        </div>
    </body>
    
</body>
</html>