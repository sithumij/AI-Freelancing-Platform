<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

require_role('Admin');

$escape = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

$message = '';
$messageType = '';

/* Add AI service */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {

    $serviceName = trim($_POST['service_name'] ?? '');
    $serviceCategory = trim($_POST['service_category'] ?? '');
    $serviceDescription = trim($_POST['service_description'] ?? '');

    if ($serviceName === '' || $serviceCategory === '') {
        $message = 'Please enter a service name and category.';
        $messageType = 'error';
    } else {
        try {
            $sql = "INSERT INTO AIServices
                    (ServiceName, ServiceCategory, ServiceDescription)
                    VALUES (:name, :category, :description)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name' => $serviceName,
                ':category' => $serviceCategory,
                ':description' => $serviceDescription
            ]);

            $message = 'AI Service added successfully!';
            $messageType = 'success';

        } catch (PDOException $e) {
            $message = 'Unable to add the service. It may already exist.';
            $messageType = 'error';
        }
    }
}

/* Delete AI service */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_service'])) {

    $serviceID = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);

    if ($serviceID) {
        try {
            $stmt = $conn->prepare(
                "DELETE FROM AIServices WHERE ServiceID = :id"
            );

            $stmt->execute([':id' => $serviceID]);

            if ($stmt->rowCount() > 0) {
                $message = 'AI Service deleted successfully!';
                $messageType = 'success';
            } else {
                $message = 'Service not found.';
                $messageType = 'error';
            }

        } catch (PDOException $e) {
            $message = 'This service cannot be deleted because it is being used elsewhere.';
            $messageType = 'error';
        }
    } else {
        $message = 'Invalid service selected.';
        $messageType = 'error';
    }
}

/* Retrieve AI services */
try {
    $stmt = $conn->query(
        "SELECT ServiceID, ServiceName, ServiceCategory, ServiceDescription
         FROM AIServices
         ORDER BY ServiceID DESC"
    );

    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $services = [];
    $message = 'Unable to load AI services.';
    $messageType = 'error';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage AI Services | SkillBridge AI</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* Main content */
        .admin-content {
            width: 90%;
            max-width: 1150px;
            margin: 55px auto;
            min-height: 550px;
        }

        .admin-heading {
            margin-bottom: 30px;
        }

        .admin-heading h1 {
            color: #172554;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .admin-heading p {
            color: #64748B;
            font-size: 15px;
        }

        /* Content cards */
        .admin-card {
            background: #FFFFFF;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 30px;
            box-shadow: 0 4px 18px rgba(23, 37, 84, 0.07);
        }

        .admin-card h2 {
            color: #172554;
            font-size: 22px;
            margin-bottom: 22px;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #172554;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #D7DDF0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #FFFFFF;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4F67E8;
            box-shadow: 0 0 0 3px rgba(79, 103, 232, 0.12);
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .admin-button {
            background: #4F67E8;
            color: #FFFFFF;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .admin-button:hover {
            background: #354DC8;
        }

        /* Feedback messages */
        .message {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .message.success {
            background: #E8F8EF;
            color: #187344;
            border: 1px solid #BCE8CD;
        }

        .message.error {
            background: #FFF0F0;
            color: #B42318;
            border: 1px solid #F5C6C6;
        }

        /* Services table */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .services-table th {
            background: #EEF0FF;
            color: #172554;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        .services-table td {
            padding: 15px;
            border-bottom: 1px solid #E8EAF2;
            color: #475569;
            font-size: 14px;
        }

        .services-table tr:hover td {
            background: #F8F9FF;
        }

        .delete-button {
            background: #E5484D;
            color: #FFFFFF;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .delete-button:hover {
            background: #C92A32;
        }

        .empty-message {
            text-align: center;
            color: #64748B;
            padding: 25px;
        }

        @media (max-width: 700px) {
            .admin-content {
                width: 94%;
                margin: 35px auto;
            }

            .admin-card {
                padding: 20px;
            }

            .admin-heading h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation: same structure as homepage -->
    <header class="header">
        <nav class="navbar">

            <a href="index.php" class="logo">
                SkillBridge <span>AI.</span>
            </a>

            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_skills.php">Manage Skills</a></li>
                <li>
                    <a href="manage_services.php" class="active">
                        Manage Services
                    </a>
                </li>
            </ul>

        </nav>
    </header>

    <main class="admin-content">

        <div class="admin-heading">
            <h1>Manage AI Services</h1>
            <p>
                Add, view and manage the AI services offered through SkillBridge AI.
            </p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="message <?= $escape($messageType) ?>">
                <?= $escape($message) ?>
            </div>
        <?php endif; ?>

        <!-- Add service -->
        <section class="admin-card">

            <h2>Add New AI Service</h2>

            <form method="POST" action="manage_services.php">

                <div class="form-group">
                    <label for="service_name">Service Name</label>
                    <input
                        type="text"
                        id="service_name"
                        name="service_name"
                        placeholder="Enter service name"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="service_category">Service Category</label>
                    <input
                        type="text"
                        id="service_category"
                        name="service_category"
                        placeholder="Enter service category"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="service_description">Service Description</label>
                    <textarea
                        id="service_description"
                        name="service_description"
                        placeholder="Describe the AI service..."
                    ></textarea>
                </div>

                <button
                    type="submit"
                    name="add_service"
                    class="admin-button"
                >
                    + Add Service
                </button>

            </form>

        </section>

        <!-- Display services -->
        <section class="admin-card">

            <h2>Available AI Services</h2>

            <div class="table-container">

                <table class="services-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($services)): ?>

                            <?php foreach ($services as $service): ?>

                                <tr>
                                    <td>
                                        <?= $escape($service['ServiceID']) ?>
                                    </td>

                                    <td>
                                        <?= $escape($service['ServiceName']) ?>
                                    </td>

                                    <td>
                                        <?= $escape($service['ServiceCategory']) ?>
                                    </td>

                                    <td>
                                        <?= $escape($service['ServiceDescription'] ?? '') ?>
                                    </td>

                                    <td>
                                        <form
                                            method="POST"
                                            action="manage_services.php"
                                            onsubmit="return confirm('Are you sure you want to delete this service?');"
                                        >
                                            <input
                                                type="hidden"
                                                name="service_id"
                                                value="<?= $escape($service['ServiceID']) ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="delete_service"
                                                class="delete-button"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty-message">
                                    No AI services found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- Footer: same structure as homepage -->
    <footer class="footer">

        <div class="footer-container">

            <div class="footer-about">
                <a href="index.php" class="footer-logo">
                    SkillBridge <span>AI.</span>
                </a>

                <p>
                    Connecting AI talent with opportunities.
                    Discover skilled professionals and bring
                    innovative ideas to life.
                </p>
            </div>

            <div class="footer-links">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="projects/">Explore Projects</a>
                <a href="freelancer/">Find Freelancers</a>
                <a href="dashboard.php">Admin Dashboard</a>
            </div>

            <div class="footer-links">
                <h3>For Members</h3>
                <a href="auth/login.php">Login</a>
                <a href="auth/register.php">Create Account</a>
                <a href="manage_skills.php">Manage Skills</a>
                <a href="manage_services.php">Manage Services</a>
            </div>

            <div class="footer-contact">
                <h3>Contact Us</h3>

                <p>
                    Email:
                    <a href="mailto:skillbridgeai@gmail.com">
                        skillbridgeai@gmail.com
                    </a>
                </p>

                <p>Platform: AI Freelancing Marketplace</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 SkillBridge AI. All rights reserved.</p>
            <p>Connecting AI Talent with Opportunities.</p>
        </div>

    </footer>

</body>
</html>
