<?php 
#Sign Up PHP Post emplimentation

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <?php require __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>
<body class="p-3">
    <?php require __DIR__ . '/includes/navigation.php'; ?>
    <?php if($_SERVER['REQUEST_METHOD'] !== 'POST'):?>

    <form action=""  method="post" class="mb-3">
        <label for="user" class="form-label">Name</label>
        <input id="user" class="form-control" type="text" name="user">

        <label for="movie">Favorite Movie</label>
        <input id="movie" class="form-control" type="text" name="movie">
        <button class="btn btn-primary mt-3" type="submit">Sign Up</button>
    </form>
    <?php else:?>
            <h2> Raw POST </h2>
            <pre><?php var_dump($_POST)?></pre>
    <?php endif; ?>
</body>
</html>