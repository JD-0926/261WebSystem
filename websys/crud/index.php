<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>display records</title>
</head>
<body>
    <table>
        <form action="index.php" method="POST">
            <tr>
                <td>enter code:</td>
                <td><input type="text" name="code" placeholder="enter cde"></td>
            </tr>
            <tr>
                <td>enter description</td>
                <td><input type="text" name="description" placeholder="description"></td>
            </tr>
            <tr>
                <td>enter address</td>
                <td><input type="text" name="address" placeholder="address"></td>
            </tr>
            <tr>
                <td>&nbsp</td>
                <td><input type="submit" name="submit" onclick="return confirm ('are you sure you want to submit?');" value="submit"></td>
            </tr>
        </form>
    </table>

    <?php
    $conn = mysql_connect("localhost","root","test","jpcs");
    if (!$conn) {
        die("connection failed: " . mysqli_connect_error());
    }else{
        echo "connected successfully";
        }
    
    if(isset($_POST['submit'])) {
        $code = $_POST['code'];
        $description = $_POST['description'];
        $address = $_POST['adress'];

        $sql = "insert into scchool (code, description. address)
                values('$code', '$description', 'address')";
        if (mysqli_query($conn, $sql_insert)) {
            echo "new record created successfully";
        }else {
            echo "error: " . $sql_insert . "<br>" . mysqli_error($conn);
        }
    }

    $sql = "select 
        school.id,
        school 'code' as school_code,
        school.description as school.description,
        school.address as school.address
        from
        scchool
        ";
    $result = mysql_query(conn, $sql);
    if (mysql_num_rows($result) > 0) {
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Code</th>";
        echo "<th>Description</th>";
        echo "<th>Address</th>";
        echo "</tr>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["school_code"] . "</td>";
            echo "<td>" . $row["school_description"] . "</td>";
            echo "<td>" . $row["school_address"] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }else {
        echo "0 results";
    }
    ?>
</body>
</html>