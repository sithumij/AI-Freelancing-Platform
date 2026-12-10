<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . app_url('profile.php'));
    exit;
}

$errors = [];
$values = [
    'full_name' => '', 'email' => '', 'role' => 'Freelancer',
    'professional_title' => '', 'bio' => '', 'hourly_rate' => '',
    'experience_years' => '', 'portfolio_url' => '',
    'organization_name' => '', 'contact_person' => '', 'phone' => '', 'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $_) {
        if (isset($_POST[$field]) && is_string($_POST[$field])) {
            $values[$field] = trim($_POST[$field]);
        }
    }

    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (!csrf_is_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    }
    if ($values['full_name'] === '' || strlen($values['full_name']) > 100) {
        $errors[] = 'Enter your name (up to 100 characters).';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 150) {
        $errors[] = 'Enter a valid email address (up to 150 characters).';
    }
    if (!in_array($values['role'], ['Freelancer', 'Client'], true)) {
        $errors[] = 'Choose Freelancer or Client as your account type.';
    }
    if (strlen($password) < 12 || strlen($password) > 72) {
        $errors[] = 'Use a password with at least 12 characters and no more than 72 bytes.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'The passwords do not match.';
    }

    if ($values['role'] === 'Freelancer') {
        if ($values['professional_title'] === '' || strlen($values['professional_title']) > 100) {
            $errors[] = 'Enter a professional title (up to 100 characters).';
        }
        if ($values['hourly_rate'] !== '' && (!is_numeric($values['hourly_rate']) || (float)$values['hourly_rate'] < 0)) {
            $errors[] = 'Hourly rate must be a non-negative number.';
        }
        if ($values['experience_years'] !== '' && (!ctype_digit($values['experience_years']) || (int)$values['experience_years'] > 100)) {
            $errors[] = 'Experience must be a whole number from 0 to 100.';
        }
        if ($values['portfolio_url'] !== '' && (!filter_var($values['portfolio_url'], FILTER_VALIDATE_URL) || strlen($values['portfolio_url']) > 500)) {
            $errors[] = 'Enter a valid portfolio URL of up to 500 characters.';
        }
    }

    if ($values['role'] === 'Client') {
        if ($values['organization_name'] !== '' && strlen($values['organization_name']) > 150) {
            $errors[] = 'Organization name must be 150 characters or fewer.';
        }
        if ($values['contact_person'] !== '' && strlen($values['contact_person']) > 100) {
            $errors[] = 'Contact person must be 100 characters or fewer.';
        }
        if ($values['phone'] !== '' && strlen($values['phone']) > 20) {
            $errors[] = 'Phone number must be 20 characters or fewer.';
        }
        if ($values['address'] !== '' && strlen($values['address']) > 255) {
            $errors[] = 'Address must be 255 characters or fewer.';
        }
    }

    if (!$errors) {
        try {
            $email = strtolower($values['email']);
            $check = $conn->prepare('SELECT UserID FROM Users WHERE Email = ?');
            $check->execute([$email]);

            if ($check->fetch()) {
                $errors[] = 'An account with that email already exists. Please log in instead.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $conn->beginTransaction();

                $insertUser = $conn->prepare(
                    'INSERT INTO Users (FullName, Email, PasswordHash, UserRole) OUTPUT INSERTED.UserID VALUES (?, ?, ?, ?)'
                );
                $insertUser->execute([$values['full_name'], $email, $passwordHash, $values['role']]);
                $userId = (int)$insertUser->fetchColumn();

                if ($values['role'] === 'Freelancer') {
                    $insertProfile = $conn->prepare(
                        'INSERT INTO Freelancers (UserID, ProfessionalTitle, Bio, HourlyRate, ExperienceYears, PortfolioURL) VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $insertProfile->execute([
                        $userId,
                        $values['professional_title'],
                        $values['bio'] !== '' ? $values['bio'] : null,
                        $values['hourly_rate'] !== '' ? $values['hourly_rate'] : null,
                        $values['experience_years'] !== '' ? (int)$values['experience_years'] : null,
                        $values['portfolio_url'] !== '' ? $values['portfolio_url'] : null,
                    ]);
                } else {
                    $insertProfile = $conn->prepare(
                        'INSERT INTO Clients (UserID, OrganizationName, ContactPerson, Phone, Address) VALUES (?, ?, ?, ?, ?)'
                    );
                    $insertProfile->execute([
                        $userId,
                        $values['organization_name'] !== '' ? $values['organization_name'] : null,
                        $values['contact_person'] !== '' ? $values['contact_person'] : $values['full_name'],
                        $values['phone'] !== '' ? $values['phone'] : null,
                        $values['address'] !== '' ? $values['address'] : null,
                    ]);
                }

                $conn->commit();
                set_flash('success', 'Your account was created. Please log in.');
                header('Location: ' . app_url('auth/login.php'));
                exit;
            }
        } catch (PDOException $exception) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            error_log('Registration failed: ' . $exception->getMessage());
            $errors[] = 'We could not create your account. Check whether the email is already registered and try again.';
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
    <title>Create account | SkillBridge AI</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
</head>
<body>
<main class="auth-page register-page">
    <div class="auth-card">
        <a href="<?= e(app_url('index.php')) ?>" class="auth-brand">
    SkillBridge <span>AI.</span></a>
        <h1>Create your account</h1>
        <p class="auth-intro">Join SkillBridge AI as a freelancer or client.</p>

        <?php foreach ($errors as $error): ?>
            <div class="auth-message auth-message--error" role="alert"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form class="auth-form" method="post" action="<?= e(app_url('auth/register.php')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <div class="auth-grid">
                <div class="auth-field">
                    <label for="full_name">Full name</label>
                    <input id="full_name" name="full_name" maxlength="100" autocomplete="name" required value="<?= e($values['full_name']) ?>">
                </div>
                <div class="auth-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="150" autocomplete="email" required value="<?= e($values['email']) ?>">
                </div>
            </div>
            <div class="auth-grid">
                <div class="auth-field">
                    <label for="role">Account type</label>
                    <select id="role" name="role" required>
                        <option value="Freelancer" <?= $values['role'] === 'Freelancer' ? 'selected' : '' ?>>Freelancer</option>
                        <option value="Client" <?= $values['role'] === 'Client' ? 'selected' : '' ?>>Client</option>
                    </select>
                </div>
                <div class="auth-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
                    <span class="auth-help">At least 12 characters.</span>
                </div>
            </div>
            <div class="auth-field">
                <label for="confirm_password">Confirm password</label>
                <input id="confirm_password" name="confirm_password" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
            </div>

            <section id="freelancer-fields">
                <h2>Freelancer profile</h2>
                <div class="auth-grid">
                    <div class="auth-field">
                        <label for="professional_title">Professional title</label>
                        <input id="professional_title" name="professional_title" maxlength="100" value="<?= e($values['professional_title']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="hourly_rate">Hourly rate (optional)</label>
                        <input id="hourly_rate" name="hourly_rate" type="number" min="0" step="0.01" value="<?= e($values['hourly_rate']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="experience_years">Years of experience (optional)</label>
                        <input id="experience_years" name="experience_years" type="number" min="0" max="100" step="1" value="<?= e($values['experience_years']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="portfolio_url">Portfolio URL (optional)</label>
                        <input id="portfolio_url" name="portfolio_url" type="url" maxlength="500" value="<?= e($values['portfolio_url']) ?>">
                    </div>
                </div>
                <div class="auth-field">
                    <label for="bio">Short bio (optional)</label>
                    <textarea id="bio" name="bio" maxlength="4000"><?= e($values['bio']) ?></textarea>
                </div>
            </section>

            <section id="client-fields" hidden>
                <h2>Client profile</h2>
                <div class="auth-grid">
                    <div class="auth-field">
                        <label for="organization_name">Organization (optional)</label>
                        <input id="organization_name" name="organization_name" maxlength="150" value="<?= e($values['organization_name']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="contact_person">Contact person (optional)</label>
                        <input id="contact_person" name="contact_person" maxlength="100" value="<?= e($values['contact_person']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="phone">Phone (optional)</label>
                        <input id="phone" name="phone" type="tel" maxlength="20" value="<?= e($values['phone']) ?>">
                    </div>
                </div>
                <div class="auth-field">
                    <label for="address">Address (optional)</label>
                    <input id="address" name="address" maxlength="255" value="<?= e($values['address']) ?>">
                </div>
            </section>

            <button class="auth-button" type="submit">Create account</button>
        </form>
        <p class="auth-links">Already registered? <a href="<?= e(app_url('auth/login.php')) ?>">Log in</a></p>
    </div>
</main>
<script>
const roleSelect = document.getElementById('role');
const freelancerFields = document.getElementById('freelancer-fields');
const clientFields = document.getElementById('client-fields');
const professionalTitle = document.getElementById('professional_title');
function updateRoleFields() {
    const isFreelancer = roleSelect.value === 'Freelancer';
    freelancerFields.hidden = !isFreelancer;
    clientFields.hidden = isFreelancer;
    professionalTitle.required = isFreelancer;
}
roleSelect.addEventListener('change', updateRoleFields);
updateRoleFields();
</script>
</body>
</html>
