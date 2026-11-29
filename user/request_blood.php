
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../db.php";

$user_id = (int) $_SESSION['user_id'];

$success = false;
$error = "";

$patient_name = "";
$blood_group = "";
$blood_units = "";
$contact_number = "";
$hospital_name = "";
$hospital_address = "";
$required_date = "";
$message = "";

// Successful request notification
if (isset($_SESSION['blood_request_success'])) {
    $success = true;
    unset($_SESSION['blood_request_success']);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $patient_name = trim($_POST['patient_name'] ?? '');
    $blood_group = trim($_POST['blood_group'] ?? '');
    $blood_units = trim($_POST['blood_units'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $hospital_name = trim($_POST['hospital_name'] ?? '');
    $hospital_address = trim($_POST['hospital_address'] ?? '');
    $required_date = trim($_POST['required_date'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $allowed_groups = [
        'A+', 'A-', 'B+', 'B-',
        'AB+', 'AB-', 'O+', 'O-'
    ];

    // Server-side validation
    if (
        $patient_name === '' ||
        $blood_group === '' ||
        $blood_units === '' ||
        $contact_number === '' ||
        $hospital_name === '' ||
        $hospital_address === '' ||
        $required_date === ''
    ) {
        $error = "Please fill in all required fields.";
    }
    elseif (!in_array($blood_group, $allowed_groups, true)) {
        $error = "Invalid blood group selected.";
    }
    elseif (!ctype_digit($blood_units) ||
            (int)$blood_units < 1) {
        $error = "Blood units must be at least 1.";
    }
    elseif (strlen($patient_name) > 100 ||
            strlen($contact_number) > 20 ||
            strlen($hospital_name) > 150 ||
            strlen($hospital_address) > 255) {
        $error = "One or more fields exceed the allowed length.";
    }
    elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $required_date) ||
        !checkdate(
            (int)substr($required_date, 5, 2),
            (int)substr($required_date, 8, 2),
            (int)substr($required_date, 0, 4)
        ) ||
        $required_date < date('Y-m-d')
    ) {
        $error = "Please select a valid future or current date.";
    }
    else {

        $blood_units = (int)$blood_units;

        // Insert request into database
        $sql = "INSERT INTO user_donor_request
                (
                    user_id,
                    donor_id,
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
                )
                VALUES
                (
                    ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?,
                    CURDATE(), 'Pending'
                )";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ississsss",
                $user_id,
                $patient_name,
                $blood_group,
                $blood_units,
                $contact_number,
                $hospital_name,
                $hospital_address,
                $required_date,
                $message
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['blood_request_success'] = true;

                mysqli_stmt_close($stmt);

                header("Location: request_blood.php");
                exit();

            } else {

                $error = "Request submission failed. Please try again.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Unable to process your request. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Request Blood | Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #b30000;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .request-container {
            max-width: 850px;
            margin: 40px auto;
        }

        .request-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .page-title {
            color: #b30000;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
        }

        .required {
            color: red;
        }

        .btn-request {
            background: #b30000;
            color: white;
            padding: 11px 25px;
            font-weight: bold;
        }

        .btn-request:hover {
            background: #850000;
            color: white;
        }

        .success-box {
            text-align: center;
            padding: 35px 20px;
        }

        .success-icon {
            font-size: 60px;
            color: #198754;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            Red July Blood Bank
        </a>

        <a href="dashboard.php" class="btn btn-light btn-sm">
            Dashboard
        </a>

    </div>

</nav>


<div class="container request-container">

    <div class="request-card">

        <?php if ($success): ?>

            <!-- Success Message -->

            <div class="success-box">

                <div class="success-icon">✓</div>

                <h2 class="text-success fw-bold">
                    Request Submitted Successfully!
                </h2>

                <p class="text-muted mt-3">
                    Your blood request has been saved successfully.
                </p>

                <p>
                    Your request status is:
                    <strong class="text-warning">Pending</strong>
                </p>

                <p class="text-muted">
                    Redirecting to your dashboard in 3 seconds...
                </p>

                <a href="dashboard.php" class="btn btn-success mt-2">
                    Go to Dashboard
                </a>

            </div>

            <script>
                setTimeout(function() {
                    window.location.href = "dashboard.php";
                }, 3000);
            </script>

        <?php else: ?>

            <div class="text-center mb-4">

                <h2 class="page-title">
                    Request Blood
                </h2>

                <p class="text-muted">
                    Fill in the information below to request blood.
                </p>

            </div>


            <?php if ($error !== ""): ?>

                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>


            <form action="request_blood.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Patient Name <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="patient_name"
                           class="form-control"
                           maxlength="100"
                           value="<?php echo htmlspecialchars($patient_name); ?>"
                           required>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Blood Group <span class="required">*</span>
                        </label>

                        <select name="blood_group"
                                class="form-select"
                                required>

                            <option value="">Choose Blood Group</option>

                            <?php
                            foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group):
                            ?>

                                <option value="<?php echo $group; ?>"
                                    <?php echo ($blood_group === $group) ? 'selected' : ''; ?>>

                                    <?php echo $group; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Number of Blood Units <span class="required">*</span>
                        </label>

                        <input type="number"
                               name="blood_units"
                               class="form-control"
                               min="1"
                               value="<?php echo htmlspecialchars((string)$blood_units); ?>"
                               required>

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Contact Number <span class="required">*</span>
                    </label>

                    <input type="tel"
                           name="contact_number"
                           class="form-control"
                           maxlength="20"
                           value="<?php echo htmlspecialchars($contact_number); ?>"
                           required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Hospital Name <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="hospital_name"
                           class="form-control"
                           maxlength="150"
                           value="<?php echo htmlspecialchars($hospital_name); ?>"
                           required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Hospital Address <span class="required">*</span>
                    </label>

                    <textarea name="hospital_address"
                              class="form-control"
                              rows="3"
                              maxlength="255"
                              required><?php echo htmlspecialchars($hospital_address); ?></textarea>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Required Date <span class="required">*</span>
                    </label>

                    <input type="date"
                           name="required_date"
                           class="form-control"
                           min="<?php echo date('Y-m-d'); ?>"
                           value="<?php echo htmlspecialchars($required_date); ?>"
                           required>

                </div>


                <div class="mb-4">

                    <label class="form-label">
                        Additional Message
                    </label>

                    <textarea name="message"
                              class="form-control"
                              rows="4"
                              placeholder="Additional information (optional)"><?php echo htmlspecialchars($message); ?></textarea>

                </div>


                <div class="d-grid">

                    <button type="submit" class="btn btn-request">
                        Submit Blood Request
                    </button>

                </div>

            </form>

            <div class="text-center mt-3">

                <a href="dashboard.php"
                   class="text-decoration-none text-danger">
                    Back to Dashboard
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>


<footer class="text-center text-muted py-3">

    &copy; <?php echo date('Y'); ?> Red July Blood Bank.
    All Rights Reserved.

</footer>

</body>
</html>
