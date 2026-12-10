<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';
require_login();

$userId = (int)$_SESSION['user_id'];
$role = $_SESSION['user_role'];
$errors = [];
$success = '';

try {
    if ($role === 'Freelancer') {
        $statement = $conn->prepare(
            'SELECT u.FullName, u.Email, f.ProfessionalTitle, f.Bio, f.HourlyRate, f.ExperienceYears, f.PortfolioURL
             FROM Users u INNER JOIN Freelancers f ON f.UserID = u.UserID WHERE u.UserID = ?'
        );
    } elseif ($role === 'Client') {
        $statement = $conn->prepare(
            'SELECT u.FullName, u.Email, c.OrganizationName, c.ContactPerson, c.Phone, c.Address
             FROM Users u INNER JOIN Clients c ON c.UserID = u.UserID WHERE u.UserID = ?'
        );
    } else {
        http_response_code(403);
        exit('This profile page is for freelancer and client accounts.');
    }
    $statement->execute([$userId]);
    $profile = $statement->fetch();

    if (!$profile) {
        http_response_code(404);
        exit('Profile not found. Contact the project administrator.');
    }
} catch (PDOException $exception) {
    error_log('Profile load failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('We could not load your profile right now.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    } else {
        $fullName = isset($_POST['full_name']) && is_string($_POST['full_name']) ? trim($_POST['full_name']) : '';
        if ($fullName === '' || strlen($fullName) > 100) {
            $errors[] = 'Enter your name (up to 100 characters).';
        }

        if ($role === 'Freelancer') {
            $title = isset($_POST['professional_title']) && is_string($_POST['professional_title']) ? trim($_POST['professional_title']) : '';
            $bio = isset($_POST['bio']) && is_string($_POST['bio']) ? trim($_POST['bio']) : '';
            $rate = isset($_POST['hourly_rate']) && is_string($_POST['hourly_rate']) ? trim($_POST['hourly_rate']) : '';
            $years = isset($_POST['experience_years']) && is_string($_POST['experience_years']) ? trim($_POST['experience_years']) : '';
            $portfolio = isset($_POST['portfolio_url']) && is_string($_POST['portfolio_url']) ? trim($_POST['portfolio_url']) : '';

            if ($title === '' || strlen($title) > 100) {
                $errors[] = 'Enter a professional title (up to 100 characters).';
            }
            if ($rate !== '' && (!is_numeric($rate) || (float)$rate < 0)) {
                $errors[] = 'Hourly rate must be a non-negative number.';
            }
            if ($years !== '' && (!ctype_digit($years) || (int)$years > 100)) {
                $errors[] = 'Experience must be a whole number from 0 to 100.';
            }
            if ($portfolio !== '' && (!filter_var($portfolio, FILTER_VALIDATE_URL) || strlen($portfolio) > 500)) {
                $errors[] = 'Enter a valid portfolio URL of up to 500 characters.';
            }

            if (!$errors) {
                try {
                    $conn->beginTransaction();
                    $updateUser = $conn->prepare('UPDATE Users SET FullName = ? WHERE UserID = ? AND UserRole = ?');
                    $updateUser->execute([$fullName, $userId, 'Freelancer']);
                    $updateProfile = $conn->prepare(
                        'UPDATE Freelancers SET ProfessionalTitle = ?, Bio = ?, HourlyRate = ?, ExperienceYears = ?, PortfolioURL = ? WHERE UserID = ?'
                    );
                    $updateProfile->execute([
                        $title,
                        $bio !== '' ? $bio : null,
                        $rate !== '' ? $rate : null,
                        $years !== '' ? (int)$years : null,
                        $portfolio !== '' ? $portfolio : null,
                        $userId,
                    ]);
                    $conn->commit();
                    $_SESSION['full_name'] = $fullName;
                    $success = 'Your profile has been updated.';
                    $profile = array_merge($profile, [
                        'FullName' => $fullName,
                        'ProfessionalTitle' => $title,
                        'Bio' => $bio,
                        'HourlyRate' => $rate,
                        'ExperienceYears' => $years,
                        'PortfolioURL' => $portfolio,
                    ]);
                } catch (PDOException $exception) {
                    if ($conn->inTransaction()) {
                        $conn->rollBack();
                    }
                    error_log('Freelancer profile update failed: ' . $exception->getMessage());
                    $errors[] = 'We could not save your profile. Please try again.';
                }
            }
        } else {
            $organization = isset($_POST['organization_name']) && is_string($_POST['organization_name']) ? trim($_POST['organization_name']) : '';
            $contact = isset($_POST['contact_person']) && is_string($_POST['contact_person']) ? trim($_POST['contact_person']) : '';
            $phone = isset($_POST['phone']) && is_string($_POST['phone']) ? trim($_POST['phone']) : '';
            $address = isset($_POST['address']) && is_string($_POST['address']) ? trim($_POST['address']) : '';

            if (strlen($organization) > 150 || strlen($contact) > 100 || strlen($phone) > 20 || strlen($address) > 255) {
                $errors[] = 'Please check the length of your organization, contact, phone, and address fields.';
            }

            if (!$errors) {
                try {
                    $conn->beginTransaction();
                    $updateUser = $conn->prepare('UPDATE Users SET FullName = ? WHERE UserID = ? AND UserRole = ?');
                    $updateUser->execute([$fullName, $userId, 'Client']);
                    $updateProfile = $conn->prepare(
                        'UPDATE Clients SET OrganizationName = ?, ContactPerson = ?, Phone = ?, Address = ? WHERE UserID = ?'
                    );
                    $updateProfile->execute([
                        $organization !== '' ? $organization : null,
                        $contact !== '' ? $contact : null,
                        $phone !== '' ? $phone : null,
                        $address !== '' ? $address : null,
                        $userId,
                    ]);
                    $conn->commit();
                    $_SESSION['full_name'] = $fullName;
                    $success = 'Your profile has been updated.';
                    $profile = array_merge($profile, [
                        'FullName' => $fullName,
                        'OrganizationName' => $organization,
                        'ContactPerson' => $contact,
                        'Phone' => $phone,
                        'Address' => $address,
                    ]);
                } catch (PDOException $exception) {
                    if ($conn->inTransaction()) {
                        $conn->rollBack();
                    }
                    error_log('Client profile update failed: ' . $exception->getMessage());
                    $errors[] = 'We could not save your profile. Please try again.';
                }
            }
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
    <title>My profile | SkillBridge AI</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
</head>
<body>
<main class="auth-page">
    <div class="auth-topbar">
        <a class="auth-inline-link" href="<?= e(app_url('index.php')) ?>">← SkillBridge AI home</a>
        <nav aria-label="Account pages" style="display: flex; gap: 16px;">
            <a class="auth-inline-link" href="<?= e(app_url('payments.php')) ?>">Payments</a>
            <a class="auth-inline-link" href="<?= e(app_url('reviews.php')) ?>">Reviews</a>
        </nav>
        <form method="post" action="<?= e(app_url('auth/logout.php')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <button
    type="submit"
    style="
        appearance: none;
        padding: 11px 24px;
        border: 1px solid #4F67E8;
        border-radius: 9px;
        background: #FFFFFF;
        color: #354DC8;
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    "
>
    Log out
</button>
        </form>
    </div>
    <div class="auth-card">
        <a class="auth-brand" href="<?= e(app_url('index.php')) ?>">
    SkillBridge <span>AI.</span></a>
        <h1>My <?= e(strtolower($role)) ?> profile</h1>
        <p class="auth-intro">Signed in as <?= e($profile['Email']) ?>.</p>
        <?php if ($success !== ''): ?>
            <div class="auth-message auth-message--success" role="status"><?= e($success) ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <div class="auth-message auth-message--error" role="alert"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form class="auth-form" method="post" action="<?= e(app_url('profile.php')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <div class="auth-field">
                <label for="full_name">Full name</label>
                <input id="full_name" name="full_name" maxlength="100" autocomplete="name" required value="<?= e($profile['FullName']) ?>">
            </div>

            <?php if ($role === 'Freelancer'): ?>
                <div class="auth-grid">
                    <div class="auth-field">
                        <label for="professional_title">Professional title</label>
                        <input id="professional_title" name="professional_title" maxlength="100" required value="<?= e($profile['ProfessionalTitle']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="hourly_rate">Hourly rate</label>
                        <input id="hourly_rate" name="hourly_rate" type="number" min="0" step="0.01" value="<?= e($profile['HourlyRate']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="experience_years">Years of experience</label>
                        <input id="experience_years" name="experience_years" type="number" min="0" max="100" step="1" value="<?= e($profile['ExperienceYears']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="portfolio_url">Portfolio URL</label>
                        <input id="portfolio_url" name="portfolio_url" type="url" maxlength="500" value="<?= e($profile['PortfolioURL']) ?>">
                    </div>
                </div>
                <div class="auth-field">
                    <label for="bio">Short bio</label>
                    <textarea id="bio" name="bio" maxlength="4000"><?= e($profile['Bio']) ?></textarea>
                </div>
            <?php else: ?>
                <div class="auth-grid">
                    <div class="auth-field">
                        <label for="organization_name">Organization</label>
                        <input id="organization_name" name="organization_name" maxlength="150" value="<?= e($profile['OrganizationName']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="contact_person">Contact person</label>
                        <input id="contact_person" name="contact_person" maxlength="100" value="<?= e($profile['ContactPerson']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="phone">Phone</label>
                        <input id="phone" name="phone" type="tel" maxlength="20" value="<?= e($profile['Phone']) ?>">
                    </div>
                    <div class="auth-field">
                        <label for="address">Address</label>
                        <input id="address" name="address" maxlength="255" value="<?= e($profile['Address']) ?>">
                    </div>
                </div>
            <?php endif; ?>

            <button class="auth-button" type="submit">Save profile</button>
        </form>
    </div>
</main>
</body>
</html>
