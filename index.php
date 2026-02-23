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
        case 'not_logged_in':
            echo "<p style='color: red'>You must be logged in to view this page.</p>";
            break;
        default:
            echo "<p style='color: red'>Unknown error.</p>";
    }
}
?>

<form action="login.php" method="post">
    <label for="username">Username:</label>
    <input type="text" name="username" id="username"><br>
    <label for="password">Password:</label>
    <input type="password" name="password" id="password"><br>
    <input type="submit" value="Login">
</form>

<form action="signup.php" method="post">
    <label for="firstname">Firstname</label>
    <input type="text" name="firstname" id="firstname"><br>
    <label for="lastname">Lastname</label>
    <input type="text" name="lastname" id="lastname"><br>
    <label for="username">Username:</label>
    <input type="text" name="username" id="username"><br>
    <label for="password">Password:</label>
    <input type="password" name="password" id="password"><br>
    <input type="submit" value="Signup">
</form>



</body>
</html>
