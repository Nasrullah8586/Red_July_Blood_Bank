
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../db.php";

$user_id = $_SESSION['user_id'];

$sql = "SELECT
            request_id,
            patient_name,
            blood_group,
            blood_units,
            hospital_name,
            required_date,
            request_date,
            status
        FROM user_donor_request
        WHERE user_id = ?
        ORDER BY request_id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database Query Failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $user_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusBadge($status) {
    switch (strtolower($status)) {
        case 'approved':
            return '<span class="badge bg-success">Approved</span>';

        case 'rejected':
            return '<span class="badge bg-danger">Rejected</span>';

        default:
            return '<span class="badge bg-warning text-dark">Pending</span>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Blood Requests | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #b5121b;
        }

        .main-card {
            background: white;
            padding: 30px;
            margin-top: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            color: #b5121b;
        }

        .table th {
            background: #b5121b;
            color: white;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .empty-message {
            padding: 40px 15px;
            text-align: center;
        }

        .back-btn {
            background: #b5121b;
            color: white;
            border: none;
        }

        .back-btn:hover {
            background: #900d15;
            color: white;
        }
    </style>

</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">

    <span class="navbar-brand fw-bold">
        Red July Blood Bank
    </span>

    <a href="../logout.php" class="btn btn-light btn-sm">
        Logout
    </a>

</nav>

<div class="container">

    <div class="main-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <h2 class="mb-0">My Blood Requests</h2>

            <a href="dashboard.php" class="btn back-btn">
                Back to Dashboard
            </a>

        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <div class="table-responsive">

                <table class="table table-bordered table-hover text-center">

                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Patient Name</th>
                            <th>Blood Group</th>
                            <th>Blood Units</th>
                            <th>Hospital Name</th>
                            <th>Required Date</th>
                            <th>Request Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>

                                <td><?= e($row['request_id']) ?></td>

                                <td><?= e($row['patient_name']) ?></td>

                                <td>
                                    <strong class="text-danger">
                                        <?= e($row['blood_group']) ?>
                                    </strong>
                                </td>

                                <td><?= e($row['blood_units']) ?></td>

                                <td><?= e($row['hospital_name']) ?></td>

                                <td><?= e($row['required_date']) ?></td>

                                <td><?= e($row['request_date']) ?></td>

                                <td>
                                    <?= statusBadge($row['status']) ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-message">

                <h4 class="text-secondary">
                    No Blood Requests Found!
                </h4>

                <p class="text-muted">
                    You have not submitted any blood requests yet.
                </p>

                <a href="request_blood.php" class="btn back-btn mt-2">
                    Request Blood Now
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
