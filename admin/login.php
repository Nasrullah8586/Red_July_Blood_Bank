<?php
session_start();

require_once __DIR__ . '/../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = "Invalid email or password.";
    } else {

        $stmt = $conn->prepare(
            "SELECT admin_id, name, password, role
             FROM admin
             WHERE email = ?
             LIMIT 1"
        );

        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();

            $stmt->bind_result(
                $adminId,
                $adminName,
                $passwordHash,
                $adminRole
            );

            if (
                $stmt->fetch() &&
                is_string($passwordHash) &&
                password_verify($password, $passwordHash) &&
                in_array($adminRole, ['super_admin', 'admin'], true)
            ) {
                $stmt->close();

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $adminId;
                $_SESSION['admin_name'] = $adminName;
                $_SESSION['admin_email'] = $email;
                $_SESSION['admin_role'] = $adminRole;

                header("Location: dashboard.php");
                exit;
            }

            $stmt->close();
        }

        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 rounded-4" style="max-width: 430px; width: 100%;">

        <div class="card-body p-4 p-md-5">

            <h3 class="text-center text-danger fw-bold mb-2">
                Red July Blood Bank
            </h3>

            <p class="text-center text-muted mb-4">
                Administrator Login
            </p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label">Admin Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter admin email"
                        maxlength="80"
                        required
                        autocomplete="username"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter password"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-danger w-100">
                    Login as Admin
                </button>

            </form>

            <div class="text-center mt-4">
                <a href="../index.php" class="text-decoration-none">
                    Back to Home
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>