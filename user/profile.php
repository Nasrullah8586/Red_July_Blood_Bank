<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../db.php";

$user_id = (int) $_SESSION['user_id'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $action = $_POST['action'] ?? '';

        // UPDATE PROFILE
        if ($action === 'update_profile') {

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $blood_group = trim($_POST['blood_group'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $current_password = $_POST['current_password'] ?? '';

            if (
                $name === '' || $email === '' ||
                $phone === '' || $blood_group === '' ||
                $address === '' || $current_password === ''
            ) {
                $message = "All fields are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = "Please enter a valid email address.";
            } elseif (strlen($name) > 50 || strlen($email) > 100 ||
                      strlen($phone) > 15 || strlen($address) > 100) {
                $message = "One or more fields exceed the allowed length.";
            } else {

                $stmt = $conn->prepare(
                    "SELECT password FROM users WHERE user_id = ?"
                );
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $user_result = $stmt->get_result();
                $user = $user_result->fetch_assoc();
                $stmt->close();

                if (!$user || !password_verify($current_password, $user['password'])) {
                    $message = "Current password is incorrect.";
                } else {

                    $check = $conn->prepare(
                        "SELECT user_id FROM users WHERE email = ? AND user_id != ?"
                    );
                    $check->bind_param("si", $email, $user_id);
                    $check->execute();
                    $duplicate = $check->get_result()->num_rows > 0;
                    $check->close();

                    if ($duplicate) {
                        $message = "This email address is already registered.";
                    } else {

                        $stmt = $conn->prepare(
                            "UPDATE users
                             SET name = ?, email = ?, phone = ?,
                                 blood_group = ?, address = ?
                             WHERE user_id = ?"
                        );

                        $stmt->bind_param(
                            "sssssi",
                            $name,
                            $email,
                            $phone,
                            $blood_group,
                            $address,
                            $user_id
                        );

                        if ($stmt->execute()) {
                            $_SESSION['user_name'] = $name;
                            $_SESSION['user_email'] = $email;

                            $message = "Profile updated successfully!";
                            $message_type = "success";
                        } else {
                            $message = "Profile update failed. Please try again.";
                        }

                        $stmt->close();
                    }
                }
            }
        }

        // CHANGE PASSWORD
        elseif ($action === 'change_password') {

            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (
                $current_password === '' ||
                $new_password === '' ||
                $confirm_password === ''
            ) {
                $message = "Please fill in all password fields.";
            } elseif (strlen($new_password) < 8) {
                $message = "New password must be at least 8 characters.";
            } elseif ($new_password !== $confirm_password) {
                $message = "New passwords do not match.";
            } elseif ($current_password === $new_password) {
                $message = "New password must be different from current password.";
            } else {

                $stmt = $conn->prepare(
                    "SELECT password FROM users WHERE user_id = ?"
                );
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();

                if (!$user || !password_verify($current_password, $user['password'])) {
                    $message = "Current password is incorrect.";
                } else {

                    $hashed_password = password_hash(
                        $new_password,
                        PASSWORD_DEFAULT
                    );

                    $stmt = $conn->prepare(
                        "UPDATE users SET password = ? WHERE user_id = ?"
                    );

                    $stmt->bind_param("si", $hashed_password, $user_id);

                    if ($stmt->execute()) {
                        $message = "Password changed successfully!";
                        $message_type = "success";
                    } else {
                        $message = "Password change failed. Please try again.";
                    }

                    $stmt->close();
                }
            }
        }
    }
}

// GET CURRENT USER INFORMATION
$stmt = $conn->prepare(
    "SELECT name, email, phone, blood_group, address
     FROM users WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$profile = $result->fetch_assoc();
$stmt->close();

if (!$profile) {
    die("User profile not found.");
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage My Profile | Red July Blood Bank</title>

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
            margin-bottom: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2, h4 {
            color: #b5121b;
        }

        .section-card {
            padding: 25px;
            border: 1px solid #eee;
            border-radius: 10px;
            margin-top: 25px;
        }

        .btn-red {
            background: #b5121b;
            color: white;
        }

        .btn-red:hover {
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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2>Manage My Profile</h2>

            <a href="dashboard.php" class="btn btn-outline-danger">
                Back to Dashboard
            </a>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= e($message_type) ?> mt-3">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <!-- PERSONAL INFORMATION -->
        <div class="section-card">

            <h4 class="mb-4">Personal Information</h4>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']) ?>">

                <input type="hidden" name="action" value="update_profile">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control"
                           maxlength="50" required
                           value="<?= e($profile['name']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control"
                           maxlength="100" required
                           value="<?= e($profile['email']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control"
                           maxlength="15" required
                           value="<?= e($profile['phone']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Blood Group</label>

                    <select name="blood_group" class="form-select" required>
                        <option value="">Select Blood Group</option>

                        <?php
                        $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

                        foreach ($groups as $group):
                        ?>
                            <option value="<?= e($group) ?>"
                                <?= $profile['blood_group'] === $group ? 'selected' : '' ?>>
                                <?= e($group) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control"
                              maxlength="100" rows="3" required><?= e($profile['address']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password"
                           class="form-control" required
                           autocomplete="current-password">
                    <small class="text-muted">
                        Required to confirm profile and email changes.
                    </small>
                </div>

                <button type="submit" class="btn btn-red">
                    Update Profile
                </button>

            </form>

        </div>

        <!-- CHANGE PASSWORD -->
        <div class="section-card">

            <h4 class="mb-4">Change Password</h4>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']) ?>">

                <input type="hidden" name="action" value="change_password">

                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password"
                           class="form-control" required
                           autocomplete="current-password">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password"
                           class="form-control" minlength="8" required
                           autocomplete="new-password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password"
                           class="form-control" minlength="8" required
                           autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-red">
                    Change Password
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>