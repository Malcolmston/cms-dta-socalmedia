<?php
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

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

