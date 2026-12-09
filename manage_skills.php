
<?php
require_once(__DIR__ . '/../config/db.php');

$message = "";

// ADD SKILL
if (isset($_POST['add_skill'])) {
    $name = trim($_POST['SkillName']);
    $category = trim($_POST['SkillCategory']);
    $description = trim($_POST['SkillDescription']);

    try {
        $sql = "INSERT INTO AISkills (SkillName, SkillCategory, SkillDescription)
                VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $category, $description]);
        $message = "Skill added successfully!";
    } catch (PDOException $e) {
        $message = "Error adding skill: " . $e->getMessage();
    }
}

// DELETE SKILL
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    try {
        $stmt = $conn->prepare("DELETE FROM AISkills WHERE SkillID = ?");
        $stmt->execute([$id]);
        $message = "Skill deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error deleting skill: " . $e->getMessage();
    }
}

// GET ALL SKILLS
$stmt = $conn->query("SELECT * FROM AISkills ORDER BY SkillID DESC");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage AI Skills</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }
        button {
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #e9efff;
        }
        .message {
            color: green;
        }
        .delete {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Manage AI Skills</h1>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <h2>Add New AI Skill</h2>

    <form method="POST">
        <label>Skill Name</label>
        <input type="text" name="SkillName" required>

        <label>Skill Category</label>
        <input type="text" name="SkillCategory">

        <label>Skill Description</label>
        <textarea name="SkillDescription"></textarea>

        <button type="submit" name="add_skill">Add Skill</button>
    </form>

    <h2>Available AI Skills</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Skill Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php foreach ($skills as $skill): ?>
        <tr>
            <td><?php echo $skill['SkillID']; ?></td>
            <td><?php echo htmlspecialchars($skill['SkillName']); ?></td>
            <td><?php echo htmlspecialchars($skill['SkillCategory'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($skill['SkillDescription'] ?? ''); ?></td>
            <td>
                <a class="delete"
                   href="?delete=<?php echo $skill['SkillID']; ?>"
                   onclick="return confirm('Delete this skill?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
