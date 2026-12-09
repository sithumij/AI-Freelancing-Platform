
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
    <title>Assignments | SkillBridge AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="proposal-page">

    <div class="proposal-header">
        <h1>Project Assignments</h1>
        <p>View and track your assigned projects.</p>
    </div>

    <?php foreach ($assignments as $assignment): ?>

        <div class="proposal-card">

            <h2><?php echo htmlspecialchars($assignment["project"]); ?></h2>

            <p><strong>Freelancer:</strong>
                <?php echo htmlspecialchars($assignment["freelancer"]); ?>
            </p>

            <p><strong>Assigned Date:</strong>
                <?php echo htmlspecialchars($assignment["date"]); ?>
            </p>

            <p><strong>Status:</strong>
                <span class="status-<?php echo strtolower($assignment["status"]); ?>">
                    <?php echo htmlspecialchars($assignment["status"]); ?>
                </span>
            </p>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>
