<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

verify_csrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $users = $conn->execute_query("SELECT id FROM users WHERE email = ?", [$email])->fetch_all(MYSQLI_ASSOC);

    if (count($users) === 1) {
        $newPassword = generate_password();
        $sent = send_mail($email, 'Възстановяване на парола', 'Вашата нова парола е: <strong>' . htmlspecialchars($newPassword) . '</strong>');
        // Change the password only once the new one is on its way.
        if ($sent) {
            $conn->execute_query("UPDATE users SET password = ? WHERE id = ?", [password_hash($newPassword, PASSWORD_DEFAULT), $users[0]['id']]);
        }
    }

    // The same answer in every case, so the form does not reveal who has an account.
    echo "success|Ако има акаунт с този имейл, изпратихме нова парола на него.";
    exit();
}
?>

<!-- HTML + Tailwind -->
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Забравена парола</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-400 to-purple-500 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-700">Забравена парола</h2>

    <div id="alert" class="hidden p-4 mb-4 text-sm rounded-lg" role="alert"></div>

    <form id="forgotForm" class="space-y-5">
        <?= csrf_field() ?>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Имейл адрес</label>
            <input type="email" name="email" id="email" required
                   class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:border-transparent">
        </div>
        <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition">
            Изпрати нова парола
        </button>
        <a href="login.php" class="text-blue-600 hover:underline">Върни се обратно</a>
    </form>
</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const alertBox = document.getElementById('alert');

    const formData = new FormData(e.target);

    const response = await fetch('forgot_password.php', {
        method: 'POST',
        body: formData
    });

    const text = await response.text();
    const [status, message] = text.split('|');

    if (status === 'success') {
        alertBox.className = 'p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg';
    } else {
        alertBox.className = 'p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg';
    }

    alertBox.textContent = message;
    alertBox.classList.remove('hidden');
});
</script>

</body>
</html>
