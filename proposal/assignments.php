<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userID = (int) ($_SESSION['user_id'] ?? $_SESSION['UserID'] ?? 0);
$userRole = strtolower($_SESSION['user_role'] ?? $_SESSION['UserRole'] ?? '');

$assignments = [];
$errorMessage = '';

try {
    if ($userRole === 'client') {
        $sql = "
            SELECT
                P.ProjectTitle AS ProjectName,
                U.FullName AS OtherPerson,
                A.AssignedDate,
                A.AssignmentStatus
            FROM Assignments A
            INNER JOIN Projects P ON A.ProjectID = P.ProjectID
            INNER JOIN Freelancers F ON A.FreelancerID = F.FreelancerID
            INNER JOIN Users U ON F.UserID = U.UserID
            INNER JOIN Clients C ON P.ClientID = C.ClientID
            WHERE C.UserID = ?
            ORDER BY A.AssignedDate DESC
        ";
    } elseif ($userRole === 'freelancer') {
        $sql = "
            SELECT
                P.ProjectTitle AS ProjectName,
                U.FullName AS OtherPerson,
                A.AssignedDate,
                A.AssignmentStatus
            FROM Assignments A
            INNER JOIN Projects P ON A.ProjectID = P.ProjectID
            INNER JOIN Clients C ON P.ClientID = C.ClientID
            INNER JOIN Users U ON C.UserID = U.UserID
            INNER JOIN Freelancers F ON A.FreelancerID = F.FreelancerID
            WHERE F.UserID = ?
            ORDER BY A.AssignedDate DESC
        ";
    } else {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute([$userID]);
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('Assignments page error: ' . $e->getMessage());
    $errorMessage = 'Unable to load assignments. Please try again.';
}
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
            border: 1px solid #eef0f5;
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

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-message,
        .error-message {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
        }

        .empty-message {
            color: #64748b;
        }

        .error-message {
            color: #991b1b;
            background: #fee2e2;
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

    <?php if ($errorMessage !== ''): ?>

        <div class="error-message">
            <?= e($errorMessage) ?>
        </div>

    <?php elseif (empty($assignments)): ?>

        <div class="empty-message">
            <p>You currently have no project assignments.</p>
        </div>

    <?php else: ?>

        <?php foreach ($assignments as $assignment): ?>

            <div class="assignment-card">

                <h2>
                    <?= e($assignment['ProjectName']) ?>
                </h2>

                <p>
                    <strong>
                        <?= $userRole === 'client' ? 'Freelancer:' : 'Client:' ?>
                    </strong>
                    <?= e($assignment['OtherPerson']) ?>
                </p>

                <p>
                    <strong>Assigned Date:</strong>
                    <?= e(date('d M Y', strtotime($assignment['AssignedDate']))) ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="assignment-status status-<?= strtolower(e($assignment['AssignmentStatus'])) ?>">
                        <?= e($assignment['AssignmentStatus']) ?>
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
