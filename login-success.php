<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Successful | Umeed Foundation</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dff5ff, #ffffff);
            color: #17324d;
        }

        .success-page {
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px 20px;
        }

        .success-container {
            width: 100%;
            max-width: 700px;

            background: white;

            padding: 50px 40px;

            border-radius: 20px;

            text-align: center;

            box-shadow: 0 10px 35px rgba(13, 49, 80, 0.15);
        }

        .success-icon {
            width: 75px;
            height: 75px;

            margin: 0 auto 25px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #2f80c0;
            color: white;

            border-radius: 50%;

            font-size: 38px;
            font-weight: bold;
        }

        .success-container h1 {
            color: #0d3150;

            font-size: 38px;

            margin-bottom: 12px;
        }

        .success-container h2 {
            color: #d39b18;

            font-size: 24px;

            margin-bottom: 20px;
        }

        .success-container p {
            max-width: 570px;

            margin: 0 auto 15px;

            color: #5c7182;

            font-size: 17px;

            line-height: 1.8;
        }

        .welcome-box {
            margin: 30px 0;

            padding: 22px;

            background: #e9f7fc;

            border-left: 4px solid #2f80c0;

            border-radius: 10px;
        }

        .welcome-box p {
            margin: 0;

            color: #34566e;

            font-size: 15px;
        }

        .success-buttons {
            margin-top: 30px;

            display: flex;

            justify-content: center;

            gap: 15px;

            flex-wrap: wrap;
        }

        .home-btn,
        .login-btn {
            display: inline-block;

            padding: 13px 26px;

            border-radius: 7px;

            text-decoration: none;

            font-weight: bold;

            transition: 0.3s;
        }

        .home-btn {
            background: #2f80c0;

            color: white;
        }

        .home-btn:hover {
            background: #174a73;

            transform: translateY(-2px);
        }

        .login-btn {
            background: white;

            color: #174a73;

            border: 2px solid #174a73;
        }

        .login-btn:hover {
            background: #174a73;

            color: white;

            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 35px;

            color: #8095a3;

            font-size: 13px;
        }

        @media (max-width: 600px) {

            .success-container {
                padding: 40px 25px;
            }

            .success-container h1 {
                font-size: 30px;
            }

            .success-container h2 {
                font-size: 21px;
            }

            .success-container p {
                font-size: 15px;
            }

        }

    </style>

</head>

<body>

<div class="success-page">

    <div class="success-container">

        <div class="success-icon">
            ✓
        </div>

        <h1>Login Successful!</h1>

        <h2>Welcome to Umeed Foundation</h2>

        <p>
            You have successfully logged in to
            Umeed Foundation.
        </p>

        <div class="welcome-box">

            <p>
                Thank you for being a part of our mission.
                Together, we can support children, families
                and communities and make a positive difference.
            </p>

        </div>

        <p>
            We are happy to have you with us.
        </p>


        <div class="success-buttons">

            <a href="index.php" class="home-btn">
                Go to Home
            </a>

            <a href="login.php" class="login-btn">
                Back to Login
            </a>

        </div>


        <div class="footer-text">

            Umeed Foundation — Child Protection & Education Development

        </div>

    </div>

</div>

</body>

</html>