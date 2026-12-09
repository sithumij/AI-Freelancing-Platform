<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';

$projectId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$projectId) {
    exit("Invalid project selected.");
}

$message = '';
$messageType = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once __DIR__ . '/../includes/auth.php';
    require_role('Client');

    $newStatus = $_POST['status'] ?? '';
    $allowedStatuses = ['Open', 'In Progress', 'Completed', 'Cancelled'];

    if (!in_array($newStatus, $allowedStatuses, true)) {
        $message = "Please select a valid project status.";
        $messageType = 'error';
    } else {
        try {
            
            $clientQuery = $conn->prepare(
                "SELECT ClientID FROM Clients WHERE UserID = ?"
            );
            $clientQuery->execute([
                $_SESSION['user_id'] ?? $_SESSION['UserID'] ?? null
            ]);

            $client = $clientQuery->fetch(PDO::FETCH_ASSOC);

            if (!$client) {
                throw new Exception("Client account not found.");
            }

            $updateSql = "
                UPDATE Projects
                SET ProjectStatus = ?
                WHERE ProjectID = ? AND ClientID = ?
            ";

            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->execute([
                $newStatus,
                $projectId,
                $client['ClientID']
            ]);

            if ($updateStmt->rowCount() > 0) {
                $message = "Project status updated successfully!";
                $messageType = 'success';
            } else {
                $message = "No changes were made, or this project does not belong to your account.";
                $messageType = 'error';
            }

        } catch (Exception $e) {
            $message = "Unable to update the project status. Please try again.";
            $messageType = 'error';
        }
    }
}

$sql = "SELECT * FROM Projects WHERE ProjectID = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$projectId]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    exit("Project not found.");
}

$isOwner = false;

$userId = $_SESSION['user_id'] ?? $_SESSION['UserID'] ?? null;

if ($userId) {
    $ownerQuery = $conn->prepare("
        SELECT C.ClientID
        FROM Clients C
        INNER JOIN Projects P ON P.ClientID = C.ClientID
        WHERE P.ProjectID = ? AND C.UserID = ?
    ");
    $ownerQuery->execute([$projectId, $userId]);
    $isOwner = (bool) $ownerQuery->fetchColumn();
}

function escapeHtml($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details | SkillBridge AI</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F8FAFC;
        }

        .details-section {
            max-width: 950px;
            margin: 55px auto 75px;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #4F67E8;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            color: #354DC8;
        }

        .details-card {
            background: #FFFFFF;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.07);
            border: 1px solid #E5E7EB;
        }

        .details-heading {
            color: #172554;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .project-status {
            display: inline-block;
            padding: 7px 15px;
            background: #EEF2FF;
            color: #4F67E8;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .detail-item {
            margin: 22px 0;
        }

        .detail-item strong {
            display: block;
            color: #172554;
            margin-bottom: 8px;
        }

        .detail-item p {
            color: #64748B;
            line-height: 1.7;
            margin: 0;
            white-space: pre-wrap;
        }

        .detail-divider {
            border: none;
            border-top: 1px solid #E5E7EB;
            margin: 30px 0;
        }

        .update-heading {
            color: #172554;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .status-form select {
            padding: 12px 15px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 15px;
            min-width: 200px;
            background: #FFFFFF;
        }

        .update-btn {
            background: #4F67E8;
            color: #FFFFFF;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .update-btn:hover {
            background: #354DC8;
        }

        .message {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 22px;
        }

        .message.success {
            background: #DCFCE7;
            color: #166534;
        }

        .message.error {
            background: #FEE2E2;
            color: #991B1B;
        }

        .owner-note {
            color: #64748B;
            background: #F1F5F9;
            padding: 14px;
            border-radius: 7px;
        }

        @media (max-width: 600px) {
            .details-card {
                padding: 22px;
            }

            .details-heading {
                font-size: 23px;
            }

            .status-form {
                align-items: stretch;
                flex-direction: column;
            }

            .status-form select,
            .update-btn {
                width: 100%;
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

<main class="details-section">

    <a href="index.php" class="back-link">
        &larr; Back to Projects
    </a>

    <div class="details-card">

        <?php if ($message): ?>
            <div class="message <?= escapeHtml($messageType) ?>">
                <?= escapeHtml($message) ?>
            </div>
        <?php endif; ?>

        <h1 class="details-heading">
            <?= escapeHtml($project['ProjectTitle']) ?>
        </h1>

        <span class="project-status">
            <?= escapeHtml($project['ProjectStatus']) ?>
        </span>

        <div class="detail-item">
            <strong>Project Description</strong>
            <p><?= escapeHtml($project['ProjectDescription']) ?></p>
        </div>

        <div class="detail-item">
            <strong>Budget</strong>
            <p>$<?= number_format((float)$project['Budget'], 2) ?></p>
        </div>

        <div class="detail-item">
            <strong>Deadline</strong>
            <p><?= escapeHtml($project['Deadline']) ?></p>
        </div>

        <?php if ($isOwner): ?>

            <hr class="detail-divider">

            <h2 class="update-heading">Update Project Status</h2>

            <form method="POST" class="status-form">

                <select name="status" required>
                    <option value="Open"
                        <?= $project['ProjectStatus'] === 'Open' ? 'selected' : '' ?>>
                        Open
                    </option>

                    <option value="In Progress"
                        <?= $project['ProjectStatus'] === 'In Progress' ? 'selected' : '' ?>>
                        In Progress
                    </option>

                    <option value="Completed"
                        <?= $project['ProjectStatus'] === 'Completed' ? 'selected' : '' ?>>
                        Completed
                    </option>

                    <option value="Cancelled"
                        <?= $project['ProjectStatus'] === 'Cancelled' ? 'selected' : '' ?>>
                        Cancelled
                    </option>
                </select>

                <button type="submit" class="update-btn">
                    Update Status
                </button>

            </form>

        <?php else: ?>

            <hr class="detail-divider">

            <p class="owner-note">
                Only the client who posted this project can update its status.
            </p>

        <?php endif; ?>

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
