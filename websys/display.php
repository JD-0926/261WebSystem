<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_POST['number1']) && isset($_POST['number2'])) {
        $number1 = $_POST['number1'];
        $number2 = $_POST['number2'];
        $sum = $number1 + $number2;
        $minus = $number1 - $number2;
        $multi = $number1 * $number2;
        $division = $number1 / $number2;

        echo
        echo "<h1> sum of $number1 and $number2 is $sum.</h1>";
        echo "<h1> diff of $number1 and $number2 is $minus.</h1>";
        echo "<h1> product of $number1 and $number2 is $multi.</h1>";
        echo "<h1> quo of $number1 and $number2 is $division.</h1>";
    }
    ?>
</body>
</html>