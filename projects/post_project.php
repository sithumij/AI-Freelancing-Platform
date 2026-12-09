<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_role('Client');

$clientQuery = $conn->prepare(
    'SELECT ClientID FROM Clients WHERE UserID = ?'
);
$clientQuery->execute([$_SESSION['user_id']]);
$client = $clientQuery->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    http_response_code(403);
    exit('Client profile not found.');
}

$clientID = (int) $client['ClientID'];

$message = '';
$error = '';

$values = [
    'title' => '',
    'description' => '',
    'budget' => '',
    'start_date' => '',
    'deadline' => ''
];

$selectedSkills = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['title'] = trim($_POST['title'] ?? '');
    $values['description'] = trim($_POST['description'] ?? '');
    $values['budget'] = trim($_POST['budget'] ?? '');
    $values['start_date'] = trim($_POST['start_date'] ?? '');
    $values['deadline'] = trim($_POST['deadline'] ?? '');

    $selectedSkills = $_POST['skills'] ?? [];

    if (!is_array($selectedSkills)) {
        $selectedSkills = [];
    }

    if (
        $values['title'] === '' ||
        $values['description'] === '' ||
        $values['budget'] === ''
    ) {
        $error = 'Please complete all required fields.';
    } elseif (
        !is_numeric($values['budget']) ||
        (float) $values['budget'] < 0
    ) {
        $error = 'Please enter a valid project budget.';
    } elseif (
        $values['start_date'] !== '' &&
        $values['deadline'] !== '' &&
        $values['deadline'] < $values['start_date']
    ) {
        $error = 'The deadline cannot be earlier than the start date.';
    } else {
        try {
            $conn->beginTransaction();

            $sql = "
                INSERT INTO Projects
                (
                    ClientID,
                    ProjectTitle,
                    ProjectDescription,
                    Budget,
                    StartDate,
                    Deadline,
                    ProjectStatus
                )
                OUTPUT INSERTED.ProjectID
                VALUES (?, ?, ?, ?, ?, ?, 'Open')
            ";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $clientID,
                $values['title'],
                $values['description'],
                (float) $values['budget'],
                $values['start_date'] !== '' ? $values['start_date'] : null,
                $values['deadline'] !== '' ? $values['deadline'] : null
            ]);

            $projectID = (int) $stmt->fetchColumn();

            if (!empty($selectedSkills)) {
                $skillSql = "
                    INSERT INTO ProjectRequirements
                    (ProjectID, SkillID)
                    VALUES (?, ?)
                ";

                $skillStmt = $conn->prepare($skillSql);

                foreach ($selectedSkills as $skillID) {
                    $skillID = filter_var(
                        $skillID,
                        FILTER_VALIDATE_INT
                    );

                    if ($skillID === false || $skillID <= 0) {
                        throw new Exception('Invalid skill selection.');
                    }

                    $skillStmt->execute([
                        $projectID,
                        $skillID
                    ]);
                }
            }

            $conn->commit();

            $message = 'Your project has been posted successfully!';

            $values = [
                'title' => '',
                'description' => '',
                'budget' => '',
                'start_date' => '',
                'deadline' => ''
            ];

            $selectedSkills = [];

        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = 'Unable to post the project. Please check your details and try again.';
        }
    }
}

$skillQuery = $conn->query(
    'SELECT SkillID, SkillName FROM AISkills ORDER BY SkillName'
);

$allSkills = $skillQuery->fetchAll(PDO::FETCH_ASSOC);

function escapeHtml($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Post a Project | SkillBridge AI</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            margin: 0;
            background: #F8FAFC;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #172554;
        }

        .page-container {
            max-width: 850px;
            margin: 45px auto 75px;
            padding: 0 20px;
        }

        .project-card {
            background: #FFFFFF;
            padding: 38px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.08);
            border: 1px solid #E5E7EB;
        }

        .page-heading {
            margin: 0 0 8px;
            font-size: 30px;
            color: #172554;
        }

        .page-description {
            color: #64748B;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #172554;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 13px 15px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            background: #FFFFFF;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #4F67E8;
            box-shadow: 0 0 0 3px rgba(79, 103, 232, 0.12);
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .skills-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 18px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            background: #F8FAFC;
        }

        .skill-option {
            display: flex !important;
            align-items: center;
            gap: 9px;
            font-weight: 400 !important;
            margin: 0 !important;
            color: #334155 !important;
        }

        .skill-option input {
            width: auto;
            accent-color: #4F67E8;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #4F67E8;
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .submit-button:hover {
            background: #354DC8;
        }

        .message {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #4F67E8;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 650px) {
            .project-card {
                padding: 24px;
            }

            .page-heading {
                font-size: 25px;
            }

            .form-row,
            .skills-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <nav class="navbar">
        <a href="../index.php" class="logo">SkillBridge <span>AI.</span></a>

        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="index.php" class="active">Projects</a></li>
            <li><a href="../freelancer/">Freelancers</a></li>
            <li><a href="../auth/login.php">Login</a></li>
            <li><a href="../auth/register.php" class="nav-button">Join Now</a></li>
        </ul>
    </nav>
</header>

<main class="page-container">

    <div class="project-card">

        <h1 class="page-heading">Post a New AI Project</h1>

        <p class="page-description">
            Share your project requirements and connect with talented AI freelancers through SkillBridge AI.
        </p>

        <?php if ($message !== ''): ?>
            <div class="message success">
                <?= escapeHtml($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="message error">
                <?= escapeHtml($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label for="title">Project Title *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="200"
                    value="<?= escapeHtml($values['title']) ?>"
                    placeholder="Enter your project title"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Project Description *</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Describe your project requirements..."
                    required
                ><?= escapeHtml($values['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="budget">Project Budget *</label>
                <input
                    type="number"
                    id="budget"
                    name="budget"
                    min="0"
                    step="0.01"
                    value="<?= escapeHtml($values['budget']) ?>"
                    placeholder="Enter your budget"
                    required
                >
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="<?= escapeHtml($values['start_date']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="deadline">Project Deadline</label>
                    <input
                        type="date"
                        id="deadline"
                        name="deadline"
                        value="<?= escapeHtml($values['deadline']) ?>"
                    >
                </div>

            </div>

            <div class="form-group">

                <label>Required AI Skills</label>

                <div class="skills-container">

                    <?php if (count($allSkills) > 0): ?>

                        <?php foreach ($allSkills as $skill): ?>

                            <label class="skill-option">
                                <input
                                    type="checkbox"
                                    name="skills[]"
                                    value="<?= (int) $skill['SkillID'] ?>"
                                    <?= in_array(
                                        (string) $skill['SkillID'],
                                        array_map('strval', $selectedSkills),
                                        true
                                    ) ? 'checked' : '' ?>
                                >

                                <?= escapeHtml($skill['SkillName']) ?>
                            </label>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No AI skills are currently available.</p>

                    <?php endif; ?>

                </div>

            </div>

            <button type="submit" class="submit-button">
                Post Project
            </button>

        </form>

        <a href="index.php" class="back-link">
            &larr; Back to Project List
        </a>

    </div>

</main>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-about">
            <a href="../index.php" class="footer-logo">
                SkillBridge <span>AI.</span>
            </a>

            <p>
                Connecting AI talent with opportunities.
                Discover skilled professionals and bring innovative ideas to life.
            </p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="../index.php">Home</a>
            <a href="index.php">Explore Projects</a>
            <a href="../freelancer/">Find Freelancers</a>
            <a href="../auth/register.php">Join Now</a>
        </div>

        <div class="footer-links">
            <h3>For Members</h3>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Create Account</a>
            <a href="index.php">Browse Projects</a>
            <a href="../freelancer/">Browse Freelancers</a>
        </div>

        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p>
                Email:
                <a href="mailto:skillbridgeai@gmail.com">
                    skillbridgeai@gmail.com
                </a>
            </p>
            <p>Platform: AI Freelancing Marketplace</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 SkillBridge AI. All rights reserved.</p>
        <p>Connecting AI Talent with Opportunities.</p>
    </div>
</footer>

</body>
</html>
