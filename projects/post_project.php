<?php
// 1. Connect to the database
require_once '../config/db.php'; 

$message = "";

// 2. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $clientID = 1; // HARDCODED FOR NOW (Member 2 will change this to $_SESSION['ClientID'])
    $title = $_POST['title'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $startDate = $_POST['start_date'];
    $deadline = $_POST['deadline'];
    $skills = isset($_POST['skills']) ? $_POST['skills'] : []; // Array of selected skill IDs

    try {
        // Start a transaction (so if one part fails, nothing saves)
        $conn->beginTransaction();

        // Insert into Projects table
        $sql = "INSERT INTO Projects (ClientID, ProjectTitle, ProjectDescription, Budget, StartDate, Deadline, ProjectStatus) 
                VALUES (:clientID, :title, :description, :budget, :startDate, :deadline, 'Open')";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':clientID' => $clientID,
            ':title' => $title,
            ':description' => $description,
            ':budget' => $budget,
            ':startDate' => $startDate,
            ':deadline' => $deadline
        ]);

        // Get the ID of the project we just created
        $projectID = $conn->lastInsertId();

        // Insert the selected skills into ProjectRequirements table
        if (!empty($skills)) {
            $sqlSkill = "INSERT INTO ProjectRequirements (ProjectID, SkillID) VALUES (:projectID, :skillID)";
            $stmtSkill = $conn->prepare($sqlSkill);
            
            foreach ($skills as $skillID) {
                $stmtSkill->execute([
                    ':projectID' => $projectID,
                    ':skillID' => $skillID
                ]);
            }
        }

        // Save everything to the database
        $conn->commit();
        $message = "<p style='color: green;'>Project posted successfully!</p>";

    } catch (Exception $e) {
        // If something goes wrong, undo everything
        $conn->rollBack();
        $message = "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}

// 3. Fetch AI Skills from the database to show in the checkboxes
$skillQuery = "SELECT SkillID, SkillName FROM AISkills";
$skillStmt = $conn->query($skillQuery);
$allSkills = $skillStmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post a New Project</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="number"], input[type="date"], textarea { width: 100%; padding: 8px; max-width: 500px; }
        textarea { height: 100px; }
        .skills-list { display: grid; grid-template-columns: 1fr 1fr; max-width: 500px; }
        button { padding: 10px 20px; background-color: #007BFF; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <h2>Post a New AI Project</h2>
    
    <!-- Show success or error message -->
    <?= $message ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Project Title:</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Project Description:</label>
            <textarea name="description" required></textarea>
        </div>

        <div class="form-group">
            <label>Budget ($):</label>
            <input type="number" name="budget" step="0.01" required>
        </div>

        <div class="form-group">
            <label>Start Date:</label>
            <input type="date" name="start_date">
        </div>

        <div class="form-group">
            <label>Deadline:</label>
            <input type="date" name="deadline">
        </div>

        <div class="form-group">
            <label>Required AI Skills:</label>
            <div class="skills-list">
                <?php foreach ($allSkills as $skill): ?>
                    <label style="font-weight: normal;">
                        <input type="checkbox" name="skills[]" value="<?= $skill['SkillID'] ?>"> 
                        <?= htmlspecialchars($skill['SkillName']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit">Post Project</button>
    </form>

    <br>
    <a href="index.php">Back to Project List</a>

</body>
</html>