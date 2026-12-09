<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

// Only administrators can access this page.
require_role('Admin');

function getCount(PDO $conn, string $sql): int
{
    try {
        return (int) $conn->query($sql)->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

$totalUsers       = getCount($conn, "SELECT COUNT(*) FROM Users");
$totalFreelancers = getCount($conn, "SELECT COUNT(*) FROM Freelancers");
$totalClients     = getCount($conn, "SELECT COUNT(*) FROM Clients");
$totalProjects    = getCount($conn, "SELECT COUNT(*) FROM Projects");
$totalSkills      = getCount($conn, "SELECT COUNT(*) FROM AISkills");
$totalServices    = getCount($conn, "SELECT COUNT(*) FROM AIServices");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SkillBridge AI</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .admin-page {
            max-width: 1100px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .admin-heading {
            margin-bottom: 30px;
        }

        .admin-heading h1 {
            color: #172554;
            margin-bottom: 10px;
        }

        .admin-heading p {
            color: #64748b;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .dashboard-card {
            background: #fff;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(23, 37, 84, 0.08);
        }

        .dashboard-card h2 {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .dashboard-card p {
            color: #172554;
            font-size: 32px;
            font-weight: 700;
        }

        .admin-actions {
            margin-top: 35px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .admin-action {
            display: inline-block;
            background: #4F67E8;
            color: #fff;
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .admin-action:hover {
            background: #354DC8;
        }

        @media (max-width: 750px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <nav class="navbar">
        <a href="index.php" class="logo">SkillBridge <span>AI.</span></a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="manage_skills.php">Manage Skills</a></li>
            <li><a href="manage_services.php">Manage Services</a></li>
            <li><a href="auth/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="admin-page">

    <div class="admin-heading">
        <h1>Admin Dashboard</h1>
        <p>Welcome to the SkillBridge AI administration panel.</p>
    </div>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h2>Total Users</h2>
            <p><?= $totalUsers ?></p>
        </div>

        <div class="dashboard-card">
            <h2>Freelancers</h2>
            <p><?= $totalFreelancers ?></p>
        </div>

        <div class="dashboard-card">
            <h2>Clients</h2>
            <p><?= $totalClients ?></p>
        </div>

        <div class="dashboard-card">
            <h2>Total Projects</h2>
            <p><?= $totalProjects ?></p>
        </div>

        <div class="dashboard-card">
            <h2>AI Skills</h2>
            <p><?= $totalSkills ?></p>
        </div>

        <div class="dashboard-card">
            <h2>AI Services</h2>
            <p><?= $totalServices ?></p>
        </div>

    </div>

    <div class="admin-actions">
        <a href="manage_skills.php" class="admin-action">Manage AI Skills</a>
        <a href="manage_services.php" class="admin-action">Manage AI Services</a>
    </div>

</main>

</body>
</html>
