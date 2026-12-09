<?php
require_once __DIR__ . '/../config/db.php';

$searchTerm = trim($_GET['search'] ?? '');
$categoryFilter = trim($_GET['category'] ?? '');

$query = "SELECT * FROM Projects WHERE ProjectStatus = 'Open'";
$params = [];

if ($searchTerm !== '') {
    $query .= " AND (ProjectTitle LIKE :searchTitle OR ProjectDescription LIKE :searchDescription)";
    $params[':searchTitle'] = "%$searchTerm%";
    $params[':searchDescription'] = "%$searchTerm%";
}

if ($categoryFilter !== '') {
    $query .= " AND ProjectDescription LIKE :category";
    $params[':category'] = "%$categoryFilter%";
}

$query .= " ORDER BY CreatedAt DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$projects = $stmt->fetchAll();

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Projects | SkillBridge AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .projects-page {
            background: #F8FAFC;
            min-height: 650px;
            padding: 55px 7%;
        }

        .projects-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .projects-heading h1 {
            color: #172554;
            font-size: 32px;
            margin-bottom: 9px;
        }

        .projects-heading p {
            color: #64748B;
            line-height: 1.6;
        }

        .post-project-btn {
            display: inline-block;
            padding: 13px 21px;
            background: #4F67E8;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: 600;
            white-space: nowrap;
        }

        .post-project-btn:hover {
            background: #354DC8;
        }

        .project-search {
            background: white;
            padding: 24px;
            border: 1px solid #E5EAF5;
            border-radius: 12px;
            margin-bottom: 35px;
            box-shadow: 0 5px 18px rgba(23,37,84,0.04);
        }

        .project-search h3 {
            color: #172554;
            margin-bottom: 16px;
        }

        .search-controls {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-controls input,
        .search-controls select {
            flex: 1;
            min-width: 180px;
            padding: 13px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            font-size: 14px;
        }

        .search-controls button {
            padding: 13px 23px;
            background: #4F67E8;
            border: none;
            color: white;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
        }

        .search-controls button:hover {
            background: #354DC8;
        }

        .clear-search {
            align-self: center;
            color: #64748B;
            text-decoration: none;
            padding: 8px;
        }

        .results-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .results-heading h2 {
            color: #172554;
            font-size: 23px;
        }

        .results-count {
            color: #64748B;
            font-size: 14px;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px;
        }

        .project-card {
            background: white;
            border: 1px solid #E5EAF5;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(23,37,84,0.04);
            transition: 0.2s;
        }

        .project-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 25px rgba(23,37,84,0.09);
        }

        .project-card-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .project-category {
            background: #EEF2FF;
            color: #4359CC;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .project-status {
            background: #F0FDF4;
            color: #15803D;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .project-card h3 {
            color: #172554;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .project-description {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
            min-height: 48px;
            margin-bottom: 22px;
        }

        .project-details {
            display: flex;
            gap: 35px;
            padding: 16px 0;
            border-top: 1px solid #EEF1F6;
            border-bottom: 1px solid #EEF1F6;
            margin-bottom: 18px;
        }

        .project-details small {
            display: block;
            color: #94A3B8;
            margin-bottom: 6px;
            font-size: 12px;
        }

        .project-details strong {
            color: #172554;
            font-size: 15px;
        }

        .project-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .project-card-footer span {
            color: #94A3B8;
            font-size: 12px;
        }

        .view-project-btn {
            display: inline-block;
            background: #EEF2FF;
            color: #4359CC;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .view-project-btn:hover {
            background: #4F67E8;
            color: white;
        }

        .empty-projects {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            border: 1px solid #E5EAF5;
            padding: 55px 20px;
            border-radius: 12px;
        }

        .empty-projects h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .empty-projects p {
            color: #64748B;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .projects-page {
                padding: 35px 5%;
            }

            .projects-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .search-controls {
                flex-direction: column;
            }

            .search-controls input,
            .search-controls select,
            .search-controls button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <nav class="navbar">
        <a href="../index.php" class="logo">
            SkillBridge <span>AI.</span>
        </a>

        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="index.php" class="active">Projects</a></li>
            <li><a href="../freelancer/">Freelancers</a></li>
            <li><a href="../auth/login.php">Login</a></li>
            <li><a href="../auth/register.php" class="nav-button">Join Now</a></li>
        </ul>
    </nav>
</header>

<main class="projects-page">

    <section class="projects-heading">
        <div>
            <h1>Explore AI Projects</h1>
            <p>Discover exciting opportunities and connect with AI project clients.</p>
        </div>

        <a href="post_project.php" class="post-project-btn">
            + Post a New Project
        </a>
    </section>

    <section class="project-search">
        <h3>Find Your Next Project</h3>

        <form method="GET" action="index.php" class="search-controls">

            <input
                type="text"
                name="search"
                placeholder="Search project title or description..."
                value="<?= e($searchTerm) ?>"
            >

            <select name="category">
                <option value="">All Categories</option>
                <option value="Machine Learning" <?= $categoryFilter === 'Machine Learning' ? 'selected' : '' ?>>Machine Learning</option>
                <option value="NLP" <?= $categoryFilter === 'NLP' ? 'selected' : '' ?>>NLP</option>
                <option value="Computer Vision" <?= $categoryFilter === 'Computer Vision' ? 'selected' : '' ?>>Computer Vision</option>
                <option value="Generative AI" <?= $categoryFilter === 'Generative AI' ? 'selected' : '' ?>>Generative AI</option>
            </select>

            <button type="submit">Search Projects</button>
            <a href="index.php" class="clear-search">Clear</a>

        </form>
    </section>

    <section>
        <div class="results-heading">
            <h2>Available Projects</h2>
            <span class="results-count"><?= count($projects) ?> projects found</span>
        </div>

        <div class="projects-grid">

            <?php if (!empty($projects)): ?>

                <?php foreach ($projects as $row): ?>

                    <article class="project-card">

                        <div class="project-card-top">
                            <span class="project-category">AI Project</span>
                            <span class="project-status">Open</span>
                        </div>

                        <h3><?= e($row['ProjectTitle']) ?></h3>

                        <p class="project-description">
                            <?= e(mb_strimwidth((string)($row['ProjectDescription'] ?? ''), 0, 150, '...')) ?>
                        </p>

                        <div class="project-details">

                            <div>
                                <small>Project Budget</small>
                                <strong>$<?= number_format((float)$row['Budget'], 2) ?></strong>
                            </div>

                            <div>
                                <small>Deadline</small>
                                <strong>
                                    <?= !empty($row['Deadline']) ? e(date('d M Y', strtotime($row['Deadline']))) : 'Not specified' ?>
                                </strong>
                            </div>

                        </div>

                        <div class="project-card-footer">
                            <span>Explore this opportunity</span>

                            <a href="view_project.php?id=<?= (int)$row['ProjectID'] ?>" class="view-project-btn">
                                View Details →
                            </a>
                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-projects">
                    <h3>No Projects Found</h3>
                    <p>Try another keyword or category to discover available projects.</p>
                    <a href="index.php" class="post-project-btn">View All Projects</a>
                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-about">
            <a href="../index.php" class="footer-logo">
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
            <a href="../index.php">Home</a>
            <a href="index.php">Explore Projects</a>
            <a href="../freelancer/">Find Freelancers</a>
            <a href="../auth/register.php">Join Now</a>
        </div>

        <div class="footer-links">
            <h3>For Members</h3>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Create Account</a>
            <a href="index.php">Browse Projects</a>
            <a href="../freelancer/">Browse Freelancers</a>
        </div>

        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p>Email: <a href="mailto:skillbridgeai@gmail.com">skillbridgeai@gmail.com</a></p>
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
