<?php
    @session_start();
    $baseurl = "http://localhost/csrf-proof"; // update value with the project hosted base url
    // Generate CSRF token: Uncomment the line below to secure the CSRF vulnerability
    // if (!isset($_SESSION['csrf_token'])) {
    //     $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
    // }
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Balance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>User Balance System</h1>
    <h3>Menus</h3>
    <p>
        <a href="<?php echo $baseurl;?>/index.php">Transfer</a> | <a href="<?php echo $baseurl;?>/users.php">Users</a> | 
        <a href="<?php echo $baseurl;?>/transactions.php">Transactions</a> | <a href="<?php echo $baseurl;?>/csrf-attack.php">Test CSRF</a>
    </p>
    <h3>Mannual Menu Test</h3>
    <p>
        To return home, visit the datapath /index.php<br/>
        To test for CSRF vulnerability, visit the datapath /csrf-attack.php<br/>
        To fetch user records, visit the datapath /users.php<br/>
        To transactions records, visit the datapath /transactions.php<br/>
    </p>
    <form action="transfer.php" method="post">
        <p>
            <label for="sender">Sender:</label>
            <select id="sender" name="sender">
                <option value="1">Thomas Path</option>
                <option value="2">Emerson Loyal </option>
                <option value="3">Dev Hack</option>
            </select>
        </p>
        <p>
            <label for="recipient">Recipient:</label>
            <select id="recipient" name="recipient">
                <option value="1">Thomas Path</option>
                <option value="2">Emerson Loyal </option>
                <option value="3">Dev Hack</option>
            </select>
        </p>
        <p>
            <label for="amount">Amount:</label>
            <input id="amount" type="number" name="amount" placeholder="Amount">
        </p>
        <!-- Uncomment the line below to secure the CSRF vulnerability -->
        <input type="hidden" name="csrf_token" value="<?php // echo $_SESSION['csrf_token']; ?>">
        <button type="submit">Transfer</button>
    </form>
</body>
</html>