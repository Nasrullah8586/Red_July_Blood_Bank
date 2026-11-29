<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../db.php';

function e($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Validate Request ID
$requestId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$requestId || $requestId < 1) {
    http_response_code(400);
    die("Invalid request ID.");
}

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle Approve / Reject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        http_response_code(403);
        die("Invalid security token. Please try again.");
    }

    if (!in_array($action, ['Approved', 'Rejected'], true)) {
        http_response_code(400);
        die("Invalid request action.");
    }

    $updateSql = "UPDATE user_donor_request
                  SET status = ?
                  WHERE request_id = ?
                  AND status = 'Pending'";

    $updateStmt = $conn->prepare($updateSql);

    if (!$updateStmt) {
        die("Unable to update request status.");
    }

    $updateStmt->bind_param(
        "si",
        $action,
        $requestId
    );

    if (!$updateStmt->execute()) {
        $updateStmt->close();
        die("Unable to update request status.");
    }

    $updated = $updateStmt->affected_rows;
    $updateStmt->close();

    if ($updated === 1) {
        header(
            "Location: request_details.php?id=" .
            $requestId .
            "&result=updated"
        );
    } else {
        header(
            "Location: request_details.php?id=" .
            $requestId .
            "&result=not_pending"
        );
    }

    exit;
}

// Load Request Details
$sql = "SELECT
            request_id,
            patient_name,
            blood_group,
            blood_units,
            contact_number,
            hospital_name,
            hospital_address,
            required_date,
            message,
            request_date,
            status
        FROM user_donor_request
        WHERE request_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to load request details.");
}

$stmt->bind_param("i", $requestId);

if (!$stmt->execute()) {
    die("Unable to load request details.");
}

$stmt->bind_result(
    $id,
    $patientName,
    $bloodGroup,
    $bloodUnits,
    $contactNumber,
    $hospitalName,
    $hospitalAddress,
    $requiredDate,
    $message,
    $requestDate,
    $status
);

if (!$stmt->fetch()) {
    $stmt->close();
    http_response_code(404);
    die("Blood request not found.");
}

$stmt->close();

// Status Badge
$statusClass = 'bg-secondary';

if ($status === 'Pending') {
    $statusClass = 'bg-warning text-dark';
} elseif ($status === 'Approved') {
    $statusClass = 'bg-success';
} elseif ($status === 'Rejected') {
    $statusClass = 'bg-danger';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Request Details | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-danger shadow-sm">
    <div class="container">

        <span class="navbar-brand fw-bold">
            Red July Blood Bank
        </span>

        <a href="logout.php" class="btn btn-light btn-sm">
            Logout
        </a>

    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h2 class="fw-bold">Request Details</h2>
            <p class="text-muted mb-0">
                Request ID: #<?= (int) $id ?>
            </p>
        </div>

        <a href="all_requests.php?status=<?= urlencode($status) ?>"
           class="btn btn-secondary">
            Back to Requests
        </a>

    </div>

    <?php if (($_GET['result'] ?? '') === 'updated'): ?>

        <div class="alert alert-success">
            Request status updated successfully.
        </div>

    <?php elseif (($_GET['result'] ?? '') === 'not_pending'): ?>

        <div class="alert alert-warning">
            This request is no longer Pending. No changes were made.
        </div>

    <?php endif; ?>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="fw-bold mb-0">
                    Patient Information
                </h5>

                <span class="badge <?= $statusClass ?>">
                    <?= e($status) ?>
                </span>

            </div>

        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Patient Name</label>
                    <p class="fw-semibold"><?= e($patientName) ?></p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Blood Group</label>
                    <p class="fw-semibold">
                        <span class="badge bg-danger">
                            <?= e($bloodGroup) ?>
                        </span>
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Blood Units</label>
                    <p class="fw-semibold"><?= (int) $bloodUnits ?></p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Contact Number</label>
                    <p class="fw-semibold"><?= e($contactNumber) ?></p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Hospital Name</label>
                    <p class="fw-semibold"><?= e($hospitalName) ?></p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Hospital Address</label>
                    <p class="fw-semibold"><?= e($hospitalAddress) ?></p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Required Date</label>
                    <p class="fw-semibold"><?= e($requiredDate) ?></p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Request Date</label>
                    <p class="fw-semibold"><?= e($requestDate) ?></p>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Additional Message</label>
                    <p class="fw-semibold">
                        <?= $message !== null && $message !== ''
                            ? nl2br(e($message))
                            : 'No additional message.' ?>
                    </p>
                </div>

            </div>

            <?php if ($status === 'Pending'): ?>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Admin Action</h5>

                <div class="d-flex gap-3 flex-wrap">

                    <form method="POST"
                          action="request_details.php?id=<?= (int) $id ?>"
                          onsubmit="return confirm('Are you sure you want to approve this request?');">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e($_SESSION['csrf_token']) ?>">

                        <input type="hidden"
                               name="action"
                               value="Approved">

                        <button type="submit" class="btn btn-success">
                            Approve Request
                        </button>

                    </form>

                    <form method="POST"
                          action="request_details.php?id=<?= (int) $id ?>"
                          onsubmit="return confirm('Are you sure you want to reject this request?');">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e($_SESSION['csrf_token']) ?>">

                        <input type="hidden"
                               name="action"
                               value="Rejected">

                        <button type="submit" class="btn btn-danger">
                            Reject Request
                        </button>

                    </form>

                </div>

            <?php else: ?>

                <hr class="my-4">

                <div class="alert alert-info mb-0">
                    This request has already been <?= e(strtolower($status)) ?>.
                    Further status changes are not allowed.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>