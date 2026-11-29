
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$name = htmlspecialchars($_SESSION['user_name']);
$email = htmlspecialchars($_SESSION['user_email']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #b5121b;
        }

        .welcome-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-top: 40px;
        }

        .welcome-card h2 {
            color: #b5121b;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            height: 100%;
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .feature-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .find-btn {
            display: inline-block;
            background: #b5121b;
            color: white;
            padding: 9px 22px;
            border-radius: 6px;
            margin-top: 10px;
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

    <div class="welcome-card">
        <h2>Welcome, <?= $name ?>!</h2>

        <p class="mt-3">
            Welcome to Red July Blood Bank User Dashboard.
        </p>

        <p><strong>Email:</strong> <?= $email ?></p>

        <p class="text-success fw-bold">
            Login Successful!
        </p>
    </div>

    <div class="row">

        <!-- Find Blood -->
        <div class="col-md-4">
            <a href="find_blood.php" class="feature-link">
                <div class="dashboard-card">
                    <h5>Find Blood</h5>
                    <p>Search for available blood donors.</p>
                    <span class="find-btn">Search Now</span>
                </div>
            </a>
        </div>

        <!-- My Profile -->
        <div class="col-md-4">
            <a href="profile.php" class="feature-link">
                <div class="dashboard-card">
                    <h5>Manage My Profile</h5>
                    <p>Update your personal information, email and password.</p>
                    <span class="find-btn">Manage Profile</span>
                </div>
            </a>
        </div>

        <!-- Request Blood -->
        <div class="col-md-4">
            <a href="request_blood.php" class="feature-link">
                <div class="dashboard-card">
                    <h5>Request Blood</h5>
                    <p>Submit a blood request for a patient.</p>
                    <span class="find-btn">Request Now</span>
                </div>
            </a>
        </div>

        <!-- My Blood Requests -->
        <div class="col-md-4">
            <a href="my_requests.php" class="feature-link">
                <div class="dashboard-card">
                    <h5>My Blood Requests</h5>
                    <p>View your blood request history and status.</p>
                    <span class="find-btn">View Requests</span>
                </div>
            </a>
        </div>

    </div>

</div>

</body>
</html>
