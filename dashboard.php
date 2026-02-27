<?php
session_start();

require_once __DIR__ . '/Account.php';
require_once __DIR__ . '/Basic.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    header('Location: index.php?error=not_logged_in');
    exit;
}

$account = Basic::load($_SESSION['user_id']);

$NAME     = $account->getFirstname() . ' ' . $account->getLastname();
$USERNAME = $account->getUsername();
$ROLE     = $account->getRole();
$self     = htmlspecialchars($_SERVER['PHP_SELF']);

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['change_name'])) {
    $account->renameBy($_POST['new_firstname'], $_POST['new_lastname']);
    header("Location: dashboard.php?tab=profile&success=name");
    exit;
}

if (isset($_POST['change_bio'])) {
    $account->changeBio($_POST['new_bio'] ?? '');
    header("Location: dashboard.php?tab=profile&success=bio");
    exit;
}

if (isset($_POST['change_image']) && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $binary = file_get_contents($_FILES['profile_image']['tmp_name']);
    $account->changeImage($binary);
    header("Location: dashboard.php?tab=profile&success=image");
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
$success   = $_GET['success'] ?? null;

$successMessages = [
    'name'  => 'Name updated successfully.',
    'bio'   => 'Bio updated successfully.',
    'image' => 'Profile photo updated successfully.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 p-6">

<div class="w-full max-w-4xl mx-auto">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-600">Signed in as <span class="font-medium text-gray-800"><?= htmlspecialchars($NAME) ?></span></p>
        <form method="POST" action="<?= $self ?>">
            <button type="submit" name="logout" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">Sign out</button>
        </form>
    </div>

    <?php if ($success && isset($successMessages[$success])): ?>
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700 text-sm">
            <?= $successMessages[$success] ?>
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

        <!-- Tab panels -->
        <div class="flex-1">

            <!-- Profile -->
            <div id="tab-profile" class="<?= $activeTab !== 'profile' ? 'hidden' : '' ?> space-y-4">

                <!-- Profile photo -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-base font-semibold text-gray-800 mb-4">Profile photo</h2>
                    <div class="flex items-center gap-5">
                        <img src="<?= $account->getImage() ? 'image.php?user_id=' . $account->getId() : 'https://ui-avatars.com/api/?name=' . urlencode($NAME) . '&size=128&background=e2e8f0&color=475569' ?>"
                             alt="Profile photo"
                             class="w-20 h-20 rounded-full object-cover border border-gray-200 shrink-0">
                        <form method="POST" enctype="multipart/form-data" action="<?= $self ?>" class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload new photo</label>
                            <div class="flex gap-2">
                                <input type="file" name="profile_image" accept="image/*" required
                                       class="flex-1 text-sm text-gray-500
                                              file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0
                                              file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700
                                              hover:file:bg-gray-200 file:cursor-pointer">
                                <button type="submit" name="change_image"
                                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-1.5 rounded-lg transition-colors shrink-0">
                                    Upload
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Bio -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-base font-semibold text-gray-800 mb-4">Bio</h2>
                    <form method="POST" action="<?= $self ?>" class="space-y-3">
                        <textarea name="new_bio" rows="4" maxlength="2000"
                                  placeholder="Write something about yourself…"
                                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"><?= htmlspecialchars($account->getBio() ?? '') ?></textarea>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Max 2000 characters</span>
                            <button type="submit" name="change_bio"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors">
                                Save bio
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Display name -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-base font-semibold text-gray-800 mb-4">Display name</h2>
                    <form method="POST" action="<?= $self ?>" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">First name</label>
                                <input type="text" disabled value="<?= htmlspecialchars($account->getFirstname()) ?>"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-gray-50 text-gray-400">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Last name</label>
                                <input type="text" disabled value="<?= htmlspecialchars($account->getLastname()) ?>"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-gray-50 text-gray-400">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New first name</label>
                                <input type="text" name="new_firstname" required
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New last name</label>
                                <input type="text" name="new_lastname" required
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        <button type="submit" name="change_name"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                            Save changes
                        </button>
                    </form>
                </div>

            </div>

            <!-- Account -->
            <div id="tab-account" class="<?= $activeTab !== 'account' ? 'hidden' : '' ?>">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">Account</h2>
                    <form method="POST" action="<?= $self ?>" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current username</label>
                            <input type="text" disabled value="<?= htmlspecialchars($USERNAME) ?>"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-gray-50 text-gray-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New username</label>
                            <input type="text" name="new_username" required
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <button type="submit" name="change_username"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                            Update username
                        </button>
                    </form>
                </div>
            </div>

            <!-- Security -->
            <div id="tab-security" class="<?= $activeTab !== 'security' ? 'hidden' : '' ?>">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">Security</h2>
                    <form method="POST" action="<?= $self ?>" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New password</label>
                            <input type="password" name="new_password" required
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <button type="submit" name="change_password"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                            Update password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div id="tab-danger" class="<?= $activeTab !== 'danger' ? 'hidden' : '' ?>">
                <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-8">
                    <h2 class="text-xl font-semibold text-red-600 mb-2">Danger Zone</h2>
                    <p class="text-sm text-gray-500 mb-6">This will permanently deactivate your account.</p>
                    <form method="POST" action="<?= $self ?>"
                          onsubmit="return confirm('Are you sure? This cannot be undone.')">
                        <button type="submit" name="delete_account"
                                class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                            Delete account
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function switchTab(name) {
        ['profile', 'account', 'security', 'danger'].forEach(t => {
            document.getElementById('tab-' + t).classList.add('hidden');
        });
        document.getElementById('tab-' + name).classList.remove('hidden');

        document.querySelectorAll('nav button').forEach(b => {
            const isDanger = b.textContent.trim() === 'Danger Zone';
            b.className = 'w-full text-left px-3 py-2 rounded-lg text-sm transition-colors ' +
                (isDanger ? 'text-red-400 hover:bg-red-50 hover:text-red-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-700');
        });

        const active = document.querySelector('[onclick="switchTab(\'' + name + '\')"]');
        const isDanger = name === 'danger';
        active.className = 'w-full text-left px-3 py-2 rounded-lg text-sm transition-colors font-medium ' +
            (isDanger ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-900');

        history.replaceState(null, '', '?tab=' + name);
    }
</script>
</body>
</html>
