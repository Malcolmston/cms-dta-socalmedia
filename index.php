<?php

?>

<html>
<head>
    <title>Hello World</title>
</head>
<body>
<h1>Hello World</h1>

<?php
if (isset($_GET['error'])) {
    $t = $_GET['error'];

    switch ($t) {
        case 'invalid_credentials':
            echo "<p style='color: red'>Invalid username or password.</p>";
            break;
        case 'missing_fields':
            echo "<p style='color: #ff3434'>Username, password, and name are required.</p>";
            break;
        case 'username_taken':
            echo "<p style='color: red'>Username already taken.</p>";
            break;
        default:
            echo "<p style='color: red'>Unknown error.</p>";
    }
}
?>

<form action="login.php" method="post">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" value="Login">
</form>

<form action="signup.php" method="post">
    First Name: <input type="text" name="firstname"><br>
    Last Name: <input type="text" name="lastname"><br>
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" value="Signup">
</form>



</body>
</html>
