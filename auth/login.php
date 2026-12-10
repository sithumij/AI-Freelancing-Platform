<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . app_url('profile.php'));
    exit;
}

$error = '';
$email = '';
$flash = take_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) && is_string($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if (!csrf_is_valid()) {
        $error = 'Your form expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Email or password is incorrect.';
    } else {
        try {
            $statement = $conn->prepare(
                'SELECT UserID, FullName, Email, PasswordHash, UserRole, AccountStatus FROM Users WHERE Email = ?'
            );
            $statement->execute([$email]);
            $user = $statement->fetch();

            if ($user && $user['AccountStatus'] === 'Active' && password_verify($password, $user['PasswordHash'])) {
                if (password_needs_rehash($user['PasswordHash'], PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateHash = $conn->prepare('UPDATE Users SET PasswordHash = ? WHERE UserID = ?');
                    $updateHash->execute([$newHash, $user['UserID']]);
                }

                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['UserID'];
                $_SESSION['user_role'] = $user['UserRole'];
                $_SESSION['full_name'] = $user['FullName'];
                unset($_SESSION['csrf_token']);
                header('Location: ' . app_url('profile.php'));
                exit;
            }

            $error = 'Email or password is incorrect.';
        } catch (PDOException $exception) {
            error_log('Login failed: ' . $exception->getMessage());
            $error = 'We could not sign you in right now. Please try again.';
        }
    }
}

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | SkillBridge AI</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
</head>
<body>
<main class="auth-page login-page">
    <div class="auth-card auth-card--narrow">
        <a href="<?= e(app_url('index.php')) ?>" class="auth-brand">
    SkillBridge <span>AI.</span></a>
        <h1>Welcome back</h1>
        <p class="auth-intro">Log in to manage your SkillBridge AI profile.</p>

        <?php if ($flash): ?>
            <div class="auth-message auth-message--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="auth-message auth-message--error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="auth-form" method="post" action="<?= e(app_url('auth/login.php')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <div class="auth-field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="150" autocomplete="username" required value="<?= e($email) ?>">
            </div>
            <div class="auth-field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="auth-button" type="submit">Log in</button>
        </form>
        <p class="auth-links">New to SkillBridge AI? <a href="<?= e(app_url('auth/register.php')) ?>">Create an account</a></p>
        <p class="auth-links"><a href="<?= e(app_url('index.php')) ?>">Back to home</a></p>
    </div>
</main>
</body>
</html>
