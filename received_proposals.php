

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

    if ($index !== false && $index !== null
        && isset($proposals[$index])
        && $proposals[$index]["status"] === "Pending"
        && in_array($decision, ["Accepted", "Rejected"], true)) {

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
</head>
<body>

<div class="proposal-page">

    <div class="proposal-header">
        <h1>Received Proposals</h1>
        <p>Review proposals submitted by freelancers.</p>
    </div>

    <?php foreach ($proposals as $index => $proposal): ?>

        <div class="proposal-card">

            <h2><?php echo htmlspecialchars($proposal["project"]); ?></h2>

            <p><strong>Freelancer:</strong>
                <?php echo htmlspecialchars($proposal["freelancer"]); ?>
            </p>

            <p><strong>Proposed Amount:</strong>
                $<?php echo htmlspecialchars($proposal["amount"]); ?>
            </p>

            <p><strong>Duration:</strong>
                <?php echo htmlspecialchars($proposal["duration"]); ?>
            </p>

            <p><strong>Status:</strong>
                <span class="status-<?php echo strtolower($proposal["status"]); ?>">
                    <?php echo htmlspecialchars($proposal["status"]); ?>
                </span>
            </p>

            <?php if ($proposal["status"] === "Pending"): ?>
                <form method="POST">
                    <input type="hidden" name="proposal_index"
                           value="<?php echo $index; ?>">

                    <button type="submit" name="decision"
                            value="Accepted">Accept</button>

                    <button type="submit" name="decision"
                            value="Rejected">Reject</button>
                </form>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>
