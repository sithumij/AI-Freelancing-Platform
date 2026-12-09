<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_role('Freelancer');

$userID = $_SESSION['user_id'] ?? $_SESSION['UserID'] ?? null;

$freelancerQuery = $conn->prepare(
    'SELECT FreelancerID FROM Freelancers WHERE UserID = ?'
);
$freelancerQuery->execute([$userID]);
$freelancer = $freelancerQuery->fetch(PDO::FETCH_ASSOC);

if (!$freelancer) {
    http_response_code(403);
    exit('Freelancer profile not found.');
}

$freelancerID = (int) $freelancer['FreelancerID'];
$message = '';
$messageType = '';
$projectID = '';
$amount = '';
$duration = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectID = trim($_POST['project_id'] ?? '');
    $amount = trim($_POST['amount'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (
        !ctype_digit($projectID) ||
        (int) $projectID < 1 ||
        !is_numeric($amount) ||
        (float) $amount <= 0 ||
        $duration === '' ||
        $description === ''
    ) {
        $message = 'Please enter valid information in all fields.';
        $messageType = 'error';
    } else {
        try {
            $projectQuery = $conn->prepare(
                "SELECT ProjectID FROM Projects
                 WHERE ProjectID = ? AND ProjectStatus = 'Open'"
            );
            $projectQuery->execute([(int) $projectID]);

            if (!$projectQuery->fetch(PDO::FETCH_ASSOC)) {
                $message = 'The selected project does not exist or is not open.';
                $messageType = 'error';
            } else {
                $duplicateQuery = $conn->prepare(
                    'SELECT ProposalID FROM Proposals
                     WHERE ProjectID = ? AND FreelancerID = ?'
                );
                $duplicateQuery->execute([
                    (int) $projectID,
                    $freelancerID
                ]);

                if ($duplicateQuery->fetch(PDO::FETCH_ASSOC)) {
                    $message = 'You have already submitted a proposal for this project.';
                    $messageType = 'error';
                } else {
                    $insertQuery = $conn->prepare(
                        "INSERT INTO Proposals
                        (ProjectID, FreelancerID, ProposedAmount,
                         ProposalDescription, EstimatedDuration,
                         ProposalStatus, SubmittedAt)
                        OUTPUT INSERTED.ProposalID
                        VALUES (?, ?, ?, ?, ?, 'Pending', GETDATE())"
                    );

                    $insertQuery->execute([
                        (int) $projectID,
                        $freelancerID,
                        (float) $amount,
                        $description,
                        $duration
                    ]);

                    $proposalID = $insertQuery->fetchColumn();

                    $message = 'Your proposal was submitted successfully. Reference: ' . $proposalID;
                    $messageType = 'success';

                    $projectID = '';
                    $amount = '';
                    $duration = '';
                    $description = '';
                }
            }
        } catch (PDOException $e) {
            $message = 'Unable to submit your proposal. Please try again.';
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit a Proposal | SkillBridge AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .proposal-page {
            max-width: 850px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .proposal-form-card {
            background: #fff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.08);
        }

        .proposal-header {
            margin-bottom: 25px;
        }

        .proposal-header h1 {
            color: #172554;
            margin-bottom: 10px;
        }

        .proposal-header p {
            color: #64748b;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #172554;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dbe1ea;
            border-radius: 8px;
            font: inherit;
            box-sizing: border-box;
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #4F67E8;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #354DC8;
        }

        .message {
            padding: 14px;
            margin-bottom: 22px;
            border-radius: 8px;
        }

        .message.success {
            background: #ecfdf5;
            color: #047857;
        }

        .message.error {
            background: #fef2f2;
            color: #b91c1c;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #4F67E8;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<header class="header">
    <nav class="navbar">
        <a href="index.php" class="logo">SkillBridge <span>AI.</span></a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="projects/index.php">Projects</a></li>
            <li><a href="freelancer/">Freelancers</a></li>
            <li><a href="auth/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<!-- Main Content -->
<main class="proposal-page">

    <div class="proposal-header">
        <h1>Submit Your Proposal</h1>
        <p>Show clients why you're the right freelancer for their project.</p>
    </div>

    <div class="proposal-form-card">

        <?php if ($message !== ''): ?>
            <div class="message <?= $messageType ?>">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="project_id">Project ID</label>
                <input
                    type="number"
                    id="project_id"
                    name="project_id"
                    min="1"
                    placeholder="Enter project ID"
                    value="<?= htmlspecialchars($projectID, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="amount">Proposed Amount ($)</label>
                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="0.01"
                    step="0.01"
                    placeholder="Enter your price"
                    value="<?= htmlspecialchars($amount, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="duration">Estimated Duration</label>
                <input
                    type="text"
                    id="duration"
                    name="duration"
                    maxlength="100"
                    placeholder="Example: 2 weeks"
                    value="<?= htmlspecialchars($duration, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Proposal Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Explain your experience and how you will complete this project..."
                    required
                ><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <button type="submit" class="submit-button">
                Submit Proposal
            </button>

        </form>

        <a href="projects/index.php" class="back-link">
            ← Browse Projects
        </a>

    </div>
</main>

<!-- Footer -->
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
            <a href="auth/register.php">Join Now</a>
        </div>

        <div class="footer-links">
            <h3>For Members</h3>
            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Create Account</a>
            <a href="projects/index.php">Browse Projects</a>
            <a href="freelancer/">Browse Freelancers</a>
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
