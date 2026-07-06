<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf_or_abort(string $redirect): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';

    if ($stored === '' || !is_string($submitted) || !hash_equals($stored, $submitted)) {
        flash_set('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
        header('Location: ' . $redirect);
        exit;
    }
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function is_local_environment(): bool
{
    $rawHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    $hostname = parse_url('http://' . $rawHost, PHP_URL_HOST) ?: $rawHost;

    return in_array($hostname, ['localhost', '127.0.0.1', '::1'], true);
}

function build_reset_url(string $email, string $token): string
{
    $https = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));

    $scriptDir = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/proses')));
    $baseDir = preg_replace('#/proses$#', '', rtrim($scriptDir, '/'));

    return $scheme . '://' . $host . $baseDir . '/reset_password.php?email=' . rawurlencode($email) . '&token=' . rawurlencode($token);
}
