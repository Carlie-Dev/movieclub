<?php 
#Sign Up PHP Post emplimentation
    $user = '';
    $movie = '';
    $errors = [];
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $user = $_POST['user'] ?? '';
        $movie = $_POST['movie'] ?? '';

        if(trim($user)== ''){
            $errors['user'] = "Name is required";
        }
        if(trim($movie)=== ''){
            $errors['movie'] = "Favorite Movie is required";
        }


        if(empty($errors)){
            $qs = 'ok=1&user='.urlencode($user).'&movie='.urlencode($movie);
            header('Location: signup.php?' . $qs);
            exit;
        }
        

    }
    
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
    <?php if(isset($_GET['ok']) && $_GET['ok'] === '1'): ?>
        <div class="alert alert-success">
            Thanks <?=$_GET['user'] ?>, we have added your favorite movie '<?= $_GET['movie'] ?>' to our club
        </div>
    <?php endif; ?>

    <?php if($errors): ?>
            <div class="alert alert-danger">
                Please fix:
                <ul class = "mb-0">
                    <?php foreach($errors as $msg): ?>
                    <li> <?= $msg;?></li>
                <?php endforeach;?>
            </ul>
        </div>
    <?php endif;?>

    <?php if($_SERVER['REQUEST_METHOD'] !== 'POST' || $errors):?>

    <form action=""  method="post" class="mb-3">
        <label for="user" class="form-label">Name</label>
        <input id="user" class="form-control" type="text" name="user" value=<?= $user;?>>

        <label for="movie">Favorite Movie</label>
        <input id="movie" class="form-control" type="text" name="movie" value=<?= $movie?>>
        <button class="btn btn-primary mt-3" type="submit">Sign Up</button>
    </form>
    <?php else:?>
            <h2> Raw POST </h2>
            <pre><?php var_dump($_POST)?></pre>
    <?php endif; ?>
</body>
</html>