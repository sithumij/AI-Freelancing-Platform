
<?php
require_once __DIR__ . '/../config/db.php';

function getCount($conn, $sql) {
    try {
        return (int) $conn->query($sql)->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

$totalUsers = getCount($conn, "SELECT COUNT(*) FROM Users");
$totalFreelancers = getCount($conn, "SELECT COUNT(*) FROM Freelancers");
$totalClients = getCount($conn, "SELECT COUNT(*) FROM Clients");
$totalProjects = getCount($conn, "SELECT COUNT(*) FROM Projects");
$totalSkills = getCount($conn, "SELECT COUNT(*) FROM AISkills");
$totalServices = getCount($conn, "SELECT COUNT(*) FROM AIServices");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge AI - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>SkillBridge AI</h1>
<h2>Admin Dashboard</h2>
<p>Welcome to the administration panel.</p>

<h3>Platform Overview</h3>

<div class="dashboard-cards">

    <div class="card">
        <h3>Total Users</h3>
        <p><?= $totalUsers ?></p>
    </div>

    <div class="card">
        <h3>Freelancers</h3>
        <p><?= $totalFreelancers ?></p>
    </div>

    <div class="card">
        <h3>Clients</h3>
        <p><?= $totalClients ?></p>
    </div>

    <div class="card">
        <h3>Projects</h3>
        <p><?= $totalProjects ?></p>
    </div>

    <div class="card">
        <h3>AI Skills</h3>
        <p><?= $totalSkills ?></p>
    </div>

    <div class="card">
        <h3>AI Services</h3>
        <p><?= $totalServices ?></p>
    </div>

</div>

</body>
</html>
