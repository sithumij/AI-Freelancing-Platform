<?php
require_once '../config/db.php';

// Get the project ID from the URL
$projectId = isset($_GET['id']) ? $_GET['id'] : null;

if (!$projectId) {
    die("No project selected.");
}

// Handle form submission to update status
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newStatus = $_POST['status'];
    
    $updateSql = "UPDATE Projects SET ProjectStatus = :status WHERE ProjectID = :id";
    $updateStmt = $conn->prepare($updateSql);
    
    try {
        $updateStmt->execute([':status' => $newStatus, ':id' => $projectId]);
        $message = "<p style='color: green;'>Project status updated successfully!</p>";
    } catch (Exception $e) {
        $message = "<p style='color: red;'>Error updating: " . $e->getMessage() . "</p>";
    }
}

// Fetch the project details
$sql = "SELECT * FROM Projects WHERE ProjectID = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $projectId]);
$project = $stmt->fetch();

if (!$project) {
    die("Project not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .card { border: 1px solid #ccc; padding: 20px; max-width: 600px; border-radius: 5px; }
        .form-group { margin-top: 20px; }
    </style>
</head>
<body>

    <h2>Project Details</h2>
    <a href="index.php">← Back to Projects</a>
    <br><br>
    
    <?= $message ?>

    <div class="card">
        <h3><?= htmlspecialchars($project['ProjectTitle']) ?></h3>
        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($project['ProjectDescription'])) ?></p>
        <p><strong>Budget:</strong> $<?= number_format($project['Budget'], 2) ?></p>
        <p><strong>Deadline:</strong> <?= htmlspecialchars($project['Deadline']) ?></p>
        
        <hr>
        
        <!-- Update Status Form -->
        <form method="POST">
            <div class="form-group">
                <label><strong>Update Project Status:</strong></label><br><br>
                <select name="status" style="padding: 8px; font-size: 16px;">
                    <option value="Open" <?= $project['ProjectStatus'] == 'Open' ? 'selected' : '' ?>>Open</option>
                    <option value="In Progress" <?= $project['ProjectStatus'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="Completed" <?= $project['ProjectStatus'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="Cancelled" <?= $project['ProjectStatus'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
                <button type="submit" style="padding: 8px 15px; margin-left: 10px; background: #007BFF; color: white; border: none; cursor: pointer;">Update Status</button>
            </div>
        </form>
    </div>

</body>
</html>