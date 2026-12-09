<?php
$assignments = [
    [
        "project" => "Website Development",
        "freelancer" => "John Smith",
        "date" => "2026-12-01",
        "status" => "Active"
    ],
    [
        "project" => "Logo Design",
        "freelancer" => "Sarah Lee",
        "date" => "2026-12-03",
        "status" => "Completed"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Assignments | SkillBridge AI</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .assignment-page {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .assignment-header {
            margin-bottom: 30px;
        }

        .assignment-header h1 {
            color: #172554;
            margin-bottom: 10px;
        }

        .assignment-header p {
            color: #64748b;
        }

        .assignment-card {
            background: #fff;
            padding: 30px;
            margin-bottom: 22px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.08);
        }

        .assignment-card h2 {
            color: #172554;
            margin-bottom: 20px;
        }

        .assignment-card p {
            color: #64748b;
            margin-bottom: 15px;
        }

        .assignment-card strong {
            color: #172554;
        }

        .assignment-status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-active {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .empty-message {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 600px) {
            .assignment-card {
                padding: 22px;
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
            <li><a href="../projects/index.php">Projects</a></li>
            <li><a href="../freelancer/">Freelancers</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="assignment-page">

    <div class="assignment-header">
        <h1>Project Assignments</h1>
        <p>View and track your assigned projects.</p>
    </div>

    <?php if (empty($assignments)): ?>

        <div class="empty-message">
            <p>You currently have no project assignments.</p>
        </div>

    <?php else: ?>

        <?php foreach ($assignments as $assignment): ?>

            <div class="assignment-card">

                <h2>
                    <?= htmlspecialchars($assignment["project"], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <p>
                    <strong>Freelancer:</strong>
                    <?= htmlspecialchars($assignment["freelancer"], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Assigned Date:</strong>
                    <?= htmlspecialchars($assignment["date"], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="assignment-status status-<?= strtolower($assignment["status"]) ?>">
                        <?= htmlspecialchars($assignment["status"], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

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
            <a href="../projects/index.php">Explore Projects</a>
            <a href="../freelancer/">Find Freelancers</a>
            <a href="../auth/register.php">Join Now</a>
        </div>

        <div class="footer-links">
            <h3>For Members</h3>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Create Account</a>
            <a href="../projects/index.php">Browse Projects</a>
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
        <p>© 2026 SkillBridge AI. All rights reserved.</p>
        <p>Connecting AI Talent with Opportunities.</p>
    </div>

</footer>

</body>
</html>
