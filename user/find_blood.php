<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$donors = [];
$blood_group = "";

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['blood_group'])) {

    $blood_group = $_GET['blood_group'];

    $stmt = $conn->prepare(
        "SELECT donor_id, name, blood_group, phone, last_donation
         FROM donor
         WHERE blood_group = ?
         ORDER BY last_donation ASC"
    );

    $stmt->bind_param("s", $blood_group);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $donors[] = $row;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find Blood | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/find_blood.css">
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <a class="navbar-brand fw-bold" href="dashboard.php">
        Red July Blood Bank
    </a>

    <a href="dashboard.php" class="btn btn-light btn-sm">
        Dashboard
    </a>
</nav>

<div class="container py-5">

    <div class="search-card">

        <h2>Find Blood Donors</h2>
        <p>Search donors by their blood group.</p>

        <form method="GET">

            <label class="form-label fw-bold">
                Select Blood Group
            </label>

            <select name="blood_group" class="form-select mb-3" required>
                <option value="">Choose Blood Group</option>

                <?php
                $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

                foreach ($groups as $group):
                ?>
                    <option value="<?= htmlspecialchars($group) ?>"
                        <?= $blood_group === $group ? 'selected' : '' ?>>
                        <?= htmlspecialchars($group) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit" class="btn btn-danger w-100">
                Search Donors
            </button>

        </form>

    </div>

    <?php if ($blood_group !== ""): ?>

        <h4 class="mt-5 mb-3">
            Search Results: <?= htmlspecialchars($blood_group) ?>
        </h4>

        <?php if (count($donors) > 0): ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-danger">
                        <tr>
                            <th>Donor Name</th>
                            <th>Blood Group</th>
                            <th>Phone</th>
                            <th>Last Donation</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($donors as $donor): ?>
                            <tr>
                                <td><?= htmlspecialchars($donor['name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($donor['blood_group'] ?? '') ?></td>
                                <td><?= htmlspecialchars($donor['phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($donor['last_donation'] ?? 'Not Available') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php else: ?>

            <div class="alert alert-warning">
                No donors found for this blood group.
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
