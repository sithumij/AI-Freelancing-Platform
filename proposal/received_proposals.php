<?php
$proposals = [
    [
        "freelancer" => "John Smith",
        "project" => "Website Development",
        "amount" => "500",
        "duration" => "2 weeks",
        "status" => "Pending"
    ],
    [
        "freelancer" => "Sarah Lee",
        "project" => "Logo Design",
        "amount" => "150",
        "duration" => "5 days",
        "status" => "Pending"
    ]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $index = filter_input(INPUT_POST, "proposal_index", FILTER_VALIDATE_INT);
    $decision = $_POST["decision"] ?? "";

    if (
        $index !== false &&
        $index !== null &&
        isset($proposals[$index]) &&
        $proposals[$index]["status"] === "Pending" &&
        in_array($decision, ["Accepted", "Rejected"], true)
    ) {
        $proposals[$index]["status"] = $decision;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Received Proposals | SkillBridge AI</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .proposal-page {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .proposal-header {
            margin-bottom: 30px;
        }

        .proposal-header h1 {
            color: #172554;
            margin-bottom: 10px;
        }

        .proposal-header p {
            color: #64748b;
        }

        .proposal-card {
            background: #fff;
            padding: 30px;
            margin-bottom: 22px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.08);
        }

        .proposal-card h2 {
            color: #172554;
            margin-bottom: 20px;
        }

        .proposal-card p {
            color: #64748b;
            margin-bottom: 15px;
        }

        .proposal-card strong {
            color: #172554;
        }

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-accepted {
            background: #dcfce7;
            color: #166534;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .proposal-actions {
            display: flex;
            gap: 12px;
            margin-top: 22px;
        }

        .proposal-actions button {
            padding: 11px 25px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .accept-button {
            background: #16a34a;
        }

        .accept-button:hover {
            background: #15803d;
        }

        .reject-button {
            background: #dc2626;
        }

        .reject-button:hover {
            background: #b91c1c;
        }

        .empty-message {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 600px) {
            .proposal-actions {
                flex-direction: column;
            }

            .proposal-actions button {
                width: 100%;
            }

            .proposal-card {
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

<main class="proposal-page">

    <div class="proposal-header">
        <h1>Received Proposals</h1>
        <p>Review proposals submitted by freelancers and choose the right person for your project.</p>
    </div>

    <?php if (empty($proposals)): ?>

        <div class="empty-message">
            <p>No proposals have been received yet.</p>
        </div>

    <?php else: ?>

        <?php foreach ($proposals as $index => $proposal): ?>

            <div class="proposal-card">

                <h2>
                    <?= htmlspecialchars($proposal["project"], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <p>
                    <strong>Freelancer:</strong>
                    <?= htmlspecialchars($proposal["freelancer"], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Proposed Amount:</strong>
                    $<?= htmlspecialchars($proposal["amount"], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Estimated Duration:</strong>
                    <?= htmlspecialchars($proposal["duration"], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status status-<?= strtolower($proposal["status"]) ?>">
                        <?= htmlspecialchars($proposal["status"], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </p>

                <?php if ($proposal["status"] === "Pending"): ?>

                    <form method="POST" class="proposal-actions">

                        <input
                            type="hidden"
                            name="proposal_index"
                            value="<?= $index ?>"
                        >

                        <button
                            type="submit"
                            name="decision"
                            value="Accepted"
                            class="accept-button">
                            Accept Proposal
                        </button>

                        <button
                            type="submit"
                            name="decision"
                            value="Rejected"
                            class="reject-button">
                            Reject Proposal
                        </button>

                    </form>

                <?php endif; ?>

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
