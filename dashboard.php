<?php

?>

<h1>Dashboard</h1>
<?php
if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in'] ) {
    header('Location: index.php?error=not_logged_in');
    exit;
}
?>

