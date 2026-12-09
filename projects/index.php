<?php
// 1. Connect to the database
require_once '../config/db.php';

// 2. Get search and filter data from the URL (if any)
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';

// 3. Build the SQL query
$query = "SELECT * FROM Projects WHERE ProjectStatus = 'Open'";
$params = [];

// Add search filter
if (!empty($searchTerm)) {
    $query .= " AND (ProjectTitle LIKE :search OR ProjectDescription LIKE :search)";
    $params[':search'] = "%$searchTerm%";
}

// Add category filter (We don't have a Category column, so we'll search the description for now)
if (!empty($categoryFilter)) {
    $query .= " AND ProjectDescription LIKE :category";
    $params[':category'] = "%$categoryFilter%";
}

// Add order by newest first
$query .= " ORDER BY CreatedAt DESC";

// 4. Execute the query
$stmt = $conn->prepare($query);
$stmt->execute($params);
$projects = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available AI Projects</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .search-box { margin-bottom: 20px; padding: 10px; background: #f9f9f9; border-radius: 5px; }
        input[type="text"] { padding: 8px; width: 300px; }
        button { padding: 8px 15px; background-color: #007BFF; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Available AI Projects</h2>
    <a href="post_project.php" style="display:inline-block; margin-bottom: 20px; padding: 10px; background: green; color: white; text-decoration: none;">+ Post a New Project</a>

    <!-- Search Form -->
    <div class="search-box">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by title or description..." value="<?= htmlspecialchars($searchTerm) ?>">
            
            <select name="category" style="padding: 8px;">
                <option value="">All Categories</option>
                <option value="Machine Learning" <?= $categoryFilter == 'Machine Learning' ? 'selected' : '' ?>>Machine Learning</option>
                <option value="NLP" <?= $categoryFilter == 'NLP' ? 'selected' : '' ?>>NLP</option>
                <option value="Computer Vision" <?= $categoryFilter == 'Computer Vision' ? 'selected' : '' ?>>Computer Vision</option>
                <option value="Generative AI" <?= $categoryFilter == 'Generative AI' ? 'selected' : '' ?>>Generative AI</option>
            </select>
            
            <button type="submit">Search</button>
            <a href="index.php" style="margin-left: 10px; color: red;">Clear</a>
        </form>
    </div>

    <!-- Projects Table -->
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Budget</th>
                <th>Deadline</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['ProjectTitle']) ?></td>
                        <td><?= htmlspecialchars(substr($row['ProjectDescription'], 0, 100)) ?>...</td>
                        <td>$<?= number_format($row['Budget'], 2) ?></td>
                        <td><?= htmlspecialchars($row['Deadline']) ?></td>
                        <td>
                            <!-- We will create this page next -->
                            <a href="view_project.php?id=<?= $row['ProjectID'] ?>">View Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No open projects found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>