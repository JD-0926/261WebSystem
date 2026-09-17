<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>display records</title>
</head>
<body>
    <?php
    if(isset($_POST['subEdit'])) {
        INCLUDE "connect.php";

        $sql = "SELECT 
                school.id,
                school.`code` as school_code,
                school.description as school_description,
                school.address as school_address
                FROM
                school
                WHERE school.id = " . $_POST['id'];
        $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_object($result);
            $id = $row->id;
            $code = $row->school_code;
            $description = $row->school_description;
            $address = $row->school_address; 
        }
    ?>
    <table>
        <form action="process.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <tr>
                <td>enter code:</td>
                <td><input type="text" name="code" placeholder="enter cde" value="<?php echo $code; ?>"></td>
            </tr>
            <tr>
                <td>enter description</td>
                <td><input type="text" name="description" placeholder="description" value="<?php echo $description; ?>"></td>
            </tr>
            <tr>
                <td>enter address</td>
                <td><input type="text" name="address" placeholder="address" value="<?php echo $address; ?>"></td>
            </tr>
            <tr>
                <td>&nbsp</td>
                <td><input type="submit" name="subUpdate" onclick="return confirm ('are you sure you want to submit?');" value="submit"></td>
            </tr>
        </form>
    </table>
    <?php
       }else{
        echo "<p>No record selected for editing.</p>";
       }
    ?>
</body>
</html>