<?php
use PHPMailer\PHPMailer\PHPMailer;

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

/** Reject a POST request that does not carry the token of the visitor's own session. */
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && !(isset($_SESSION['csrf'], $_POST['csrf']) && is_string($_POST['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
        http_response_code(403);
        exit('error|Невалидна или изтекла форма. Презаредете страницата и опитайте отново.');
    }
}

function generate_password(int $length = 12): string
{
    $chars = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

/** Send an HTML email with the SMTP_* settings. Returns false, and logs why, if it was not sent. */
function send_mail(string $to, string $subject, string $body): bool
{
    try {
        $autoload = __DIR__ . '/phpmailer/vendor/autoload.php';
        if (!is_file($autoload)) {
            throw new RuntimeException('PHPMailer is missing: run "composer install" in the phpmailer folder.');
        }
        require_once $autoload;

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->CharSet = 'UTF-8';
        $mail->Host = config('SMTP_HOST', 'smtp.gmail.com');
        $mail->Port = (int)config('SMTP_PORT', '587');
        $mail->Username = config('SMTP_USER');
        $mail->Password = config('SMTP_PASS'); // for Gmail: an app password
        $mail->SMTPAuth = $mail->Username !== '';
        $mail->SMTPSecure = $mail->SMTPAuth ? PHPMailer::ENCRYPTION_STARTTLS : '';
        $mail->setFrom(config('SMTP_FROM', $mail->Username), 'Medicine System');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        return $mail->send();
    } catch (Throwable $e) {
        error_log('Email was not sent: ' . $e->getMessage());
        return false;
    }
}
?>
