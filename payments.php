<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

require_login();

$userId = (int) $_SESSION['user_id'];
$role = $_SESSION['user_role'];
if (!in_array($role, ['Client', 'Freelancer'], true)) {
    http_response_code(403);
    exit('Payments are available to client and freelancer accounts.');
}

$errors = [];
$success = '';
$paymentMethods = ['Bank Transfer', 'Card', 'Cash', 'Other'];
$paymentStatuses = ['Pending', 'Completed', 'Failed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    } elseif (isset($_POST['create_payment'])) {
        $assignmentId = filter_input(INPUT_POST, 'assignment_id', FILTER_VALIDATE_INT);
        $amount = isset($_POST['amount']) && is_string($_POST['amount']) ? trim($_POST['amount']) : '';
        $method = isset($_POST['payment_method']) && is_string($_POST['payment_method']) ? $_POST['payment_method'] : '';
        $reference = isset($_POST['transaction_reference']) && is_string($_POST['transaction_reference']) ? trim($_POST['transaction_reference']) : '';

        if (!$assignmentId) {
            $errors[] = 'Choose a valid project assignment.';
        }
        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount) || (float) $amount <= 0) {
            $errors[] = 'Enter an amount greater than zero with up to two decimal places.';
        }
        if (!in_array($method, $paymentMethods, true)) {
            $errors[] = 'Choose a valid payment method.';
        }
        if (strlen($reference) > 100) {
            $errors[] = 'Transaction reference must be 100 characters or fewer.';
        }

        if (!$errors) {
            try {
                $insert = $conn->prepare(
                    "INSERT INTO Payments (AssignmentID, Amount, PaymentMethod, PaymentStatus, TransactionReference)
                     SELECT A.AssignmentID, ?, ?, 'Pending', ?
                     FROM Assignments A
                     INNER JOIN Projects P ON P.ProjectID = A.ProjectID
                     INNER JOIN Clients C ON C.ClientID = P.ClientID
                     WHERE A.AssignmentID = ? AND C.UserID = ?"
                );
                $insert->execute([$amount, $method, $reference !== '' ? $reference : null, $assignmentId, $userId]);
                if ($insert->rowCount() !== 1) {
                    $errors[] = 'That assignment is not available to your account.';
                } else {
                    set_flash('success', 'Payment record added with Pending status.');
                    header('Location: ' . app_url('payments.php'));
                    exit;
                }
            } catch (PDOException $exception) {
                error_log('Payment record creation failed: ' . $exception->getMessage());
                $errors[] = 'We could not add the payment record. Please try again.';
            }
        }
    } elseif (isset($_POST['update_status']) && $role === 'Client') {
        $paymentId = filter_input(INPUT_POST, 'payment_id', FILTER_VALIDATE_INT);
        $status = isset($_POST['payment_status']) && is_string($_POST['payment_status']) ? $_POST['payment_status'] : '';
        if (!$paymentId || !in_array($status, $paymentStatuses, true)) {
            $errors[] = 'Choose a valid payment and status.';
        } else {
            try {
                $update = $conn->prepare(
                    'UPDATE Pay SET PaymentStatus = ?
                     FROM Payments Pay
                     INNER JOIN Assignments A ON A.AssignmentID = Pay.AssignmentID
                     INNER JOIN Projects P ON P.ProjectID = A.ProjectID
                     INNER JOIN Clients C ON C.ClientID = P.ClientID
                     WHERE Pay.PaymentID = ? AND C.UserID = ?'
                );
                $update->execute([$status, $paymentId, $userId]);
                if ($update->rowCount() === 0) {
                    $errors[] = 'That payment record is not available to your account.';
                } else {
                    set_flash('success', 'Payment status updated.');
                    header('Location: ' . app_url('payments.php'));
                    exit;
                }
            } catch (PDOException $exception) {
                error_log('Payment status update failed: ' . $exception->getMessage());
                $errors[] = 'We could not update the payment status. Please try again.';
            }
        }
    } else {
        http_response_code(403);
        exit('You do not have permission to change payment records.');
    }
}

$flash = take_flash();
$assignments = [];
$payments = [];
try {
    if ($role === 'Client') {
        $available = $conn->prepare(
            "SELECT A.AssignmentID, P.ProjectTitle, U.FullName AS FreelancerName
             FROM Assignments A
             INNER JOIN Projects P ON P.ProjectID = A.ProjectID
             INNER JOIN Clients C ON C.ClientID = P.ClientID
             INNER JOIN Freelancers F ON F.FreelancerID = A.FreelancerID
             INNER JOIN Users U ON U.UserID = F.UserID
             WHERE C.UserID = ? AND A.AssignmentStatus <> 'Cancelled'
             ORDER BY A.AssignedDate DESC"
        );
        $available->execute([$userId]);
        $assignments = $available->fetchAll();
        $history = $conn->prepare(
            'SELECT Pay.PaymentID, Pay.Amount, Pay.PaymentDate, Pay.PaymentMethod, Pay.PaymentStatus,
                    Pay.TransactionReference, A.AssignmentID, P.ProjectTitle, U.FullName AS OtherPerson
             FROM Payments Pay
             INNER JOIN Assignments A ON A.AssignmentID = Pay.AssignmentID
             INNER JOIN Projects P ON P.ProjectID = A.ProjectID
             INNER JOIN Clients C ON C.ClientID = P.ClientID
             INNER JOIN Freelancers F ON F.FreelancerID = A.FreelancerID
             INNER JOIN Users U ON U.UserID = F.UserID
             WHERE C.UserID = ?
             ORDER BY Pay.PaymentDate DESC, Pay.PaymentID DESC'
        );
    } else {
        $history = $conn->prepare(
            'SELECT Pay.PaymentID, Pay.Amount, Pay.PaymentDate, Pay.PaymentMethod, Pay.PaymentStatus,
                    Pay.TransactionReference, A.AssignmentID, P.ProjectTitle, U.FullName AS OtherPerson
             FROM Payments Pay
             INNER JOIN Assignments A ON A.AssignmentID = Pay.AssignmentID
             INNER JOIN Projects P ON P.ProjectID = A.ProjectID
             INNER JOIN Freelancers F ON F.FreelancerID = A.FreelancerID
             INNER JOIN Clients C ON C.ClientID = P.ClientID
             INNER JOIN Users U ON U.UserID = C.UserID
             WHERE F.UserID = ?
             ORDER BY Pay.PaymentDate DESC, Pay.PaymentID DESC'
        );
    }
    $history->execute([$userId]);
    $payments = $history->fetchAll();
} catch (PDOException $exception) {
    error_log('Payment history load failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('We could not load payment history right now.');
}

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments | SkillBridge AI</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
    <style>
        .member-page { max-width: 1100px; margin: 45px auto; padding: 0 20px; }
        .member-nav { display: flex; gap: 18px; margin-bottom: 24px; flex-wrap: wrap; }
        .member-nav a { color: #354DC8; font-weight: 700; }
        .member-card { background: #fff; border: 1px solid #E5EAF5; border-radius: 14px; padding: 26px; margin: 20px 0; box-shadow: 0 8px 26px rgba(23,37,84,.06); }
        .member-card h2 { color: #172554; margin-bottom: 16px; }
        .member-table-wrap { overflow-x: auto; }
        .member-table { width: 100%; border-collapse: collapse; min-width: 700px; }
        .member-table th, .member-table td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #E5EAF5; vertical-align: top; }
        .member-table th { color: #475569; font-size: 13px; }
        .member-form-inline { display: flex; gap: 8px; align-items: center; }
        .member-form-inline select { padding: 8px; border: 1px solid #CBD5E1; border-radius: 6px; }
        .member-form-inline button { border: 0; border-radius: 6px; padding: 9px 12px; background: #4F67E8; color: #fff; font-weight: 700; cursor: pointer; }
        .status-pill { display: inline-block; border-radius: 20px; padding: 5px 10px; background: #EEF2FF; color: #354DC8; font-weight: 700; font-size: 12px; }
        .member-empty { color: #64748B; padding: 16px 0; }
        @media (max-width: 620px) { .member-card { padding: 20px 16px; } }
    </style>
</head>
<body>
<main class="member-page">
    <nav class="member-nav" aria-label="Account pages">
        <a href="<?= e(app_url('profile.php')) ?>">My profile</a>
        <a href="<?= e(app_url('payments.php')) ?>" aria-current="page">Payments</a>
        <a href="<?= e(app_url('reviews.php')) ?>">Reviews</a>
        <a href="<?= e(app_url('index.php')) ?>">Home</a>
    </nav>
    <section class="member-card">
        <h1>Payment history</h1>
        <p class="auth-intro">View payment records for your assigned projects. Statuses are manually recorded; payments are not processed on this site.</p>
        <?php if ($flash): ?><div class="auth-message auth-message--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
        <?php foreach ($errors as $error): ?><div class="auth-message auth-message--error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
        <?php if ($role === 'Client'): ?>
            <h2>Add a payment record</h2>
            <?php if ($assignments): ?>
                <form class="auth-form" method="post" action="<?= e(app_url('payments.php')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="create_payment" value="1">
                    <div class="auth-grid">
                        <div class="auth-field"><label for="assignment_id">Assignment</label><select id="assignment_id" name="assignment_id" required><option value="">Choose a project</option><?php foreach ($assignments as $assignment): ?><option value="<?= e($assignment['AssignmentID']) ?>"><?= e($assignment['ProjectTitle']) ?> — <?= e($assignment['FreelancerName']) ?></option><?php endforeach; ?></select></div>
                        <div class="auth-field"><label for="amount">Amount</label><input id="amount" name="amount" type="number" min="0.01" max="9999999999.99" step="0.01" required></div>
                        <div class="auth-field"><label for="payment_method">Method</label><select id="payment_method" name="payment_method" required><?php foreach ($paymentMethods as $method): ?><option value="<?= e($method) ?>"><?= e($method) ?></option><?php endforeach; ?></select></div>
                        <div class="auth-field"><label for="transaction_reference">Transaction reference (optional)</label><input id="transaction_reference" name="transaction_reference" maxlength="100"></div>
                    </div>
                    <button class="auth-button" type="submit">Add pending record</button>
                </form>
            <?php else: ?><p class="member-empty">There are no active or completed assignments to record payments for yet.</p><?php endif; ?>
        <?php else: ?><p class="member-empty">Payment records for your assignments appear below. Contact the client if a record or status needs correction.</p><?php endif; ?>
    </section>
    <section class="member-card">
        <h2>Recent payments</h2>
        <?php if (!$payments): ?><p class="member-empty">No payment records yet.</p><?php else: ?>
            <div class="member-table-wrap"><table class="member-table"><thead><tr><th>Project</th><th><?= $role === 'Client' ? 'Freelancer' : 'Client' ?></th><th>Amount</th><th>Date</th><th>Method / reference</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($payments as $payment): ?><tr>
                <td><?= e($payment['ProjectTitle']) ?></td><td><?= e($payment['OtherPerson']) ?></td><td><?= number_format((float) $payment['Amount'], 2) ?></td>
                <td><?= e(date('d M Y', strtotime($payment['PaymentDate']))) ?></td><td><?= e($payment['PaymentMethod'] ?: '—') ?><?php if ($payment['TransactionReference']): ?><br><small><?= e($payment['TransactionReference']) ?></small><?php endif; ?></td>
                <td><?php if ($role === 'Client'): ?><form class="member-form-inline" method="post" action="<?= e(app_url('payments.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="update_status" value="1"><input type="hidden" name="payment_id" value="<?= e($payment['PaymentID']) ?>"><label class="sr-only" for="status-<?= e($payment['PaymentID']) ?>">Payment status</label><select id="status-<?= e($payment['PaymentID']) ?>" name="payment_status"><?php foreach ($paymentStatuses as $status): ?><option value="<?= e($status) ?>" <?= $payment['PaymentStatus'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select><button type="submit">Save</button></form><?php else: ?><span class="status-pill"><?= e($payment['PaymentStatus']) ?></span><?php endif; ?></td>
            </tr><?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
