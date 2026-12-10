<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

require_login();

$userId = (int) $_SESSION['user_id'];
$role = $_SESSION['user_role'];
if (!in_array($role, ['Client', 'Freelancer'], true)) {
    http_response_code(403);
    exit('Reviews are available to client and freelancer accounts.');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assignmentId = filter_input(INPUT_POST, 'assignment_id', FILTER_VALIDATE_INT);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comment = isset($_POST['review_comment']) && is_string($_POST['review_comment']) ? trim($_POST['review_comment']) : '';

    if (!csrf_is_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    }
    if (!$assignmentId) {
        $errors[] = 'Choose a valid completed assignment.';
    }
    if (!$rating || $rating < 1 || $rating > 5) {
        $errors[] = 'Choose a rating from 1 to 5 stars.';
    }
    if (strlen($comment) > 1000) {
        $errors[] = 'Feedback must be 1,000 characters or fewer.';
    }

    if (!$errors) {
        try {
            $insert = $conn->prepare(
                "INSERT INTO Reviews (AssignmentID, ReviewerUserID, RevieweeUserID, Rating, ReviewComment)
                 SELECT A.AssignmentID, ?, CASE WHEN C.UserID = ? THEN F.UserID ELSE C.UserID END, ?, ?
                 FROM Assignments A
                 INNER JOIN Projects P ON P.ProjectID = A.ProjectID
                 INNER JOIN Clients C ON C.ClientID = P.ClientID
                 INNER JOIN Freelancers F ON F.FreelancerID = A.FreelancerID
                 WHERE A.AssignmentID = ? AND A.AssignmentStatus <> 'Cancelled'
                   AND (A.AssignmentStatus = 'Completed' OR P.ProjectStatus = 'Completed')
                   AND (C.UserID = ? OR F.UserID = ?)
                   AND NOT EXISTS (SELECT 1 FROM Reviews R WHERE R.AssignmentID = A.AssignmentID AND R.ReviewerUserID = ?)"
            );
            $insert->execute([$userId, $userId, $rating, $comment !== '' ? $comment : null, $assignmentId, $userId, $userId, $userId]);
            if ($insert->rowCount() !== 1) {
                $errors[] = 'That assignment is not eligible for a review, or you already reviewed it.';
            } else {
                set_flash('success', 'Your rating and feedback have been saved.');
                header('Location: ' . app_url('reviews.php'));
                exit;
            }
        } catch (PDOException $exception) {
            error_log('Review submission failed: ' . $exception->getMessage());
            $errors[] = 'We could not save your review. You can submit one review per completed assignment.';
        }
    }
}

$flash = take_flash();
$eligibleAssignments = [];
$reviews = [];
$averageRating = null;
$receivedCount = 0;
try {
    $eligible = $conn->prepare(
        "SELECT A.AssignmentID, P.ProjectTitle,
                CASE WHEN C.UserID = ? THEN ClientPeer.FullName ELSE FreelancerPeer.FullName END AS OtherPerson
         FROM Assignments A
         INNER JOIN Projects P ON P.ProjectID = A.ProjectID
         INNER JOIN Clients C ON C.ClientID = P.ClientID
         INNER JOIN Freelancers F ON F.FreelancerID = A.FreelancerID
         INNER JOIN Users ClientPeer ON ClientPeer.UserID = C.UserID
         INNER JOIN Users FreelancerPeer ON FreelancerPeer.UserID = F.UserID
         WHERE A.AssignmentStatus <> 'Cancelled'
           AND (A.AssignmentStatus = 'Completed' OR P.ProjectStatus = 'Completed')
           AND (C.UserID = ? OR F.UserID = ?)
           AND NOT EXISTS (SELECT 1 FROM Reviews R WHERE R.AssignmentID = A.AssignmentID AND R.ReviewerUserID = ?)
         ORDER BY A.AssignedDate DESC"
    );
    $eligible->execute([$userId, $userId, $userId, $userId]);
    $eligibleAssignments = $eligible->fetchAll();

    $history = $conn->prepare(
        'SELECT R.Rating, R.ReviewComment, R.ReviewDate, P.ProjectTitle,
                Reviewer.FullName AS ReviewerName, Reviewee.FullName AS RevieweeName,
                R.ReviewerUserID, R.RevieweeUserID
         FROM Reviews R
         INNER JOIN Assignments A ON A.AssignmentID = R.AssignmentID
         INNER JOIN Projects P ON P.ProjectID = A.ProjectID
         INNER JOIN Users Reviewer ON Reviewer.UserID = R.ReviewerUserID
         INNER JOIN Users Reviewee ON Reviewee.UserID = R.RevieweeUserID
         WHERE R.ReviewerUserID = ? OR R.RevieweeUserID = ?
         ORDER BY R.ReviewDate DESC, R.ReviewID DESC'
    );
    $history->execute([$userId, $userId]);
    $reviews = $history->fetchAll();

    $ratingSummary = $conn->prepare('SELECT AVG(CAST(Rating AS DECIMAL(5,2))) AS AverageRating, COUNT(*) AS ReviewCount FROM Reviews WHERE RevieweeUserID = ?');
    $ratingSummary->execute([$userId]);
    $summary = $ratingSummary->fetch();
    $averageRating = $summary['AverageRating'];
    $receivedCount = (int) $summary['ReviewCount'];
} catch (PDOException $exception) {
    error_log('Review history load failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('We could not load reviews right now.');
}

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews | SkillBridge AI</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
    <style>
        .member-page { max-width: 1000px; margin: 45px auto; padding: 0 20px; }
        .member-nav { display: flex; gap: 18px; margin-bottom: 24px; flex-wrap: wrap; }
        .member-nav a { color: #354DC8; font-weight: 700; }
        .member-card { background: #fff; border: 1px solid #E5EAF5; border-radius: 14px; padding: 26px; margin: 20px 0; box-shadow: 0 8px 26px rgba(23,37,84,.06); }
        .member-card h2 { color: #172554; margin-bottom: 16px; }
        .rating-summary { display: flex; align-items: baseline; gap: 10px; color: #475569; }
        .rating-summary strong { color: #172554; font-size: 30px; }
        .review-item { padding: 18px 0; border-bottom: 1px solid #E5EAF5; }
        .review-item:last-child { border-bottom: 0; }
        .review-item h3 { color: #172554; margin-bottom: 7px; }
        .review-meta { color: #64748B; font-size: 14px; }
        .review-comment { margin-top: 9px; white-space: pre-wrap; color: #334155; }
        .member-empty { color: #64748B; padding: 14px 0; }
        @media (max-width: 620px) { .member-card { padding: 20px 16px; } }
    </style>
</head>
<body>
<main class="member-page">
    <nav class="member-nav" aria-label="Account pages">
        <a href="<?= e(app_url('profile.php')) ?>">My profile</a>
        <a href="<?= e(app_url('payments.php')) ?>">Payments</a>
        <a href="<?= e(app_url('reviews.php')) ?>" aria-current="page">Reviews</a>
        <a href="<?= e(app_url('index.php')) ?>">Home</a>
    </nav>
    <section class="member-card">
        <h1>Ratings and feedback</h1>
        <p class="auth-intro">Leave one review for the other person after the assignment or project is marked Completed. Your received reviews are summarized below.</p>
        <?php if ($flash): ?><div class="auth-message auth-message--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
        <?php foreach ($errors as $error): ?><div class="auth-message auth-message--error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
        <div class="rating-summary"><strong><?= $averageRating !== null ? e(number_format((float) $averageRating, 1)) . ' / 5' : '—' ?></strong><span>average from <?= e($receivedCount) ?> received <?= $receivedCount === 1 ? 'review' : 'reviews' ?></span></div>
    </section>
    <section class="member-card">
        <h2>Write a review</h2>
        <?php if ($eligibleAssignments): ?>
            <form class="auth-form" method="post" action="<?= e(app_url('reviews.php')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <div class="auth-field"><label for="assignment_id">Completed assignment</label><select id="assignment_id" name="assignment_id" required><option value="">Choose a project</option><?php foreach ($eligibleAssignments as $assignment): ?><option value="<?= e($assignment['AssignmentID']) ?>"><?= e($assignment['ProjectTitle']) ?> — <?= e($assignment['OtherPerson']) ?></option><?php endforeach; ?></select></div>
                <div class="auth-field"><label for="rating">Rating</label><select id="rating" name="rating" required><option value="">Choose 1–5 stars</option><?php for ($stars = 5; $stars >= 1; $stars--): ?><option value="<?= $stars ?>"><?= $stars ?> <?= $stars === 1 ? 'star' : 'stars' ?></option><?php endfor; ?></select></div>
                <div class="auth-field"><label for="review_comment">Feedback (optional)</label><textarea id="review_comment" name="review_comment" maxlength="1000" rows="4"></textarea></div>
                <button class="auth-button" type="submit">Submit review</button>
            </form>
        <?php else: ?><p class="member-empty">No completed assignments are waiting for your review.</p><?php endif; ?>
    </section>
    <section class="member-card">
        <h2>Review history</h2>
        <?php if (!$reviews): ?><p class="member-empty">No reviews yet.</p><?php else: ?>
            <?php foreach ($reviews as $review): ?><article class="review-item">
                <h3><?= e($review['ProjectTitle']) ?> · <?= e($review['Rating']) ?>/5</h3>
                <p class="review-meta"><?= (int) $review['ReviewerUserID'] === $userId ? 'You reviewed' : 'Received from' ?> <?= e((int) $review['ReviewerUserID'] === $userId ? $review['RevieweeName'] : $review['ReviewerName']) ?> · <?= e(date('d M Y', strtotime($review['ReviewDate']))) ?></p>
                <?php if ($review['ReviewComment'] !== null && $review['ReviewComment'] !== ''): ?><p class="review-comment"><?= e($review['ReviewComment']) ?></p><?php endif; ?>
            </article><?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
