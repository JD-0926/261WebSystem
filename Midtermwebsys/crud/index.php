<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>display records</title>
</head>
<body>
    <?php
    if (!isset($_SESSION['login']))
    {
    include "login.php";
    }else{
    echo 'Welcome ' . $_SESSION['login'] . ' <a href="process.php?logout=true">Logout</a>';
    ?>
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
    include "connect.php";
    if (isset($_POST['submit'])) {

        $code = $_POST['code'];
        $description = $_POST['description'];
        $address = $_POST['address'];

        $sql = "insert into school (code, description, address)
                values('$code', '$description', '$address')";
        if (mysqli_query($conn, $sql)) {
            echo "new record created successfully";
        }else {
            echo "error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }

        

    $sql = "select 
        school.id,
        school.`code` as school_code,
        school.description as school_description,
        school.address as school_address
        from
        school
        ";

        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1'>";
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Code</th>";
            echo "<th>Description</th>";
            echo "<th>Address</th>";
            echo "<th colspan='2'>Action</th>";
            echo "</tr>";
            while($row = mysqli_fetch_object($result)) {
                echo "<form action='edit.php' method='POST'>";
                echo "<input type='hidden' name='id' value='" . $row->id . "'>";
                echo "<tr>";
                echo "<td>" . $row->id . "</td>";
                echo "<td>" . $row->school_code. "</td>";
                echo "<td>" . $row->school_description . "</td>";
                echo "<td>" . $row->school_address . "</td>";
                echo "<td><a href= 'process.php?action=del&id=" . $row->id . "'
                                onclick='return confirm(\"are you sure you want to delete this record?\");'>
                                delete</a></td>";
                echo "<td><input type='submit' name='subEdit' value='edit'></td>";
                echo "</tr>";
            }
            echo "</table>";
        }else {
            echo "0 results";
        }
        
    ?>
</body>
</html>