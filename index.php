<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Red July Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #fff0f0, #ffffff, #ffe5e5);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 25px;
        }

        .main-card {
            max-width: 1100px;
            width: 95%;
            min-height: 78vh;
            background: white;
            padding: 65px 40px;
            border-radius: 25px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.12);
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .logo {
            font-size: 100px;
            color: #dc3545;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .brand-name {
            color: #dc3545;
            font-weight: 800;
            font-size: clamp(35px, 5vw, 55px);
            letter-spacing: 3px;
        }

        .brand-subtitle {
            font-size: clamp(25px, 3vw, 38px);
            font-weight: 700;
        }

        .slogan {
            color: #333;
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 600;
            margin-top: 25px;
        }

        .bangla-slogan {
            color: #dc3545;
            font-size: clamp(17px, 2vw, 23px);
            margin-top: 12px;
        }

        .login-btn {
            min-width: 220px;
            padding: 15px 30px;
            border-radius: 9px;
            font-size: 17px;
            font-weight: 600;
        }

        .footer-text {
            color: #777;
            font-size: 14px;
            margin-top: 45px;
        }

        @media (max-width: 576px) {
            body {
                padding: 12px;
            }

            .main-card {
                width: 100%;
                min-height: 85vh;
                padding: 35px 18px;
            }

            .logo {
                font-size: 75px;
            }

            .login-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="main-card">

        <div class="logo">♥</div>

        <h1 class="brand-name">RED JULY</h1>
        <h2 class="brand-subtitle">BLOOD BANK</h2>

        <div class="slogan">
            Donate Blood, Save Lives
        </div>

        <div class="bangla-slogan">
            এক ব্যাগ রক্ত, বাঁচাতে পারে একটি প্রাণ।
        </div>

        <p class="text-secondary mt-3">
            Be a Hero. Be a Blood Donor.
        </p>

        <hr class="my-4 w-75">

        <h5 class="mb-4">Welcome to Red July Blood Bank</h5>

        <div class="d-flex flex-wrap justify-content-center gap-3">

            <a href="login.php" class="btn btn-danger login-btn">
                User Login
            </a>

            <a href="admin/login.php" class="btn btn-outline-danger login-btn">
                Admin Login
            </a>

        </div>

        <div class="footer-text">
            &copy; 2026 Red July Blood Bank. All Rights Reserved.
        </div>

    </div>

</body>
</html>