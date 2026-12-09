<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_role('Client');

$userID = (int) $_SESSION['user_id'];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proposalID = filter_input(INPUT_POST, 'proposal_id', FILTER_VALIDATE_INT);
    $decision = $_POST['decision'] ?? '';

    if (!csrf_is_valid()) {
        $message = 'Your form expired. Please refresh and try again.';
        $messageType = 'error';
    } elseif (!$proposalID || !in_array($decision, ['Accepted', 'Rejected'], true)) {
        $message = 'Invalid proposal action.';
        $messageType = 'error';
    } else {
        try {
            $conn->beginTransaction();

            // Check that this proposal belongs to the logged-in client.
            $check = $conn->prepare("
                SELECT
                    P.ProposalID,
                    P.ProjectID,
                    P.FreelancerID,
                    P.ProposalStatus,
                    PR.ProjectStatus
                FROM Proposals P
                INNER JOIN Projects PR WITH (UPDLOCK, HOLDLOCK)
                    ON P.ProjectID = PR.ProjectID
                INNER JOIN Clients C
                    ON PR.ClientID = C.ClientID
                WHERE P.ProposalID = ?
                  AND C.UserID = ?
            ");

            $check->execute([$proposalID, $userID]);
            $proposal = $check->fetch(PDO::FETCH_ASSOC);

            if (!$proposal || $proposal['ProposalStatus'] !== 'Pending') {
                throw new Exception('This proposal is no longer available.');
            }

            if ($decision === 'Accepted') {
                if ($proposal['ProjectStatus'] !== 'Open') {
                    throw new Exception('This project is no longer open.');
                }

                // Prevent a second assignment for the same project.
                $existing = $conn->prepare(
                    'SELECT AssignmentID FROM Assignments WHERE ProjectID = ?'
                );

                $existing->execute([$proposal['ProjectID']]);

                if ($existing->fetch()) {
                    throw new Exception('This project already has an assignment.');
                }
            }

            // Update the selected proposal.
            $update = $conn->prepare("
                UPDATE Proposals
                SET ProposalStatus = ?
                WHERE ProposalID = ?
                  AND ProposalStatus = 'Pending'
            ");

            $update->execute([$decision, $proposalID]);

            if ($update->rowCount() !== 1) {
                throw new Exception('The proposal could not be updated.');
            }

            if ($decision === 'Accepted') {

                // Create an assignment for the accepted freelancer.
                $insert = $conn->prepare("
                    INSERT INTO Assignments
                        (ProjectID, FreelancerID, ProposalID, AssignmentStatus)
                    VALUES (?, ?, ?, 'Active')
                ");

                $insert->execute([
                    $proposal['ProjectID'],
                    $proposal['FreelancerID'],
                    $proposalID
                ]);

                // Automatically reject all other pending proposals
                // submitted for the same project.
                $rejectOthers = $conn->prepare("
                    UPDATE Proposals
                    SET ProposalStatus = 'Rejected'
                    WHERE ProjectID = ?
                      AND ProposalID <> ?
                      AND ProposalStatus = 'Pending'
                ");

                $rejectOthers->execute([
                    $proposal['ProjectID'],
                    $proposalID
                ]);
            }

            $conn->commit();

            $message = $decision === 'Accepted'
                ? 'Proposal accepted, assignment created, and other pending proposals rejected successfully.'
                : 'Proposal rejected successfully.';

            $messageType = 'success';

        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $message = $e instanceof PDOException
                ? 'Unable to update the proposal. Please try again.'
                : $e->getMessage();

            $messageType = 'error';
        }
    }
}

// Retrieve proposals belonging to the logged-in client.
$proposalQuery = $conn->prepare("
    SELECT
        P.ProposalID,
        P.ProposedAmount,
        P.EstimatedDuration,
        P.ProposalDescription,
        P.ProposalStatus,
        P.SubmittedAt,
        PR.ProjectTitle,
        U.FullName AS FreelancerName
    FROM Proposals P
    INNER JOIN Projects PR
        ON P.ProjectID = PR.ProjectID
    INNER JOIN Clients C
        ON PR.ClientID = C.ClientID
    INNER JOIN Freelancers F
        ON P.FreelancerID = F.FreelancerID
    INNER JOIN Users U
        ON F.UserID = U.UserID
    WHERE C.UserID = ?
    ORDER BY P.SubmittedAt DESC
");

$proposalQuery->execute([$userID]);
$proposals = $proposalQuery->fetchAll(PDO::FETCH_ASSOC);

$csrfToken = csrf_token();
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

        .proposal-header h1,
        .proposal-card h2 {
            color: #172554;
        }

        .proposal-header p,
        .proposal-card p {
            color: #64748b;
        }

        .proposal-card,
        .empty-message {
            background: #fff;
            padding: 28px;
            margin-bottom: 22px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, .08);
            border: 1px solid #eef0f5;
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
            padding: 11px 22px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .accept-button {
            background: #16a34a;
        }

        .reject-button {
            background: #dc2626;
        }

        .message {
            padding: 14px 18px;
            margin-bottom: 22px;
            border-radius: 8px;
        }

        .message.success {
            background: #dcfce7;
            color: #166534;
        }

        .message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-message {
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
        }
    </style>
</head>

<body>

<header class="header">
    <nav class="navbar">
        <a href="../index.php" class="logo">
            SkillBridge <span>AI.</span>
        </a>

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
        <p>Review proposals submitted by freelancers for your projects.</p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message <?= e($messageType) ?>" role="status">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($proposals)): ?>

        <div class="empty-message">
            <p>No proposals have been received for your projects yet.</p>
        </div>

    <?php else: ?>

        <?php foreach ($proposals as $proposal): ?>

            <div class="proposal-card">

                <h2><?= e($proposal['ProjectTitle']) ?></h2>

                <p>
                    <strong>Freelancer:</strong>
                    <?= e($proposal['FreelancerName']) ?>
                </p>

                <p>
                    <strong>Proposed Amount:</strong>
                    $<?= number_format((float) $proposal['ProposedAmount'], 2) ?>
                </p>

                <p>
                    <strong>Estimated Duration:</strong>
                    <?= e($proposal['EstimatedDuration']) ?> days
                </p>

                <p>
                    <strong>Description:</strong>
                    <?= nl2br(e($proposal['ProposalDescription'])) ?>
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

                <?php if ($proposal['ProposalStatus'] === 'Pending'): ?>

                    <form method="POST" class="proposal-actions">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e($csrfToken) ?>"
                        >

                        <input
                            type="hidden"
                            name="proposal_id"
                            value="<?= (int) $proposal['ProposalID'] ?>"
                        >

                        <button
                            type="submit"
                            name="decision"
                            value="Accepted"
                            class="accept-button"
                            onclick="return confirm('Accept this proposal and reject the other pending proposals for this project?');"
                        >
                            Accept Proposal
                        </button>

                        <button
                            type="submit"
                            name="decision"
                            value="Rejected"
                            class="reject-button"
                            onclick="return confirm('Are you sure you want to reject this proposal?');"
                        >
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
