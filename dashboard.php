<?php
session_start();

require_once __DIR__ . '/Account.php';
require_once __DIR__ . '/Basic.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in'] ) {
    header('Location: index.php?error=not_logged_in');
    exit;
}

$account = Basic::load($_SESSION['user_id']);

$NAME     = $account->getFirstname() . ' ' . $account->getLastname();
$USERNAME = $account->getUsername();
$ROLE     = $account->getRole();

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['change_name'])) {
    $account->renameBy($_POST['new_firstname'], $_POST['new_lastname']);
    header("Location: dashboard.php?tab=profile&success=1");
    exit;
}

if (isset($_POST['change_username'])) {
    $account->changeUsername($_POST['new_username']);
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['change_password'])) {
    $account->changePassword($_POST['new_password']);
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['delete_account'])) {
    $account->delete();
    session_destroy();
    header("Location: index.php");
    exit;
}

$activeTab = $_GET['tab'] ?? 'profile';
$success   = isset($_GET['success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gray-100 p-6">

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" name="logout" value="Logout">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label>First name</label>
    <input type="text" value="<?php echo $account->getFirstname(); ?>" readonly disabled>
    <label>Last name</label>
    <input type="text" value="<?php echo $account->getLastname(); ?>" readonly disabled>
    <label>New first name</label>
    <input type="text" name="new_firstname" required>
    <label>New last name</label>
    <input type="text" name="new_lastname" required>
    <input type="submit" name="change_name" value="Change Name">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label>Username</label>
    <input type="text" value="<?php echo $USERNAME; ?>" readonly disabled>
    <label>New Username</label>
    <input type="text" name="new_username" required>
    <input type="submit" name="change_username" value="Change Username">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label>New Password</label>
    <input type="password" name="new_password" required>
    <input type="submit" name="change_password" value="Change Password">
</form>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" name="delete_account" value="Delete Account">
</form>

</body>
</html>
