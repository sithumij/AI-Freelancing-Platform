
<?php
require_once "config/db.php";

$category = $_GET['category'] ?? 'projects';
$query = trim($_GET['q'] ?? '');

$results = [];
$error = '';

$allowedCategories = ['projects', 'freelancers', 'skills'];

if (!in_array($category, $allowedCategories, true)) {
    $category = 'projects';
}

if ($query !== '') {
    $searchTerm = '%' . $query . '%';

    try {
        if ($category === 'projects') {
            $sql = "
                SELECT DISTINCT
                    p.ProjectID,
                    p.ProjectTitle,
                    p.ProjectDescription,
                    p.Budget,
                    p.ProjectStatus,
                    p.CreatedAt
                FROM Projects p
                LEFT JOIN ProjectRequirements pr
                    ON p.ProjectID = pr.ProjectID
                LEFT JOIN AISkills s
                    ON pr.SkillID = s.SkillID
                WHERE p.ProjectStatus = 'Open'
                AND (
                    p.ProjectTitle LIKE ?
                    OR p.ProjectDescription LIKE ?
                    OR s.SkillName LIKE ?
                )
                ORDER BY p.CreatedAt DESC
            ";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $searchTerm,
                $searchTerm,
                $searchTerm
            ]);

            $results = $stmt->fetchAll();

        } elseif ($category === 'freelancers') {
            $sql = "
                SELECT DISTINCT
                    f.FreelancerID,
                    u.FullName,
                    f.ProfessionalTitle,
                    f.Bio,
                    f.HourlyRate,
                    f.ExperienceYears
                FROM Freelancers f
                INNER JOIN Users u
                    ON f.UserID = u.UserID
                LEFT JOIN FreelancerSkills fs
                    ON f.FreelancerID = fs.FreelancerID
                LEFT JOIN AISkills s
                    ON fs.SkillID = s.SkillID
                WHERE u.AccountStatus = 'Active'
                AND (
                    u.FullName LIKE ?
                    OR f.ProfessionalTitle LIKE ?
                    OR f.Bio LIKE ?
                    OR s.SkillName LIKE ?
                )
                ORDER BY u.FullName
            ";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $searchTerm,
                $searchTerm,
                $searchTerm,
                $searchTerm
            ]);

            $results = $stmt->fetchAll();

        } elseif ($category === 'skills') {
            $sql = "
                SELECT
                    SkillID,
                    SkillName,
                    SkillCategory,
                    SkillDescription
                FROM AISkills
                WHERE SkillName LIKE ?
                OR SkillCategory LIKE ?
                OR SkillDescription LIKE ?
                ORDER BY SkillName
            ";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $searchTerm,
                $searchTerm,
                $searchTerm
            ]);

            $results = $stmt->fetchAll();
        }

    } catch (PDOException $e) {
        $error = "Unable to complete your search. Please try again.";
    }
}

function escapeOutput($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search | SkillBridge AI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .search-results-page {
            min-height: 65vh;
            padding: 60px 5%;
            background: #F8FAFC;
        }

        .results-container {
            max-width: 1100px;
            margin: auto;
        }

        .results-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .results-heading h1 {
            color: #172554;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .results-heading p {
            color: #64748B;
        }

        .results-search {
            max-width: 850px;
            margin: 0 auto 35px;
        }

        .result-card {
            background: #FFFFFF;
            border: 1px solid #E5EAF5;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 18px;
        }

        .result-card h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .result-card p {
            color: #64748B;
            margin-bottom: 8px;
        }

        .result-meta {
            color: #354DC8;
            font-size: 14px;
            font-weight: 600;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            background: #FFFFFF;
            border-radius: 12px;
            color: #64748B;
        }

        .search-error {
            color: #B91C1C;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<header class="header">
    <nav class="navbar">
        <a href="index.php" class="logo">
            SkillBridge <span>AI.</span>
        </a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="projects/">Projects</a></li>
            <li><a href="freelancer/">Freelancers</a></li>
            <li><a href="auth/login.php">Login</a></li>
            <li><a href="auth/register.php" class="nav-button">Join Now</a></li>
        </ul>
    </nav>
</header>

<main class="search-results-page">
    <div class="results-container">

        <div class="results-heading">
            <h1>Search SkillBridge AI</h1>
            <p>Discover projects, freelancers and AI skills.</p>
        </div>

        <form class="search-bar results-search" action="search.php" method="GET">
            <select name="category" aria-label="Search category">
                <option value="projects" <?= $category === 'projects' ? 'selected' : '' ?>>Projects</option>
                <option value="freelancers" <?= $category === 'freelancers' ? 'selected' : '' ?>>Freelancers</option>
                <option value="skills" <?= $category === 'skills' ? 'selected' : '' ?>>AI Skills</option>
            </select>

            <input
                type="search"
                name="q"
                placeholder="Enter your search..."
                value="<?= escapeOutput($query) ?>"
                required
            >

            <button type="submit">Search</button>
        </form>

        <?php if ($error !== ''): ?>

            <p class="search-error"><?= escapeOutput($error) ?></p>

        <?php elseif ($query === ''): ?>

            <div class="no-results">
                Enter a keyword above to start searching.
            </div>

        <?php elseif (empty($results)): ?>

            <div class="no-results">
                No results found for "<?= escapeOutput($query) ?>".
                Try another keyword.
            </div>

        <?php else: ?>

            <div class="results-heading">
                <p>
                    <?= count($results) ?> result(s) found for
                    "<?= escapeOutput($query) ?>"
                </p>
            </div>

            <?php foreach ($results as $result): ?>

                <div class="result-card">

                    <?php if ($category === 'projects'): ?>

                        <h3><?= escapeOutput($result['ProjectTitle']) ?></h3>

                        <p><?= escapeOutput($result['ProjectDescription']) ?></p>

                        <p class="result-meta">
                            Budget:
                            <?= $result['Budget'] !== null
                                ? 'LKR ' . number_format((float)$result['Budget'], 2)
                                : 'Not specified' ?>
                            |
                            Status: <?= escapeOutput($result['ProjectStatus']) ?>
                        </p>

                    <?php elseif ($category === 'freelancers'): ?>

                        <h3><?= escapeOutput($result['FullName']) ?></h3>

                        <p><?= escapeOutput($result['ProfessionalTitle']) ?></p>

                        <p><?= escapeOutput($result['Bio']) ?></p>

                        <p class="result-meta">
                            Hourly Rate:
                            <?= $result['HourlyRate'] !== null
                                ? 'LKR ' . number_format((float)$result['HourlyRate'], 2)
                                : 'Not specified' ?>
                            |
                            Experience:
                            <?= escapeOutput($result['ExperienceYears'] ?? 'Not specified') ?>
                            <?= $result['ExperienceYears'] !== null ? 'years' : '' ?>
                        </p>

                    <?php elseif ($category === 'skills'): ?>

                        <h3><?= escapeOutput($result['SkillName']) ?></h3>

                        <p>
                            Category:
                            <?= escapeOutput($result['SkillCategory'] ?? 'Not specified') ?>
                        </p>

                        <p><?= escapeOutput($result['SkillDescription']) ?></p>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</main>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2026 SkillBridge AI. All rights reserved.</p>
        <p>Connecting AI Talent with Opportunities.</p>
    </div>
</footer>

</body>
</html>
