<?php
@session_start();
// Connect to database: update database connection string accordingly
$conn = mysqli_connect("localhost:3306", "root", "", "user_trans");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Transfer logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // CSRF Token Counter Measure: Uncomment the if condition below to secure CSRF vulnerability
    // if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    //     die('CSRF token mismatch');
    //     return;
    // }

    // Obtain form request parameters    
    $amount = $_POST["amount"];
    $recipient = $_POST["recipient"];
    $sender = $_POST["sender"];

    // Update sender's balance
    $stmt = $conn->prepare("UPDATE users SET balance = (balance - ?) WHERE id = ?");
    $stmt->bind_param('di', $amount, $sender);
    $stmt->execute();
    $stmt->close();

    // Update receiver's balance
    $stmt = $conn->prepare("UPDATE users SET balance = (balance + ?) WHERE id = ?");
    $stmt->bind_param('di', $amount, $recipient);
    $stmt->execute();
    $stmt->close();
    
    // Update transactions table
    $stmt = $conn->prepare("INSERT INTO transactions (sender, recipient, amount)
        VALUES (?, ?, ?);");
    $stmt->bind_param('iid', $sender, $recipient, $amount);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Transfer is successful');</script>";
    exit;
}

?>