<?php
session_start();
require_once __DIR__ . '/connect.php';

$conn = connect();

$user = get_user($conn, $_SESSION['user_id']);
$NAME = $user['name'];
$USERNAME = $user['username'];
$ID = $user['id'];

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['change_name'])) {
    $new_name = $_POST['new_name'];
    renameBy($conn, $ID, $NAME , $new_name);
    $NAME = $new_name;
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['change_username'])) {
    $new_username = $_POST['new_username'];
    renameBy($conn, $ID, $USERNAME , $new_username);
    session_destroy();
    header("Location: index.php");
    exit;
}

if ( isset($_POST['change_password']) ) {
    $new_password = $_POST['new_password'];
    session_destroy();
    change_password($conn, $ID, $USERNAME, $new_password);
    header("Location: index.php");
}

if (isset($_POST['delete_account'])) {
    remove_user($conn, $ID);
    session_destroy();
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
<h1>Dashboard</h1>
<?php
if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in'] ) {
    header('Location: index.php?error=not_logged_in');
    exit;
}
?>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <input type="submit" name="logout" value="Logout">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <label for="name">Current name</label>
    <input type="text" name="current_name" value="<?php echo $NAME; ?>" required readonly disabled>
    <label for="name">New name</label>
    <input type="text" name="new_name" required>
    <input type="submit" name="change_name" value="Change Name">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <label for="username">Username</label>
    <input type="text" name="username" value="<?php echo $USERNAME; ?>" required readonly disabled>
    <label for="username">New Username</label>
    <input type="text" name="new_username" required>
    <input type="submit" name="change_username" value="Change Username">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <label for="password">Current Password</label>
    <input type="password" name="current_password" required>
    <label for="password">New Password</label>
    <input type="password" name="new_password" required>
    <input type="submit" name="change_password" value="Change Password">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <input type="submit" name="delete_account" value="Delete Account">
</form>

</body>
</html>
