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

        echo "
        <table border='1'>
            <tr>
                <th>Operation</th>
                <th>Answer</th>
            </tr>

            <tr>
                <td>Sum of $number1 and $number2</td>
                <td>$sum</td>
            </tr>

            <tr>
                <td>Difference of $number1 and $number2</td>
                <td>$minus</td>
            </tr>

            <tr>
                <td>Product of $number1 and $number2</td>
                <td>$multi</td>
            </tr>

            <tr>
                <td>Quotient of $number1 and $number2</td>
                <td>$division</td>
            </tr>
        </table>
        ";
    }
    ?>
</body>
</html>