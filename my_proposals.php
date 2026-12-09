

<?php
$proposals = [
    [
        "project" => "Website Development",
        "amount" => "500",
        "duration" => "2 weeks",
        "status" => "Pending"
    ],
    [
        "project" => "Logo Design",
        "amount" => "150",
        "duration" => "5 days",
        "status" => "Accepted"
    ],
    [
        "project" => "Mobile App Design",
        "amount" => "800",
        "duration" => "3 weeks",
        "status" => "Rejected"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Proposals | SkillBridge AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="proposal-page">

    <div class="proposal-header">
        <h1>My Proposals</h1>
        <p>Track and manage all your submitted proposals.</p>
    </div>

    <?php foreach ($proposals as $proposal): ?>

        <div class="proposal-card">

            <h2><?php echo htmlspecialchars($proposal['project']); ?></h2>

            <p><strong>Proposed Amount:</strong>
                $<?php echo htmlspecialchars($proposal['amount']); ?>
            </p>

            <p><strong>Estimated Duration:</strong>
                <?php echo htmlspecialchars($proposal['duration']); ?>
            </p>

            <p>
                <strong>Status:</strong>
                <span class="status-<?php echo strtolower($proposal['status']); ?>">
                    <?php echo htmlspecialchars($proposal['status']); ?>
                </span>
            </p>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>