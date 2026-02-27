<?php
$error = $_GET['error'] ?? null;
$signup_success = isset($_GET['signup']) && $_GET['signup'] === 'success';

$error_messages = [
    'missing_fields'      => 'Please fill in all required fields.',
    'user_not_found'      => 'No account found with that username.',
    'account_deleted'     => 'This account has been deactivated. Contact support.',
    'invalid_password'    => 'Incorrect password.',
    'invalid_credentials' => 'Invalid username or password.',
    'username_taken'      => 'That username is already taken.',
    'signup_failed'       => 'Something went wrong. Please try again.',
    'not_logged_in'       => 'You must be logged in to view that page.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Media</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

<div class="w-full max-w-4xl">

    <?php if ($signup_success): ?>
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700 text-sm text-center">
            Account created successfully. You can now log in.
        </div>
    <?php elseif ($error): ?>
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-700 text-sm text-center">
            <?= htmlspecialchars($error_messages[$error] ?? 'An unknown error occurred.') ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Login -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Log in</h2>
            <form action="login.php" method="post" class="space-y-4">
                <div>
                    <label for="login_username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" id="login_username"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="login_password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="login_password"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                    Log in
                </button>
            </form>
        </div>

        <!-- Sign up -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Create account</h2>
            <form action="signup.php" method="post" class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="firstname" class="block text-sm font-medium text-gray-700 mb-1">First name</label>
                        <input type="text" name="firstname" id="firstname"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="lastname" class="block text-sm font-medium text-gray-700 mb-1">Last name</label>
                        <input type="text" name="lastname" id="lastname"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                <div>
                    <label for="signup_username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" id="signup_username"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="signup_password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="signup_password"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="bday" class="block text-sm font-medium text-gray-700 mb-1">Birthday <span class="text-gray-400 font-normal">(optional)</span></label>
                    <input type="date" name="bday" id="bday"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <button type="submit"
                        class="w-full bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                    Create account
                </button>
            </form>
        </div>

    </div>
</div>

</body>
</html>
