<?php

$baseurl = "http://localhost/solutions/csrf-proof"; // update value with the project hosted base url
// Connect to database: update database connection string accordingly
$conn = new mysqli("localhost:3306", "root", "", "user_trans");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$usersSql = "SELECT id, fullname, balance FROM users ORDER BY id DESC";

$result = $conn->query($usersSql);;
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Balance System: Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>User Balance System: Users</h1>
    <h3>Menus</h3>
    <p>
        <a href="<?php echo $baseurl;?>/index.php">Transfer</a> | <a href="<?php echo $baseurl;?>/transactions.php">Transactions</a> | 
        <a href="<?php echo $baseurl;?>/csrf-attack.php">Test CSRF</a>
    </p>
    <h3>Mannual Menu Test</h3>
    <p>
        To return home, visit the datapath /index.php<br/>
        To test for CSRF vulnerability, visit the datapath /csrf-attack.php<br/>
        To transactions records, visit the datapath /transactions.php<br/>
    </p>
    <table>
        <thead>
            <tr>
                <th>S/N</th><th>User</th><th>Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php
               if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td class='user-id'>" . $row['id'] . "</td>";
                        echo "<td>" . $row['fullname'] . "</td>";
                        echo "<td>#" . $row['balance'] . "</td>";
                        echo "</tr>";
                    }
                    $result->free();
                } else {
                    echo "<tr><td colspan='3'>No users found in the database.</td></tr>";
                }
                $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>