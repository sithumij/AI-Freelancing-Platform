
<?php
require_once(__DIR__ . '/../config/db.php');

$message = "";

// ADD SERVICE
if (isset($_POST['add_service'])) {
    $name = trim($_POST['ServiceName']);
    $category = trim($_POST['ServiceCategory']);
    $description = trim($_POST['ServiceDescription']);

    try {
        $sql = "INSERT INTO AIServices
                (ServiceName, ServiceCategory, ServiceDescription)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $category, $description]);

        $message = "Service added successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// DELETE SERVICE
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    try {
        $stmt = $conn->prepare(
            "DELETE FROM AIServices WHERE ServiceID = ?"
        );
        $stmt->execute([$id]);

        $message = "Service deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// GET SERVICES
$stmt = $conn->query(
    "SELECT * FROM AIServices ORDER BY ServiceID DESC"
);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage AI Services</title>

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

    <h1>Manage AI Services</h1>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <h2>Add New AI Service</h2>

    <form method="POST">

        <label>Service Name</label>
        <input type="text" name="ServiceName" required>

        <label>Service Category</label>
        <input type="text" name="ServiceCategory">

        <label>Service Description</label>
        <textarea name="ServiceDescription"></textarea>

        <button type="submit" name="add_service">
            Add Service
        </button>

    </form>

    <h2>Available AI Services</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Service Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php foreach ($services as $service): ?>
        <tr>
            <td><?php echo $service['ServiceID']; ?></td>

            <td>
                <?php echo htmlspecialchars($service['ServiceName']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($service['ServiceCategory'] ?? ''); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($service['ServiceDescription'] ?? ''); ?>
            </td>

            <td>
                <a class="delete"
                   href="?delete=<?php echo $service['ServiceID']; ?>"
                   onclick="return confirm('Delete this service?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
