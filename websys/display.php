<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_POST['name'])) {
        echo "<h1>hello," . $_POST['name'] . "!</h1>";
    }
    ?>
</body>
</html>