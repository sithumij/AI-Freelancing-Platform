<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_role('Freelancer');

$userID = (int) $_SESSION['user_id'];

$sql = "
    SELECT
        P.ProposalID,
        P.ProposedAmount,
        P.EstimatedDuration,
        P.ProposalStatus,
        P.SubmittedAt,
        PR.ProjectTitle
    FROM Proposals P
    INNER JOIN Projects PR ON P.ProjectID = PR.ProjectID
    INNER JOIN Freelancers F ON P.FreelancerID = F.FreelancerID
    WHERE F.UserID = ?
    ORDER BY P.SubmittedAt DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute([$userID]);
$proposals = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Proposals | SkillBridge AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .proposal-page {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 20px;
        }
        .proposal-header { margin-bottom: 30px; }
        .proposal-header h1, .proposal-card h2 {
            color: #172554;
        }
        .proposal-header p, .proposal-card p {
            color: #64748b;
        }
        .proposal-card, .empty-message {
            background: #fff;
            padding: 25px 30px;
            margin-bottom: 20px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23,37,84,.07);
            border: 1px solid #eef0f5;
        }
        .proposal-card strong { color: #172554; }
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-accepted { background: #dcfce7; color: #166534; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .new-proposal-link {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 22px;
            background: #4F67E8;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .empty-message { color: #64748b; text-align: center; }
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

<main class="proposal-page">
    <div class="proposal-header">
        <h1>My Proposals</h1>
        <p>Track and manage all your submitted proposals.</p>
    </div>

    <?php if (empty($proposals)): ?>
        <div class="empty-message">
            <p>You have not submitted any proposals yet.</p>
        </div>
    <?php else: ?>
        <?php foreach ($proposals as $proposal): ?>
            <div class="proposal-card">
                <h2><?= e($proposal['ProjectTitle']) ?></h2>

                <p>
                    <strong>Proposed Amount:</strong>
                    $<?= number_format((float)$proposal['ProposedAmount'], 2) ?>
                </p>

                <p>
                    <strong>Estimated Duration:</strong>
                    <?= e($proposal['EstimatedDuration']) ?> days
                </p>

                <p>
                    <strong>Submitted:</strong>
                    <?= e($proposal['SubmittedAt']) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status status-<?= strtolower(e($proposal['ProposalStatus'])) ?>">
                        <?= e($proposal['ProposalStatus']) ?>
                    </span>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <a href="submit_proposal.php" class="new-proposal-link">
        Submit a New Proposal
    </a>
</main>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <a href="../index.php" class="footer-logo">SkillBridge <span>AI.</span></a>
            <p>Connecting AI talent with opportunities. Discover skilled professionals and bring innovative ideas to life.</p>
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
