<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

require_role('Admin');

$message = '';
$messageType = '';


// ADD SKILL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_skill'])) {
    $name = trim($_POST['SkillName'] ?? '');
    $category = trim($_POST['SkillCategory'] ?? '');
    $description = trim($_POST['SkillDescription'] ?? '');

    if ($name === '') {
        $message = 'Please enter a skill name.';
        $messageType = 'error';
    } else {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO AISkills (SkillName, SkillCategory, SkillDescription)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $category, $description]);

            $message = 'AI skill added successfully!';
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Unable to add this skill. It may already exist.';
            $messageType = 'error';
        }
    }
}

// DELETE SKILL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_skill'])) {
    $id = filter_input(INPUT_POST, 'SkillID', FILTER_VALIDATE_INT);

    if ($id) {
        try {
            $stmt = $conn->prepare("DELETE FROM AISkills WHERE SkillID = ?");
            $stmt->execute([$id]);

            $message = $stmt->rowCount()
                ? 'AI skill deleted successfully.'
                : 'The selected skill was not found.';
            $messageType = $stmt->rowCount() ? 'success' : 'error';
        } catch (PDOException $e) {
            $message = 'Unable to delete this skill because it may be used by other records.';
            $messageType = 'error';
        }
    } else {
        $message = 'Invalid skill selection.';
        $messageType = 'error';
    }
}

// GET ALL SKILLS
$stmt = $conn->query("SELECT * FROM AISkills ORDER BY SkillID DESC");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage AI Skills | SkillBridge AI</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #F8FAFC;
        }

        .admin-page {
            max-width: 1100px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            color: #172554;
            margin-bottom: 10px;
        }

        .page-heading p {
            color: #64748b;
        }

        .admin-card {
            background: #fff;
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.07);
        }

        .admin-card h2 {
            color: #172554;
            margin-bottom: 22px;
        }

        .skill-form label {
            display: block;
            color: #172554;
            font-weight: 600;
            margin: 15px 0 7px;
        }

        .skill-form input,
        .skill-form textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
            box-sizing: border-box;
        }

        .skill-form textarea {
            min-height: 100px;
            resize: vertical;
        }

        .primary-button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 22px;
            background: #4F67E8;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
        }

        .primary-button:hover {
            background: #354DC8;
        }

        .message {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .message.success {
            background: #dcfce7;
            color: #166534;
        }

        .message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .skills-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .skills-table th,
        .skills-table td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            color: #475569;
        }

        .skills-table th {
            background: #eef2ff;
            color: #172554;
            font-weight: 600;
        }

        .skills-table tr:hover {
            background: #f8fafc;
        }

        .delete-button {
            padding: 7px 12px;
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .delete-button:hover {
            background: #fecaca;
        }

        .empty-message {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 600px) {
            .admin-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <nav class="navbar">
        <a href="index.php" class="logo">SkillBridge <span>AI.</span></a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="dashboard.php">Admin Dashboard</a></li>
            <li><a href="manage_services.php">Manage Services</a></li>
            <li><a href="auth/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="admin-page">

    <div class="page-heading">
        <h1>Manage AI Skills</h1>
        <p>Add, view and manage the AI skills available on SkillBridge AI.</p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <section class="admin-card">
        <h2>Add New AI Skill</h2>

        <form method="POST" class="skill-form">
            <label for="SkillName">Skill Name</label>
            <input
                type="text"
                id="SkillName"
                name="SkillName"
                maxlength="100"
                placeholder="e.g. Machine Learning"
                required
            >

            <label for="SkillCategory">Skill Category</label>
            <input
                type="text"
                id="SkillCategory"
                name="SkillCategory"
                maxlength="100"
                placeholder="e.g. Data Science"
            >

            <label for="SkillDescription">Skill Description</label>
            <textarea
                id="SkillDescription"
                name="SkillDescription"
                placeholder="Enter a short description of this AI skill..."
            ></textarea>

            <button type="submit" name="add_skill" class="primary-button">
                Add AI Skill
            </button>
        </form>
    </section>

    <section class="admin-card">
        <h2>Available AI Skills</h2>

        <div class="table-wrapper">
            <table class="skills-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Skill Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($skills)): ?>
                        <tr>
                            <td colspan="5" class="empty-message">
                                No AI skills have been added yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($skills as $skill): ?>
                            <tr>
                                <td><?= e($skill['SkillID']) ?></td>
                                <td><?= e($skill['SkillName']) ?></td>
                                <td><?= e($skill['SkillCategory']) ?></td>
                                <td><?= e($skill['SkillDescription']) ?></td>
                                <td>
                                    <form method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this skill?');">
                                        <input type="hidden"
                                               name="SkillID"
                                               value="<?= e($skill['SkillID']) ?>">

                                        <button type="submit"
                                                name="delete_skill"
                                                class="delete-button">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-about">
            <a href="index.php" class="footer-logo">
                SkillBridge <span>AI.</span>
            </a>
            <p>
                Connecting AI talent with opportunities.
                Discover skilled professionals and bring innovative ideas to life.
            </p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="projects/index.php">Explore Projects</a>
            <a href="freelancer/">Find Freelancers</a>
        </div>

        <div class="footer-links">
            <h3>Administration</h3>
            <a href="dashboard.php">Admin Dashboard</a>
            <a href="manage_skills.php">Manage AI Skills</a>
            <a href="manage_services.php">Manage AI Services</a>
        </div>

        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p>Email: <a href="mailto:skillbridgeai@gmail.com">skillbridgeai@gmail.com</a></p>
            <p>Platform: AI Freelancing Marketplace</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 SkillBridge AI. All rights reserved.</p>
        <p>Connecting AI Talent with Opportunities.</p>
    </div>
</footer>

</body>
</html>
