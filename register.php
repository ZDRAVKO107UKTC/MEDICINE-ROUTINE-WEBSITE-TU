<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

verify_csrf();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);

    if (!empty($username) && !empty($email) && !empty($age)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $generatedPassword = generate_password();

            // The password exists only in the email, so keep the account only if that was sent.
            $conn->begin_transaction();
            $conn->execute_query(
                "INSERT INTO users (username, email, age, password) VALUES (?, ?, ?, ?)",
                [$username, $email, (int)$age, password_hash($generatedPassword, PASSWORD_DEFAULT)]
            );
            $body = "Здравей, " . htmlspecialchars($username) . "!<br>Вашата автоматично генерирана парола е: <strong>"
                . htmlspecialchars($generatedPassword) . "</strong>";
            if (send_mail($email, 'Password for Medicine System', $body)) {
                $conn->commit();
                $success = "Регистрацията е успешна! Паролата е изпратена на вашия имейл.";
            } else {
                $conn->rollback();
                $error = "Имейлът не можа да бъде изпратен и регистрацията не е записана. Опитайте по-късно.";
            }
        } else {
            $error = "Потребителското име е вече заето.";
        }
    } else {
        $error = "Моля, попълнете всички полета.";
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6">Регистрация на потребител</h2>

        <?php if ($error): ?>
            <p class="text-red-600 mb-4 text-sm"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="text-green-600 mb-4 text-sm"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium mb-1">Потребителско име:</label>
                <input type="text" name="username" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Имейл:</label>
                <input type="email" name="email" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Възраст:</label>
                <input type="number" name="age" min="1" max="120" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                Регистрирай ме
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            Вече имате акаунт? <a href="login.php" class="text-blue-600 hover:underline">Влезте тук</a>.
        </p>
    </div>
</body>
</html>