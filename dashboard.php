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

<div class="w-full max-w-4xl mx-auto">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-600">Signed in as <span class="font-medium text-gray-800"><?= htmlspecialchars($NAME) ?></span></p>
        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
            <button type="submit" name="logout" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">Sign out</button>
        </form>
    </div>

    <?php if ($success): ?>
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700 text-sm">
            Name updated successfully.
        </div>
    <?php endif; ?>

    <div class="flex gap-6">

        <!-- Vertical tabs -->
        <div class="w-44 shrink-0">
            <nav class="bg-white rounded-2xl shadow-sm border border-gray-200 p-2 flex flex-col gap-1">
                <?php
                $tabs = [
                    'profile'  => 'Profile',
                    'account'  => 'Account',
                    'security' => 'Security',
                    'danger'   => 'Danger Zone',
                ];
                foreach ($tabs as $key => $label):
                    $isActive = $activeTab === $key;
                    $base     = 'w-full text-left px-3 py-2 rounded-lg text-sm transition-colors';
                    if ($key === 'danger') {
                        $cls = $isActive ? "$base bg-red-50 text-red-600 font-medium" : "$base text-red-400 hover:bg-red-50 hover:text-red-600";
                    } else {
                        $cls = $isActive ? "$base bg-gray-100 text-gray-900 font-medium" : "$base text-gray-500 hover:bg-gray-50 hover:text-gray-700";
                    }
                ?>
                    <button class="<?= $cls ?>" onclick="switchTab('<?= $key ?>')"><?= $label ?></button>
                <?php endforeach; ?>
            </nav>
        </div>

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
