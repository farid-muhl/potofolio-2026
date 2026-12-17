<?php
declare(strict_types=1);
session_start();
function back(): never { header('Location: /?error=1#kontak'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
$csrf = (string)($_POST['csrf'] ?? '');
if (!hash_equals((string)($_SESSION['csrf'] ?? ''), $csrf)) {
    back();
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || mb_strlen($name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190 ||
    $subject === '' || mb_strlen($subject) > 150 ||
    $message === '' || mb_strlen($message) > 5000) {
    header('Location: /?error=1#kontak');
    exit;
}

require __DIR__ . '/config/database.php';
try {
    $stmt = db()->prepare(
        'INSERT INTO messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)'
    );
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);
    header('Location: /?sent=1#kontak');
    exit;
} catch (Throwable $e) {
    error_log('Contact form error: ' . $e->getMessage());
    header('Location: /?error=1#kontak');
    exit;
}
