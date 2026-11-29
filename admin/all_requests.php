<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../db.php';

$sql = "SELECT
            request_id,
            patient_name,
            blood_group,
            blood_units,
            contact_number,
            hospital_name,
            required_date,
            request_date,
            status
        FROM user_donor_request
        ORDER BY request_id DESC";

$stmt = $conn->prepare($sql);

if (!$stmt || !$stmt->execute()) {
    die("Unable to load blood requests.");
}

$stmt->bind_result(
    $requestId,
    $patientName,
    $bloodGroup,
    $bloodUnits,
    $contactNumber,
    $hospitalName,
    $requiredDate,
    $requestDate,
    $status
);

function e($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$adminName = e($_SESSION['admin_name'] ?? 'Admin');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>All Blood Requests | Red July Blood Bank</title>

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
            <h2 class="fw-bold">All Blood Requests</h2>
            <p class="text-muted mb-0">
                Welcome, <?= $adminName ?>
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-danger">
                        <tr>
                            <th>Request ID</th>
                            <th>Patient Name</th>
                            <th>Blood Group</th>
                            <th>Units</th>
                            <th>Contact</th>
                            <th>Hospital</th>
                            <th>Required Date</th>
                            <th>Request Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($stmt->fetch()): ?>

                        <?php do { ?>

                            <tr>
                                <td><?= (int) $requestId ?></td>
                                <td><?= e($patientName) ?></td>
                                <td>
                                    <span class="badge bg-danger">
                                        <?= e($bloodGroup) ?>
                                    </span>
                                </td>
                                <td><?= (int) $bloodUnits ?></td>
                                <td><?= e($contactNumber) ?></td>
                                <td><?= e($hospitalName) ?></td>
                                <td><?= e($requiredDate) ?></td>
                                <td><?= e($requestDate) ?></td>
                                <td><?= e($status) ?></td>
                            </tr>

                        <?php } while ($stmt->fetch()); ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                No blood requests found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php
$stmt->close();
?>
