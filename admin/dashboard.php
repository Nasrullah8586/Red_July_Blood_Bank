<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../db.php';

$totalRequests = 0;
$pendingRequests = 0;
$approvedRequests = 0;
$rejectedRequests = 0;

$sql = "SELECT
            COUNT(*) AS total_requests,
            COALESCE(SUM(status = 'Pending'), 0) AS pending_requests,
            COALESCE(SUM(status = 'Approved'), 0) AS approved_requests,
            COALESCE(SUM(status = 'Rejected'), 0) AS rejected_requests
        FROM user_donor_request";

$stmt = $conn->prepare($sql);

if ($stmt && $stmt->execute()) {
    $stmt->bind_result(
        $totalRequests,
        $pendingRequests,
        $approvedRequests,
        $rejectedRequests
    );

    $stmt->fetch();
    $stmt->close();
} else {
    die("Unable to load dashboard statistics.");
}

$adminName = htmlspecialchars(
    $_SESSION['admin_name'] ?? 'Admin',
    ENT_QUOTES,
    'UTF-8'
);

$adminRole = htmlspecialchars(
    ucfirst(str_replace('_', ' ', $_SESSION['admin_role'] ?? 'admin')),
    ENT_QUOTES,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .dashboard-card {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: 0.2s ease;
            cursor: pointer;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
            color: inherit;
        }
    </style>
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

    <div class="mb-4">

        <h2 class="fw-bold">Admin Dashboard</h2>

        <p class="text-muted mb-0">
            Welcome, <?= $adminName ?>
        </p>

        <span class="badge bg-danger mt-2">
            <?= $adminRole ?>
        </span>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

        <h5 class="fw-bold mb-0">Blood Request Overview</h5>

    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-3">
            <a href="all_requests.php?status=All" class="dashboard-card">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Total Requests</h6>
                        <h2 class="fw-bold text-primary">
                            <?= (int) $totalRequests ?>
                        </h2>
                        <small class="text-primary fw-semibold">View Details</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="all_requests.php?status=Pending" class="dashboard-card">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Pending Requests</h6>
                        <h2 class="fw-bold text-warning">
                            <?= (int) $pendingRequests ?>
                        </h2>
                        <small class="text-primary fw-semibold">View Details</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="all_requests.php?status=Approved" class="dashboard-card">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Approved Requests</h6>
                        <h2 class="fw-bold text-success">
                            <?= (int) $approvedRequests ?>
                        </h2>
                        <small class="text-primary fw-semibold">View Details</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="all_requests.php?status=Rejected" class="dashboard-card">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Rejected Requests</h6>
                        <h2 class="fw-bold text-danger">
                            <?= (int) $rejectedRequests ?>
                        </h2>
                        <small class="text-primary fw-semibold">View Details</small>
                    </div>
                </div>
            </a>
        </div>

    </div>

</div>

</body>
</html>